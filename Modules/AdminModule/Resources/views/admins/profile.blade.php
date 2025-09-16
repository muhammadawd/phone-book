@extends("commonmodule::layouts.master")

@section('title', __('trans.profile'))

@section('vendor-style')
    {{-- vendor css files --}}
    <link rel="stylesheet" type="text/css"
          href="{{asset('public/assets/admin/app-assets/vendors/css/vendors.min.css')}}">
    <link rel="stylesheet" type="text/css"
          href="{{asset('public/assets/admin/app-assets/vendors/css/forms/select/select2.min.css')}}">
@endsection

@section('page-style')
    {{-- Page Css files --}}
    @if(app()->getLocale() == "ar")
        <link rel="stylesheet" type="text/css"
              href="{{asset('public/assets/admin/app-assets/css-rtl/core/menu/menu-types/vertical-menu.css')}}">
    @else
        <link rel="stylesheet" type="text/css"
              href="{{asset('public/assets/admin/app-assets/css/core/menu/menu-types/vertical-menu.css')}}">
    @endif

@endsection

@section('content')
    {{-- content html --}}
    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-left mb-0">{{__('trans.manage_system')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a
                                                href="{{route('getDashboardHome')}}">{{__('trans.home')}}</a>
                                    </li>
                                    <li class="breadcrumb-item active"> {{__('trans.profile')}}
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- account setting page -->
                <section id="page-account-settings">
                    <div class="row">
                        <!-- left menu section -->
                        <div class="col-md-3 mb-2 mb-md-0">
                            <ul class="nav nav-pills flex-column nav-left">
                                <!-- general -->
                                <li class="nav-item">
                                    <a class="nav-link active" id="account-pill-general" data-toggle="pill"
                                       href="#account-vertical-general" aria-expanded="true">
                                        <i data-feather="user" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">{{__('trans.profile')}}</span>
                                    </a>
                                </li>
                                <!-- change password -->
                                <li class="nav-item">
                                    <a class="nav-link" id="account-pill-password" data-toggle="pill"
                                       href="#account-vertical-password" aria-expanded="false">
                                        <i data-feather="lock" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">{{__('trans.change_password')}}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!--/ left menu section -->

                        <!-- right content section -->
                        <div class="col-md-9">
                            <div class="card">
                                <div class="card-body">
                                    <div class="tab-content">
                                        <!-- general tab -->
                                        <div role="tabpanel" class="tab-pane active" id="account-vertical-general"
                                             aria-labelledby="account-pill-general" aria-expanded="true">
                                        {{Form::open([
                                            'id'=>'form_info',
                                            'method'=>'post',
                                            'route'=>'handleUpdateUserData',
                                        ])}}
                                        <!-- header media -->
                                            <div class="media">
                                                <a href="javascript:void(0);" class="mr-25">
                                                    <img src="{{getAuthUser('admin')->image_path ?? asset('public/assets/admin/app-assets/images/portrait/small/user_no_image.png')}}"
                                                         id="account-upload-img" class="rounded mr-50"
                                                         alt="profile image" height="80" width="80"/>
                                                </a>
                                                <!-- upload and reset button -->
                                                <div class="media-body mt-75 ml-1">
                                                    <label for="account-upload"
                                                           class="btn btn-sm btn-primary mb-75 mr-75">{{__('trans.upload')}}</label>
                                                    <input type="file" id="account-upload" hidden accept="image/*"/>
                                                    <button type="reset"
                                                            class="btn btn-sm btn-outline-secondary mb-75">{{__('trans.reset')}}</button>
                                                    <p>{{__('trans.image_file_condition')}}</p>
                                                    <span class="text-danger error_span"
                                                          id="image_file_error"></span>
                                                </div>
                                                <!--/ upload and reset button -->
                                            </div>
                                            <!--/ header media -->

                                            <!-- form -->
                                            <div class=mt-2">
                                                <div class="row">
                                                    <div class="col-12 col-sm-6">
                                                        <div class="form-group">
                                                            <label for="account-username">{{__('trans.username')}}</label>
                                                            <input type="text" class="form-control"
                                                                   id="account-username" name="username"
                                                                   value="{{getAuthUser('admin')->username ?? ''}}"
                                                                   placeholder="{{__('trans.username')}}"/>
                                                            <span class="text-danger error_span"
                                                                  id="username_error"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-sm-6">
                                                        <div class="form-group">
                                                            <label for="account-name">{{__('trans.name')}}</label>
                                                            <input type="text" class="form-control" id="account-name"
                                                                   name="name" placeholder="{{__('trans.name')}}"
                                                                   value="{{getAuthUser('admin')->name ?? ''}}"/>
                                                            <span class="text-danger error_span"
                                                                  id="name_error"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-sm-6">
                                                        <div class="form-group">
                                                            <label for="account-e-mail">{{__('trans.email')}}</label>
                                                            <input type="email" class="form-control" id="account-e-mail"
                                                                   name="email" placeholder="{{__('trans.email')}}"
                                                                   value="{{getAuthUser('admin')->email ?? ''}}"/>
                                                            <span class="text-danger error_span"
                                                                  id="name_error"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-sm-6">
                                                        <div class="form-group">
                                                            <label for="account-phone">{{__('trans.phone')}}</label>
                                                            <input type="tel" class="form-control" id="account-phone"
                                                                   name="phone" placeholder="{{__('trans.phone')}}"/>
                                                        </div>
                                                    </div>
                                                    {{--<div class="col-12 col-sm-6">--}}
                                                        {{--<label for="branch">{{__('trans.branch')}}</label>--}}
                                                        {{--<select id="branch" multiple--}}
                                                                {{--class="form-control select2"--}}
                                                                {{--name="branch_ids[]">--}}
                                                            {{--@foreach($branches as $branch)--}}
                                                                {{--<option @if(in_array($branch->id , $admin_branches)) selected--}}
                                                                        {{--@endif value="{{$branch->id}}">{{$branch->title}}</option>--}}
                                                            {{--@endforeach--}}
                                                        {{--</select>--}}
                                                        {{--<span class="text-danger error_span"--}}
                                                              {{--id="branch_ids_error"></span>--}}
                                                    {{--</div>--}}
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-primary mt-2 mr-1">
                                                            {{__('trans.save')}}
                                                        </button>
                                                        <button type="reset" class="btn btn-outline-secondary mt-2">
                                                            {{__('trans.reset')}}
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        {{Form::close()}}
                                        <!--/ form -->
                                        </div>
                                        <!--/ general tab -->

                                        <!-- change password -->
                                        <div class="tab-pane fade" id="account-vertical-password" role="tabpanel"
                                             aria-labelledby="account-pill-password" aria-expanded="false">
                                            <!-- form -->
                                            {{Form::open([
                                               'id'=>'form_password',
                                               'method'=>'post',
                                               'route'=>'handleUpdateUserPassword',
                                           ])}}
                                            <div class="row">
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group">
                                                        <label for="account-old-password">{{__('trans.old_password')}}</label>
                                                        <div class="input-group form-password-toggle input-group-merge">
                                                            <input type="password" class="form-control"
                                                                   id="account-old-password" name="old_password"
                                                                   placeholder="{{__('trans.old_password')}}"/>
                                                            <div class="input-group-append">
                                                                <div class="input-group-text cursor-pointer">
                                                                    <i data-feather="eye"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <span class="text-danger error_span"
                                                              id="old_password_error"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group">
                                                        <label for="account-new-password">{{__('trans.new_password')}}</label>
                                                        <div class="input-group form-password-toggle input-group-merge">
                                                            <input type="password" id="account-new-password"
                                                                   name="password" class="form-control"
                                                                   placeholder="{{__('trans.new_password')}}"/>
                                                            <div class="input-group-append">
                                                                <div class="input-group-text cursor-pointer">
                                                                    <i data-feather="eye"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <span class="text-danger error_span"
                                                              id="password_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group">
                                                        <label for="account-retype-new-password">{{__('trans.re_new_password')}}</label>
                                                        <div class="input-group form-password-toggle input-group-merge">
                                                            <input type="password" class="form-control"
                                                                   id="account-retype-new-password"
                                                                   name="password_confirmation"
                                                                   placeholder="{{__('trans.re_new_password')}}"/>
                                                            <div class="input-group-append">
                                                                <div class="input-group-text cursor-pointer"><i
                                                                            data-feather="eye"></i></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-primary mr-1 mt-1">
                                                        {{__('trans.save')}}
                                                    </button>
                                                    <button type="reset" class="btn btn-outline-secondary mt-1">
                                                        {{__('trans.reset')}}
                                                    </button>
                                                </div>
                                            </div>
                                        {{Form::close()}}
                                        <!--/ form -->
                                        </div>
                                        <!--/ change password -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/ right content section -->
                    </div>
                </section>
                <!-- / account setting page -->

            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection
@section('vendor-script')
    {{-- vendor files --}}

@endsection

@section('page-script')
    {{-- Page js files --}}
    <script src="{{asset('public/assets/admin/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('public/assets/admin/app-assets/vendors/js/forms/validation/jquery.validate.min.js')}}"></script>
    <script>

        var select = $('.select2')
        select.select2({
            width: '100%',
        });

        let input_phone = document.querySelector("#account-phone");
        let iti = intlTelInput(input_phone, {
            autoFormat: true,
            defaultCountry: "auto",
            nationalMode: false,
            preferredCountries: ["eg"],
            preventInvalidDialCodes: true,
            initialCountry: "eg",
        });
        iti.setNumber("{{getAuthUser('admin')->phone ?? ''}}");
        input_phone.addEventListener('focus', () => {
            let code = "+" + (iti.selectedCountryData.dialCode);
            if (!input_phone.value) {
                iti.setNumber(code)
            }
        });
        input_phone.addEventListener('blur', () => {
            // console.log(iti)
            // console.log(iti.getNumber())
            // console.log(iti.getNumberType())
            // iti.setNumber("")
        });
    </script>
    <script>

        $(function () {
            'use strict';

            let form_data = new FormData();

            // variables
            var accountUploadImg = $('#account-upload-img'),
                accountUploadBtn = $('#account-upload');

            // Update user photo on click of button
            if (accountUploadBtn) {
                accountUploadBtn.on('change', function (e) {
                    var reader = new FileReader(),
                        files = e.target.files;
                    reader.onload = function () {
                        if (accountUploadImg) {
                            accountUploadImg.attr('src', reader.result);
                        }
                    };
                    form_data.append('image_file', files[0])
                    reader.readAsDataURL(files[0]);
                });
            }

            $('#form_info').submit((e) => {
                e.preventDefault();
                var form = $('#form_info').serializeArray();
                $.each(form, (k, v) => {
                    form_data.append(v.name, v.value)
                });
                handleUpdateUserFormRequest(form_data)
            });
            $('#form_password').submit((e) => {
                e.preventDefault();
                let data = $('#form_password').serialize();
                handleUpdatePasswordFormRequest(data)
            });

            function handleUpdateUserFormRequest(data) {
                let blockUi = $('#account-vertical-general').block({
                    message: '<div class="spinner-border text-primary" role="status"></div>',
                    css: {
                        backgroundColor: 'transparent',
                        border: '0'
                    },
                    overlayCSS: {
                        backgroundColor: '#fff',
                        opacity: 0.8
                    }
                });
                $('.error_span').text('')
                $.ajax({
                    url: '{{route('handleUpdateUserData')}}',
                    method: 'post',
                    processData: false,
                    contentType: false,
                    data: data,
                    success: (res) => {
                        blockUi.unblock();
                        if (!res.status) {
                            $.each(res.data.validation_errors, (key, rule) => {
                                key = key.replace(/\./g, '');
                                $(`#${key}_error`).text(rule[0])
                            })
                            return
                        }
                        show_toast('success');
                        location.reload();
                    }, error: () => {
                        blockUi.unblock();
                    }
                })
            }

            function handleUpdatePasswordFormRequest(data) {
                let blockUi = $('#account-vertical-password').block({
                    message: '<div class="spinner-border text-primary" role="status"></div>',
                    css: {
                        backgroundColor: 'transparent',
                        border: '0'
                    },
                    overlayCSS: {
                        backgroundColor: '#fff',
                        opacity: 0.8
                    }
                });
                $('.error_span').text('')
                $.ajax({
                    url: '{{route('handleUpdateUserPassword')}}',
                    method: 'post',
                    data: data,
                    success: (res) => {
                        blockUi.unblock();
                        if (!res.status) {
                            $.each(res.data.validation_errors, (key, rule) => {
                                key = key.replace(/\./g, '');
                                $(`#${key}_error`).text(rule[0])
                            })
                            return
                        }
                        show_toast('success');
                        // location.reload();
                    }, error: () => {
                        blockUi.unblock();
                    }
                })
            }
        });
    </script>
@endsection
