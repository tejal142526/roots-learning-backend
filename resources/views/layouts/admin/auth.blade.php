<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="description" content="iACE Admin Login">
        <meta name="keywords" content="">
		<title>@yield('title') {{ config('app.name', 'iACE Admin') }}</title>
		<!-- Favicon and Touch Icons-->
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/logo/group.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/logo/group.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/logo/group.png') }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/logo/group.png') }}">
        <link rel="mask-icon" color="#fe6a6a" href="{{ asset('assets/images/logo/group.png') }}">
		<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" rel="stylesheet">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="theme-color" content="#ffffff">
		<!-- Google font-->
		<link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
		<!-- Font Awesome-->
		<link rel="stylesheet" type="text/css" href="{{asset('assets/css/fontawesome.css')}}">
        <!-- ico-font-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/icofont.css')}}">
        <!-- Themify icon-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/themify.css')}}">
        <!-- Flag icon-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/flag-icon.css')}}">
        <!-- Feather icon-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/feather-icon.css')}}">
		<!-- Plugins css start-->
		@yield('css')
		<!-- Plugins css Ends-->
		<!-- Bootstrap css-->
		<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/bootstrap.css')}}">
        <!-- App css-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">
        <link id="color" rel="stylesheet" href="{{asset('assets/css/color-1.css')}}" media="screen">
        <!-- Responsive css-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/responsive.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/custom.css')}}">
		@yield('style')	
	</head>
	<body>	
		@yield('content')
		<script src="{{asset('assets/js/jquery-3.5.1.min.js')}}"></script>
        <!-- Bootstrap js-->
        <script src="{{asset('assets/js/bootstrap/popper.min.js')}}"></script>
        <script src="{{asset('assets/js/bootstrap/bootstrap.js')}}"></script>
        <!-- feather icon js-->
        <script src="{{asset('assets/js/icons/feather-icon/feather.min.js')}}"></script>
        <script src="{{asset('assets/js/icons/feather-icon/feather-icon.js')}}"></script>
		<!-- Sidebar jquery-->
		<script src="{{asset('assets/js/config.js')}}"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
		<!-- Plugins JS start-->
		@yield('script')
		<script src="{{asset('assets/js/notify/bootstrap-notify.min.js')}}"></script>
		<!-- Plugins JS Ends-->
		<!-- Theme js-->
		<!-- <script src="{{asset('assets/js/script.js')}}"></script> -->
		<!-- Plugin used-->
		<script>
			@if (Session::has('message'))
				var type = "{{ Session::get('alert-type', 'info') }}"
				switch (type) {
					case 'info':
	
						toastr.options.timeOut = 10000;
						toastr.info("{{ Session::get('message') }}");
						break;
					case 'success':
	
						toastr.options.timeOut = 10000;
						toastr.success("{{ Session::get('message') }}");
	
						break;
					case 'warning':
	
						toastr.options.timeOut = 10000;
						toastr.warning("{{ Session::get('message') }}");
	
						break;
					case 'error':
	
						toastr.options.timeOut = 10000;
						toastr.error("{{ Session::get('message') }}");
						break;
				}
			@endif
		</script>
	</body>
</html>