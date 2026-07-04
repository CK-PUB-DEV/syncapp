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
              @include('pages.superadmin.inc.headernav')
              @include('pages.superadmin.inc.sidenav')
              <div class="content-wrapper">
                <section class="content-header">
                  @yield('breadcrumbs')
                </section>
                <section class="content">
                  @yield('content')
                </section>
              </div>
              <footer class="main-footer">
                <strong>S.Y.: {{DB::table('sy')->where('isactive','1')->select('sydesc')->first()->sydesc}} - {{DB::table('semester')->where('isactive','1')->select('semester')->first()->semester}}</strong>
              </footer>
       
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
		@yield('footerjavascript')
    </body>
</html>