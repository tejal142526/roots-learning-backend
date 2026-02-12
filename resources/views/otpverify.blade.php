

@extends('layouts.admin.auth')
@section('title', 'Verify Otp | ')

@section('content')


<script>
    setTimeout(function (){
        document.getElementById('resend-otp-time').style.display = 'block';           
    }, 30000)
</script>


<section class="vh-100 d-flex align-items-center login-back">
    <div class="col-4 offset-4">
        <div class="card">
            <div class="card-header text-center">
                <img src="{{ asset('assets/images/logo/group.png') }}" alt="">
            </div>
            <div class="card-body">
                <h4 class="text-center">Enter OTP</h4>
                    <p class="d-block text-center mt-4 mb-4">Please enter your otp to continue</p>
                    <form action="{{route('otp.verify')}}" method="POST" id="manager-loginotp-form">
                    @csrf
                        <div class="form-group">
                            <div class="d-flex justify-content-between">
                               <label for="signin-number">OTP</label>
                                <label>
                                    <a href="{{route('otp.resend')}}" style="display:none" id="resend-otp-time" tabindex="3">Resend OTP </a></label>

                            </div>

                            <input type="text" class="form-control" name="otp_number" id="signin-number">
                            <!-- <label class="form-group-error">Error comes here</label> -->
                        </div>
                        <a href="javascript:$('#manager-loginotp-form').submit();" class="btn btn-login login-main-btn btn-red w-100">Sign In</a>
                    </form>
                    <form action="{{route('logout')}}" id="logout" method="post">
                    @csrf
                    <div class="text-center">
                        <a href="javascript:$('#logout').submit();" class="link mt-4 d-inline-flex align-items-center">
                            <!-- <a href="javascript:$('#logout').submit();" class="btn btn-login btn-red {{ request()->route()->getName() == 'logout' ? 'active-link' : '' }}"> -->
                            <svg class="mr-2" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" viewBox="0 0 24 24">
                                    <defs>
                                        <clipPath id="clip-path">
                                        <rect width="24" height="24" fill="none"/>
                                        </clipPath>
                                    </defs>
                                    <g id="ico_24_ui_sign_out" data-name="ico / 24 / ui / sign_out">
                                        <path id="Icon_color" data-name="Icon color" d="M7.5,18H2a2,2,0,0,1-2-2V2A2,2,0,0,1,2,0H7.5A.5.5,0,0,1,8,.5v1a.5.5,0,0,1-.5.5H2V16H7.5a.5.5,0,0,1,.5.5v1A.5.5,0,0,1,7.5,18Zm4.785-3a.5.5,0,0,1-.355-.148l-.71-.7a.5.5,0,0,1,0-.71L14.67,10H4.5A.5.5,0,0,1,4,9.5v-1A.5.5,0,0,1,4.5,8H14.67L11.22,4.56a.489.489,0,0,1,0-.7l.71-.71a.5.5,0,0,1,.709,0L17.78,8.28a.768.768,0,0,1,.22.53v.38a.755.755,0,0,1-.22.53L12.64,14.85A.5.5,0,0,1,12.285,15Z" transform="translate(3 3)" fill="#fe6501 " />
                                    </g>
                                </svg>
                            Logout
                        </a>
                    </div>
            </form>
                </div>
        </div>
    </div>
</section>
@endsection
