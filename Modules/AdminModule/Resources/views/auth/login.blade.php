@extends("commonmodule::layouts.auth")

@section('title', __('trans.login_welcome'))

@section('styles')

@endsection

@section('content')

    <!--begin::Root-->
    <div class="d-flex flex-column flex-root" id="kt_app_root">
        <!--begin::Authentication - Sign-in -->
        <div class="d-flex flex-column flex-lg-row flex-column-fluid">
            <!--begin::Body-->
            <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
                <!--begin::Form-->
                <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                    <!--begin::Wrapper-->
                    <div class="w-lg-500px p-10">
                        <!--begin::Form-->
                        {{Form::open([
                            'class'=>'form w-100',
                            'method'=>'post',
                            'route'=>'handleLoginAdmin',
                        ])}}
                        <!--begin::Heading-->
                        <div class="text-center mb-11">
                            <!--begin::Title-->
                            <h1 class="text-gray-900 fw-bolder mb-3">{{__('trans.sign_in')}}</h1>
                            <!--end::Title-->
                            <!--begin::Subtitle-->
                            <div class="text-gray-500 fw-semibold fs-6">{{__('trans.login_welcome')}}</div>
                            <!--end::Subtitle=-->
                        </div>
                        <!--begin::Heading-->
                        <!--begin::Login options-->
                        {{--                        <div class="row g-3 mb-9">--}}
                        {{--                            <!--begin::Col-->--}}
                        {{--                            <div class="col-md-6">--}}
                        {{--                                <!--begin::Google link=-->--}}
                        {{--                                <a href="#"--}}
                        {{--                                   class="btn disabled btn-flex btn-outline btn-text-gray-700 btn-active-color-primary bg-state-light flex-center text-nowrap w-100">--}}
                        {{--                                    <img alt="Logo" src="{{asset('assets/media/svg/brand-logos/google-icon.svg')}}"--}}
                        {{--                                         class="h-15px me-3"/> &nbsp; Sign in with Google</a>--}}
                        {{--                                <!--end::Google link=-->--}}
                        {{--                            </div>--}}
                        {{--                            <!--end::Col-->--}}
                        {{--                            <!--begin::Col-->--}}
                        {{--                            <div class="col-md-6">--}}
                        {{--                                <!--begin::Google link=-->--}}
                        {{--                                <a href="#"--}}
                        {{--                                   class="btn disabled btn-flex btn-outline btn-text-gray-700 btn-active-color-primary bg-state-light flex-center text-nowrap w-100">--}}
                        {{--                                    <img alt="Logo" src="{{asset('assets/media/svg/brand-logos/apple-black.svg')}}"--}}
                        {{--                                         class="theme-light-show h-15px me-3"/>--}}
                        {{--                                    <img alt="Logo" src="{{asset('assets/media/svg/brand-logos/apple-black-dark.svg')}}"--}}
                        {{--                                         class="theme-dark-show h-15px me-3"/> &nbsp; Sign in with Apple</a>--}}
                        {{--                                <!--end::Google link=-->--}}
                        {{--                            </div>--}}
                        {{--                            <!--end::Col-->--}}
                        {{--                        </div>--}}
                        <!--end::Login options-->
                        <!--begin::Separator-->
                        <br><br><br>
                        {{--                        <div class="separator separator-content my-14">--}}
                        {{--                            <span class="w-125px text-gray-500 fw-semibold fs-7">Or with email</span>--}}
                        {{--                        </div>--}}
                        <!--end::Separator-->
                        <!--begin::Input group=-->
                        <div class="fv-row mb-8">
                            <!--begin::Email-->
                            <input type="text" name="username" placeholder="{{__('trans.username')}}"
                                   value="{{old('username')}}"
                                   autocomplete="off"
                                   class="form-control bg-transparent"/>
                            @if($errors->has('username'))
                                <div class="text-danger">{{$errors->first('username') ?? ''}}</div>
                            @endif
                            <!--end::Email-->
                        </div>
                        <!--end::Input group=-->
                        <div class="fv-row mb-3">
                            <!--begin::Password-->
                            <input type="password" placeholder="{{__('trans.password')}}" name="password"
                                   autocomplete="off"
                                   class="form-control bg-transparent"/>
                            @if($errors->has('password'))
                                <div class="text-danger">{{$errors->first('password') ?? ''}}</div>
                            @endif
                            <!--end::Password-->
                        </div>
                        <!--end::Input group=-->
                        {{--                        <!--begin::Wrapper-->--}}
                        {{--                        <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">--}}
                        {{--                            <div></div>--}}
                        {{--                            <!--begin::Link-->--}}
                        {{--                            <a href="" class="link-primary">Forgot Password ?</a>--}}
                        {{--                            <!--end::Link-->--}}
                        {{--                        </div>--}}
                        {{--                        <!--end::Wrapper-->--}}
                        <!--begin::Submit button-->
                        <div class="d-grid mb-10">
                            <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                                <!--begin::Indicator label-->
                                <span class="indicator-label">{{__('trans.sign_in')}}</span>
                                <!--end::Indicator label-->
                            </button>
                        </div>
                        <!--end::Submit button-->
                        {{Form::close()}}
                        <!--end::Form-->
                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end::Form-->
                <!--begin::Footer-->
                <div class="w-lg-500px d-flex flex-stack px-10 mx-auto">
                    <!--begin::Languages-->
                    <div class="me-10">
                        <!--begin::Toggle-->
                        <button class="btn btn-flex btn-link btn-color-gray-700 btn-active-color-primary rotate fs-base"
                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-start"
                                data-kt-menu-offset="0px, 0px">
                            @if(app()->getLocale() == 'ar')
                                <img data-kt-element="current-lang-flag" class="w-20px h-20px rounded me-3"
                                     src="{{asset('assets/media/flags/saudi-arabia.svg')}}" alt=""/>
                                <span data-kt-element="current-lang-name" class="me-1">عربي</span>
                            @else
                                <img data-kt-element="current-lang-flag" class="w-20px h-20px rounded me-3"
                                     src="{{asset('assets/media/flags/united-states.svg')}}" alt=""/>
                                <span data-kt-element="current-lang-name" class="me-1">English</span>
                            @endif
                            <span class="d-flex flex-center rotate-180">
									<i class="ki-outline ki-down fs-5 text-muted m-0"></i>
								</span>
                        </button>
                        <!--end::Toggle-->
                        <!--begin::Menu-->
                        <div
                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-4 fs-7"
                            data-kt-menu="true" id="kt_auth_lang_menu">
                            <!--begin::Menu item-->
                            <div class="menu-item px-3">
                                <a href="{{route('swapLanguage',['locale'=>'en'])}}" class="menu-link d-flex px-5"
                                   data-kt-lang="English">
										<span class="symbol symbol-20px me-4">
											<img data-kt-element="lang-flag" class="rounded-1"
                                                 src="{{asset('assets/media/flags/united-states.svg')}}" alt=""/>
										</span>
                                    <span data-kt-element="lang-name">English</span>
                                </a>
                            </div>
                            <!--end::Menu item-->
                            <!--begin::Menu item-->
                            <div class="menu-item px-3">
                                <a href="{{route('swapLanguage',['locale'=>'ar'])}}" class="menu-link d-flex px-5"
                                   data-kt-lang="Spanish">
										<span class="symbol symbol-20px me-4">
											<img data-kt-element="lang-flag" class="rounded-1"
                                                 src="{{asset('assets/media/flags/saudi-arabia.svg')}}" alt=""/>
										</span>
                                    <span data-kt-element="lang-name">عربي</span>
                                </a>
                            </div>
                            <!--end::Menu item-->
                        </div>
                        <!--end::Menu-->
                    </div>
                    <!--end::Languages-->
                    <!--begin::Links-->
                    <div class="d-flex fw-semibold text-primary fs-base gap-5">
                        <a href="" target="_blank">Terms</a>
                        <a href="" target="_blank">Plans</a>
                        <a href="" target="_blank">Contact Us</a>
                    </div>
                    <!--end::Links-->
                </div>
                <!--end::Footer-->
            </div>
            <!--end::Body-->
        </div>
        <!--end::Authentication - Sign-in-->
    </div>
    <!--end::Root-->
    {{-- content html --}} <!-- BEGIN: Content-->
    {{--    <div class="app-content content ">--}}
    {{--        <div class="content-overlay"></div>--}}
    {{--        <div class="header-navbar-shadow"></div>--}}
    {{--        <div class="content-wrapper">--}}
    {{--            <div class="content-header row">--}}
    {{--            </div>--}}
    {{--            <div class="content-body">--}}
    {{--                <div class="auth-wrapper auth-v1 px-2">--}}
    {{--                    <div class="auth-inner py-2">--}}
    {{--                        <!-- Login v1 -->--}}
    {{--                        <div class="card mb-0">--}}
    {{--                            <div class="card-body">--}}
    {{--                                <a href="javascript:void(0);" class="brand-logo">--}}
    {{--                                    <img src="{{$configs['logo'] ?? asset('public/assets/admin/app-assets/images/logo/icon.png')}}"--}}
    {{--                                         width="45" height="45" alt="">--}}
    {{--                                    <h2 class="brand-text text-primary ml-1">{{$configs['site_name'] ?? ''}}</h2>--}}
    {{--                                </a>--}}

    {{--                                <h4 class="card-title mb-1">{{__('trans.login_welcome')}} 👋</h4>--}}

    {{--                                {{Form::open([--}}
    {{--                                    'class'=>'auth-login-form mt-2',--}}
    {{--                                    'method'=>'post',--}}
    {{--                                    'route'=>'handleLoginAdmin',--}}
    {{--                                ])}}--}}
    {{--                                <div class="form-group">--}}
    {{--                                    <label for="login-username" class="form-label">{{__('trans.username')}}</label>--}}
    {{--                                    <input type="text" class="form-control" id="login-username" name="username"--}}
    {{--                                           placeholder="Ex. john" aria-describedby="login-username"--}}
    {{--                                           value="{{old('username')}}"--}}
    {{--                                           tabindex="1" autofocus/>--}}
    {{--                                    @if($errors->has('username'))--}}
    {{--                                        <div class="text-danger">{{$errors->first('username') ?? ''}}</div>--}}
    {{--                                    @endif--}}
    {{--                                </div>--}}

    {{--                                <div class="form-group">--}}
    {{--                                    <div class="d-flex justify-content-between">--}}
    {{--                                        <label for="login-password">{{__('trans.password')}}</label>--}}
    {{--                                        --}}{{--<a href="">--}}
    {{--                                        --}}{{--<small>Forgot Password?</small>--}}
    {{--                                        --}}{{--</a>--}}
    {{--                                    </div>--}}
    {{--                                    <div class="input-group input-group-merge form-password-toggle">--}}
    {{--                                        <input type="password" class="form-control form-control-merge"--}}
    {{--                                               id="login-password" name="password" tabindex="2"--}}
    {{--                                               placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"--}}
    {{--                                               aria-describedby="login-password"/>--}}
    {{--                                        <div class="input-group-append">--}}
    {{--                                            <span class="input-group-text cursor-pointer"><i--}}
    {{--                                                        data-feather="eye"></i></span>--}}
    {{--                                        </div>--}}
    {{--                                    </div>--}}
    {{--                                    @if($errors->has('password'))--}}
    {{--                                        <div class="text-danger">{{$errors->first('password') ?? ''}}</div>--}}
    {{--                                    @endif--}}
    {{--                                </div>--}}
    {{--                                <div class="form-group">--}}
    {{--                                    <div class="custom-control custom-checkbox">--}}
    {{--                                        <input class="custom-control-input" type="checkbox" id="remember-me"--}}
    {{--                                               name="remember_token" value="true"--}}
    {{--                                               tabindex="3"/>--}}
    {{--                                        <label class="custom-control-label"--}}
    {{--                                               for="remember-me"> {{__('trans.remember_me')}} </label>--}}
    {{--                                    </div>--}}
    {{--                                </div>--}}
    {{--                                <button class="btn btn-primary btn-block"--}}
    {{--                                        tabindex="4">{{__('trans.login')}}</button>--}}
    {{--                                {{Form::close()}}--}}

    {{--                                --}}{{--<p class="text-center mt-2">--}}
    {{--                                --}}{{--<span>New on our platform?</span>--}}
    {{--                                --}}{{--<a href="">--}}
    {{--                                --}}{{--<span>Create an account</span>--}}
    {{--                                --}}{{--</a>--}}
    {{--                                --}}{{--</p>--}}

    {{--                                --}}{{--<div class="divider my-2">--}}
    {{--                                --}}{{--<div class="divider-text">or</div>--}}
    {{--                                --}}{{--</div>--}}

    {{--                                --}}{{--<div class="auth-footer-btn d-flex justify-content-center">--}}
    {{--                                --}}{{--<a href="javascript:void(0)" class="btn btn-facebook">--}}
    {{--                                --}}{{--<i data-feather="facebook"></i>--}}
    {{--                                --}}{{--</a>--}}
    {{--                                --}}{{--<a href="javascript:void(0)" class="btn btn-twitter white">--}}
    {{--                                --}}{{--<i data-feather="twitter"></i>--}}
    {{--                                --}}{{--</a>--}}
    {{--                                --}}{{--<a href="javascript:void(0)" class="btn btn-google">--}}
    {{--                                --}}{{--<i data-feather="mail"></i>--}}
    {{--                                --}}{{--</a>--}}
    {{--                                --}}{{--<a href="javascript:void(0)" class="btn btn-github">--}}
    {{--                                --}}{{--<i data-feather="github"></i>--}}
    {{--                                --}}{{--</a>--}}
    {{--                                --}}{{--</div>--}}
    {{--                            </div>--}}
    {{--                        </div>--}}
    {{--                        <!-- /Login v1 -->--}}
    {{--                    </div>--}}
    {{--                </div>--}}

    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
    <!-- END: Content-->

@endsection
@section('vendor-script')
    {{-- vendor files --}}

@endsection

@section('scripts')
    {{-- Page js files --}}

@endsection
