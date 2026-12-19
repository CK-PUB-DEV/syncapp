<?php

/*
| Shared key the cloud portal expects on its sync routes (header X-Sync-Key, cloud env FNS_SYNC_KEY).
| Put the same value in this tool's .env as FNS_SYNC_KEY. Never commit it (this repository is public).
|
| Unset: the pages call the cloud straight from the browser, as before (no key).
| Set:   calls to the cloud's /synchornization, /monitoring and /financesync go through this tool's own
|        /cloud-proxy route, which adds the key on the server, so the key never reaches the browser.
*/

return [
    'key' => env('FNS_SYNC_KEY', ''),
    // Verify the cloud's TLS certificate. Turn off only on a PC whose PHP has no CA bundle, and fix the bundle.
    'verify_tls' => env('SYNC_PROXY_VERIFY_TLS', true),
    'timeout' => (int) env('SYNC_PROXY_TIMEOUT', 120),
];
