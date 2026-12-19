<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Forwards the sync pages' cloud calls to the cloud portal with the shared X-Sync-Key added on the server.
 *
 * Only the cloud URL saved in this tool's sync setup is reached, only on /synchornization, /monitoring and
 * /financesync (route constraint), and only for callers on this PC or the school LAN.
 */
class CloudSyncProxyController extends Controller
{
    public function forward(Request $request, $path)
    {
        if (!self::clientAllowed((string) $request->ip())) {
            return response()->json(['message' => 'The sync proxy only serves this PC and the school network.'], 403);
        }
        // Same-page calls only: the sync pages send the CSRF token (layout prefilter). A page on another site cannot
        // set this header without a CORS preflight, so it cannot use the proxy (and the key) through the browser.
        $token = (string) $request->header('X-CSRF-TOKEN', '');
        if ($token === '' || !hash_equals((string) $request->session()->token(), $token)) {
            return response()->json(['message' => 'Page expired, reload the sync page.'], 419);
        }

        $setup = DB::table('setup')->where('deleted', 0)->first();
        $cloud = rtrim((string) ($setup->cloudurl ?? ''), '/');
        if (!preg_match('#^https?://[^/\s]+#i', $cloud)) {
            return response()->json(['message' => 'No cloud URL in the sync setup.'], 500);
        }

        $url = $cloud . '/' . ltrim($path, '/');
        $query = (string) $request->server('QUERY_STRING', '');
        if ($query !== '') {
            $url .= '?' . $query;
        }

        $headers = ['Accept' => $request->header('Accept', '*/*')];
        $key = (string) config('synckey.key', '');
        if ($key !== '') {
            $headers['X-Sync-Key'] = $key;
        }

        $options = [
            'headers' => $headers,
            'http_errors' => false,
            'timeout' => (int) config('synckey.timeout', 120),
            'verify' => filter_var(config('synckey.verify_tls', true), FILTER_VALIDATE_BOOLEAN),
        ];
        if ($request->isMethod('post')) {
            $options['form_params'] = array_diff_key($request->request->all(), ['_token' => 1]);
        }

        try {
            $response = (new \GuzzleHttp\Client())->request($request->method(), $url, $options);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Cloud not reachable: ' . $e->getMessage()], 502);
        }

        return response((string) $response->getBody(), $response->getStatusCode())
            ->header('Content-Type', $response->getHeaderLine('Content-Type') ?: 'text/html; charset=UTF-8');
    }

    /** This PC (loopback) or a private/reserved address (school LAN). Public addresses are refused. */
    public static function clientAllowed(string $ip): bool
    {
        if ($ip === '' || filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return false;
        }

        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
    }
}
