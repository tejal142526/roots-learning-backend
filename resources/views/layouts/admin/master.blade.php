<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="">
        <meta name="keywords" content="">
        <link rel="icon" href="{{ asset('assets/images/logo/group.png') }}" type="image/x-icon">
        <link rel="shortcut icon" href="{{ asset('assets/images/logo/group.png') }}" type="image/x-icon">
        <title>@yield('title') {{ config('app.name', 'Arcon Admin') }}</title>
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
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/scrollbar.css')}}">
        @yield('css')
        <!-- Plugins css Ends-->
        <!-- Bootstrap css-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/bootstrap.css')}}?v=0201221455">
        <!-- App css-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}?v=0201221455">
        <link id="color" rel="stylesheet" href="{{asset('assets/css/color-1.css')}}" media="screen">
        <!-- Responsive css-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/responsive.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/custom.css')}}?v=2304221853">
        @yield('style')
    </head>
    <body>
        <!-- loader starts-->
        <div class="loader-wrapper">
            <div class="loader-index"><span></span></div>
            <svg>
                <defs></defs>
                <filter id="goo">
                    <fegaussianblur in="SourceGraphic" stddeviation="11" result="blur"></fegaussianblur>
                    <fecolormatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="goo"> </fecolormatrix>
                </filter>
            </svg>
        </div>
        <!-- loader ends-->
        <!-- tap on top starts-->
        <div class="tap-top"><i data-feather="chevrons-up"></i></div>
        <!-- tap on tap ends-->
        <!-- page-wrapper Start-->
        <div class="page-wrapper compact-wrapper" id="pageWrapper">
            <!-- Page Header Start-->
            <div class="page-header">
                <div class="header-wrapper row m-0">
                    <div class="header-logo-wrapper col-auto p-0">
                        <div class="logo-wrapper"><a href="{{ route('dashboard') }}"><img class="img-fluid" src="{{ asset('assets/images/logo/group.png') }}" alt=""></a></div>
                        <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i></div>
                    </div>
                    <div class="left-header col horizontal-wrapper ps-0">&nbsp;</div>
                    <div class="nav-right col-8 pull-right right-header p-0">
                        <ul class="nav-menus">
                            <!-- <li>
                                <div class="mode"><i class="fa fa-moon-o"></i></div>
                            </li> -->
                            <li class="profile-nav p-0 me-0">
                                <div class="media profile-media">
                                    <img class="b-r-10" src="{{URL::asset('assets/images/avatar/avatar2.jpg')}}" alt="" />
                                    <div class="media-body">
                                        <span class="text-uppercase">{{Auth::user()->name}}</span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Page Header Ends   -->
            <!-- Page Body Start-->
            <div class="page-body-wrapper">
                <!-- Page Sidebar Start-->
                <div class="sidebar-wrapper">
                    <div>
                        <div class="logo-wrapper">
                            <a href="{{ route('dashboard') }}"><img class="img-fluid for-light w-25" src="{{ asset('assets/images/logo/group.png') }}" alt=""><img class="img-fluid for-dark w-25" src="{{ asset('assets/images/logo/group.png') }}" alt=""></a>
                            <div class="back-btn"><i class="fa fa-angle-left"></i></div>
                            <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i></div>
                        </div>
                        <div class="logo-icon-wrapper"><a href="{{ route('dashboard') }}"><img class="img-fluid" src="{{ asset('assets/images/logo/group.png') }}" alt="" width="30px"></a></div>
                        <nav class="sidebar-main">
                            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
                            <div id="sidebar-menu">
                                <ul class="sidebar-links" id="simple-bar">
                                    <li class="back-btn">
                                        <a href="{{ route('dashboard') }}"><img class="img-fluid" src="{{ asset('assets/images/logo/group.png') }}" alt=""></a>
                                        <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i></div>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-dashboard" class="sidebar-link sidebar-title link-nav" href="{{ route('dashboard') }}"><i data-feather="home"> </i><span>Dashboard</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-academics" class="sidebar-link sidebar-title link-nav" href="{{ route('upcomingevent.index') }}"><i data-feather="database"></i><span>Create Upcoming Events</span></a>
                                    </li>
                                    
                                    <li class="sidebar-list">
                                        <a id="nav-assetment" class="sidebar-link sidebar-title link-nav" href="{{ route('skillsassetment.index') }}"><i data-feather="database"></i><span>Create Skills Assetment</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-admmissionenquiry" class="sidebar-link sidebar-title link-nav" href="{{ route('contactenquiry.index') }}"><i data-feather="database"></i><span>Contact Enquiry List</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-eventregister" class="sidebar-link sidebar-title link-nav" href="{{ route('eventregister') }}"><i data-feather="database"></i><span>Event Register User List</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-nominateduser" class="sidebar-link sidebar-title link-nav" href="{{ route('nominateduser') }}"><i data-feather="database"></i><span>Nominated User List</span></a>
                                    </li>
                                   
                                    <li class="sidebar-list">
                                        <a id="nav-news" class="sidebar-link sidebar-title link-nav" href="{{ route('mainbanner.index') }}"><i data-feather="database"></i><span>Create Main Banner</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-eventgallery" class="sidebar-link sidebar-title link-nav" href="{{ route('banner.index') }}"><i data-feather="database"></i><span>Create HP Carosal Banner</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-aboutus" class="sidebar-link sidebar-title link-nav" href="{{ route('aboutus.index') }}"><i data-feather="database"></i><span>Create About Banner</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-contactus" class="sidebar-link sidebar-title link-nav" href="{{ route('contactus.index') }}"><i data-feather="database"></i><span>Create Contact Banner</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-resource" class="sidebar-link sidebar-title link-nav" href="{{ route('resource.index') }}"><i data-feather="database"></i><span>Create Resource Banner</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-upcomingeventmain" class="sidebar-link sidebar-title link-nav" href="{{ route('upcomingeventmain.index') }}"><i data-feather="database"></i><span>Create Event Banner</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-homepage" class="sidebar-link sidebar-title link-nav" href="{{ route('homepage.index') }}"><i data-feather="database"></i><span>Create Homepage SEO</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-homepagepopup" class="sidebar-link sidebar-title link-nav" href="{{ route('homepagepopup.index') }}"><i data-feather="database"></i><span>Create Homepage Popup</span></a>
                                    </li>
                                   
                                    <li class="sidebar-list border-top">
                                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i data-feather="log-in"></i><span>Logout</span></a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hide">@csrf</form>
                                    </li>
                                </ul>
                            </div>
                            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
                        </nav>
                    </div>
                </div>

                <!-- Page Sidebar Ends-->
                <div class="page-body">
                    <div class="container-fluid">
                        <div class="page-title">
                            <div class="row">
                                <div class="col-6">
                                    @yield('breadcrumb-title')
                                </div>
                                <div class="col-6">
                                    <ol class="breadcrumb">
                                        @yield('breadcrumb-items')
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Container-fluid starts-->
                    @yield('content')
                    <!-- Container-fluid Ends-->
                </div>
                <!-- footer start-->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6 footer-copyright">
                                <!-- <p class="mb-0">Copyright {{date('Y')}} {{ config('app.name', 'Bookster') }} All rights reserved.</p> -->
                                &nbsp;
                            </div>
                            <div class="col-md-6">
                                <p class="pull-right mb-0">Developed by Appic</p>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <!-- latest jquery-->
        <script src="{{asset('assets/js/jquery-3.5.1.min.js')}}"></script>
        <script src="{{asset('assets/js/datepicker/daterange-picker/moment.min.js')}}"></script>
        <!-- Bootstrap js-->
        <script src="{{asset('assets/js/bootstrap/bootstrap.js')}}?v=0201221455"></script>
        <!-- feather icon js-->
        <script src="{{asset('assets/js/icons/feather-icon/feather.min.js')}}"></script>
        <script src="{{asset('assets/js/icons/feather-icon/feather-icon.js')}}"></script>
        <!-- scrollbar js-->
        <script src="{{asset('assets/js/scrollbar/simplebar.js')}}"></script>
        <script src="{{asset('assets/js/scrollbar/custom.js')}}?v=0201221455"></script>
        <!-- Sidebar jquery-->
        <script src="{{asset('assets/js/config.js')}}"></script>
        <!-- Plugins JS start-->
        @yield('script')
        <script src="{{asset('assets/js/sidebar-menu.js')}}"></script>
        <script src="{{asset('assets/js/notify/bootstrap-notify.min.js')}}"></script>
        <!-- Plugins JS Ends-->
        <!-- Theme js-->
        <script src="{{asset('assets/js/script.js')}}?v=0201221455"></script>
        <script type="text/javascript">
        function as() {
            var array = new Array();
            array['base_url_image'] = '{{url('/')}}/assets/images/';
            return array;
        }
        </script>
        <script src="{{asset('assets/js/common.js')}}?v=1100230622"></script>
        <script>
            $(document).ready(function() {
                @yield('pagejsready')
                @if(session()->has('successmessage'))
                    functions.notification('success','{{ session()->get("successmessage") }}');
                @endif
                @if(session()->has('errormessage'))
                    functions.notification('failed','{{ session()->get("errormessage") }}');
                @endif
            });
            @yield('pagejsinner')
        </script>
    </body>
</html>
