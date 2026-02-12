@extends('layouts.admin.auth')
@section('title', 'Login')

@section('css')
@endsection

@section('style')
@endsection

@section('content')
<div class="container-fluid login-back">
    <div class="row">
        <div class="col-12">
            <div class="login-card">
                <div>
                    <div class="login-main">
                        <div>
                            <a class="logo"><img class="img-fluid for-light w-50" src="{{ asset('assets/images/logo/group.png') }}" alt="looginpage"><img class="img-fluid for-dark" src="{{ asset('assets/images/logo/group.png') }}" alt="looginpage" style="width: 10%;"></a>
                        </div>
                        <form class="theme-form" method="POST" action="{{ route('login') }}">
                            @csrf
                            <h4>Sign in to Root Learning</h4>
                            <p>Enter your email & password to login</p>
                            <div class="form-group">
                                <label class="col-form-label">Email Address</label>
                                <input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('E-Mail Address') }}" required autofocus>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Password</label>
                                <input class="form-control" type="password" name="password" placeholder="*********" required autocomplete="current-password">
                                <!-- <div class="show-hide"><span class="show"></span></div> -->
                            </div>
                            <div class="form-group mb-0">
                                <button class="btn btn-login login-main-btn btn-red w-100" type="submit">Sign in</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
@endsection

@section('pagejsready')
@endsection

@section('pagejsinner')
@endsection