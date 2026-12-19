<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Synchonization</title>
		    @yield('headerscript')
        <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
        <link rel="stylesheet" href="{{asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
		<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
       
        
    </head>
    <body class="sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed text-sm">
        <div class="wrapper">
              @include('pages.monitoring.inc.headernav')
              @include('pages.monitoring.inc.sidenav')
              <div class="content-wrapper">
                <div class="content-header">
                  @yield('breadcrumbs')
                </div>
                <div class="content">
                  @yield('content')
                </div>
              </div>
             
       
        <script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{asset('dist/js/adminlte.min.js')}}"></script>
		<script src="{{asset('plugins/sweetalert2/sweetalert2.all.min.js')}}"></script>
		<script>
			$(document).ready(function(){
				$(document).on('click','#logout',function(){
				  Swal.fire({
					title: 'Are you sure you want to logout?',
					type: 'info',
					showCancelButton: true,
					confirmButtonColor: '#3085d6',
					cancelButtonColor: '#d33',
					confirmButtonText: 'Logout'
				  })
				  .then((result) => {
					if (result.value) {
					  event.preventDefault(); 
					  $('#logout-form').submit()
					}
				  })
				})
			})
		  </script>
		@if(config('synckey.key'))
		{{-- FNS_SYNC_KEY is set: send the cloud sync calls through /cloud-proxy, which adds the key on the server. --}}
		<script>
			(function () {
				var cloud = @json(rtrim((string) optional(DB::table('setup')->where('deleted', 0)->first())->cloudurl, '/'));
				var token = $('meta[name="csrf-token"]').attr('content');
				window.syncProxyUrl = function (url) {
					url = String(url || '');
					if (!cloud || url.indexOf(cloud + '/') !== 0) {
						return null;
					}
					var rest = url.substring(cloud.length + 1).replace(/^\/+/, '');
					return /^(synchornization|monitoring|financesync)(\/|\?|$)/.test(rest) ? '/cloud-proxy/' + rest : null;
				};
				$.ajaxPrefilter(function (options) {
					var proxied = window.syncProxyUrl(options.url);
					if (proxied) {
						options.url = proxied;
						options.crossDomain = false;
						options.headers = $.extend({}, options.headers, {'X-CSRF-TOKEN': token});
					}
				});
			})();
		</script>
		@endif
	 	  @yield('footerjavascript')
    </body>
</html>