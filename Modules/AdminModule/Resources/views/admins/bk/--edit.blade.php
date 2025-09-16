@extends("commonmodule::layouts.master")

@section('title', __('trans.edit_admin'))

@section('breadcrumb')

@endsection

@section('styles')
    <style>
        .nav-link.invalid-tab {
            color: #dc3545 !important;
            /*background-color: #dc3545 !important; !* Bootstrap danger red *!*/
            /*border-radius: .375rem;*/
        }

        .nav-link.invalid-tab::before {
            content: "\f06a"; /* Font Awesome exclamation icon */
            font-family: "Font Awesome 6 Free";
            font-weight: 900; /* required for solid icons */
            color: #dc3545;
            margin-right: 6px;
            margin-left: 6px;
            font-size: 1em;
        }
    </style>
@endsection

@section('content')

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-containers container-fluids">

            {{Form::open([
                'method'=>'post',
                'route'=>['handleEditAdmin',$admin->id],
                'enctype'=>'multipart/form-data',
                'id'=>'form',
            ])}}

            <!--begin::Toolbar-->
            <div id="kt_app_toolbar" class="app-toolbar pt-1 pb-2">
                <!--begin::Toolbar container-->
                <div id="kt_app_toolbar_container"
                     class="app-container container-fluid d-flex align-items-stretch">
                    <!--begin::Toolbar wrapper-->
                    <div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
                        <!--begin::Page title-->
                        <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
                            <!--begin::Title-->
                            <h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">
                                {{__('trans.edit_admin')}}
                            </h1>
                            <!--end::Title-->
                            <!--begin::Breadcrumb-->
                            <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
                                <!--begin::Item-->
                                <li class="breadcrumb-item text-muted">
                                    <a href="/" class="text-muted text-hover-primary">{{__('trans.dashboard')}}</a>
                                </li>
                                <!--end::Item-->
                                <!--begin::Item-->
                                <li class="breadcrumb-item">
                                    <span class="bullet bg-gray-500 w-5px h-2px"></span>
                                </li>
                                <!--end::Item-->
                                <!--begin::Item-->
                                <li class="breadcrumb-item text-muted">{{__('trans.settings')}}</li>
                                <!--end::Item-->
                                <!--begin::Item-->
                                <li class="breadcrumb-item">
                                    <span class="bullet bg-gray-500 w-5px h-2px"></span>
                                </li>
                                <!--end::Item-->
                                <!--begin::Item-->
                                <li class="breadcrumb-item text-muted">{{__('trans.edit_admin')}}</li>
                                <!--end::Item-->
                            </ul>
                            <!--end::Breadcrumb-->
                        </div>
                        <!--end::Page title-->
                        <div class="d-flex align-items-center gap-2 gap-lg-3">
                            <button type="submit"
                                    class="btn btn-primary mr-1 waves-effect waves-float waves-light">
                                {{__('trans.update')}}
                            </button>
                        </div>
                    </div>
                    <!--end::Toolbar wrapper-->
                </div>
                <!--end::Toolbar container-->
            </div>
            <!--end::Toolbar-->
            <div>

                <div class="row justify-content-center">
                    <div class="col-md-12 text-center">
                        <!-- Image Upload -->
                        <div class="d-flex justify-content-center mb-4 align-items-center">
                            <div class="position-relative" style="width: 120px; height: 120px;">
                                <input type="file" accept=".png,.jpg,.jpeg" name="image_file" id="image_file"
                                       class="d-none">
                                <label for="image_file"
                                       class="d-block w-100 h-100 rounded-circle border border-2 border-success"
                                       style="background-image: url('{{$admin->image_path ?? asset('assets/media/avatars/blank.png')}}'); background-size: cover; background-position: center; cursor: pointer;">
                                </label>
                                <span class="tooltip" id="image_input_tooltip">Click to remove or revert</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-10">

                        <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center active"
                                   id="tab0-tab"
                                   data-bs-toggle="tab" href="#tab0"
                                   aria-controls="tab0"
                                   role="tab"
                                   aria-selected="true">
                                    <span class="d-none d-sm-block">
                                        {{__('trans.account_information')}}
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center"
                                   id="tab1-tab"
                                   data-bs-toggle="tab" href="#tab1"
                                   aria-controls="tab1"
                                   role="tab"
                                   aria-selected="true">
                                    <span class="d-none d-sm-block">
                                        {{__('trans.basic_information')}}
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center"
                                   id="tab2-tab"
                                   data-bs-toggle="tab" href="#tab2"
                                   aria-controls="tab2"
                                   role="tab"
                                   aria-selected="true">
                                    <span class="d-none d-sm-block">
                                        {{__('trans.contact_information')}}
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center"
                                   id="tab3-tab"
                                   data-bs-toggle="tab" href="#tab3"
                                   aria-controls="tab3"
                                   role="tab"
                                   aria-selected="true">
                                    <span class="d-none d-sm-block">
                                        {{__('trans.account_subscription')}}
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center"
                                   id="tab4-tab"
                                   data-bs-toggle="tab" href="#tab4"
                                   aria-controls="tab4"
                                   role="tab"
                                   aria-selected="true">
                                    <span class="d-none d-sm-block">
                                        {{__('trans.documentation')}}
                                    </span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content">

                            <div class="tab-pane fade  show active"
                                 id="tab0"
                                 aria-labelledby="tab0-tab"
                                 role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6">


                                        <!-- Input Fields -->
                                        <div class="row g-3 mb-3">
                                            <div class="col-12">
                                                <label for="username"
                                                       class="form-label required">{{__('trans.username')}}</label>
                                                <input type="text" id="username" class="form-control" name="username"
                                                       placeholder="{{__('trans.username')}}"
                                                       value="{{$admin->username}}">
                                                <span class="text-danger" id="username_error"></span>
                                            </div>
                                            <div class="col-12">
                                                <label for="password"
                                                       class="form-label">{{__('trans.password')}}</label>
                                                <input type="password" id="password" name="password"
                                                       class="form-control"
                                                       placeholder="{{__('trans.password')}}">
                                                <span class="text-danger" id="password_error"></span>
                                            </div>

                                            <div class="col-12">
                                                <label for="password_confirmation"
                                                       class="form-label">{{__('trans.password_confirmation')}}</label>
                                                <input type="password" id="password_confirmation"
                                                       name="password_confirmation"
                                                       class="form-control"
                                                       placeholder="{{__('trans.password_confirmation')}}">
                                            </div>
                                            <div class="col-12">
                                                <div class="alert alert-warning">
                                                    {{--                                    <h4>{{__('trans._info_msg')}}</h4>--}}
                                                    <p class="m-0">{{__('trans.change_pass_hint')}}</p>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                    <div class="col-md-6">
                                        <!-- Dropdowns -->
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-12">
                                                <label for="type"
                                                       class="form-label required">{{__('trans.type')}}</label>
                                                <select name="type" id="type" class="form-select">
                                                    @foreach(getStaticData('admin_type') ?? [] as $admin_type)
                                                        <option @if($admin->type == $admin_type['name']) selected @endif
                                                        value="{{$admin_type['name'] ?? ''}}">{{$admin_type['title'] ?? ''}}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger" id="type_error"></span>
                                            </div>
                                            <div class="col-12">
                                                <label for="role"
                                                       class="form-label required">{{__('trans.role')}}</label>
                                                <select id="role" class="form-select" name="role_id">
                                                    @foreach($roles as $role)
                                                        <option @if($role->id == $admin->role_id) selected
                                                                @endif  value="{{$role->id}}">{{$role->title}}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger" id="role_id_error"></span>
                                            </div>

                                            <div class="col-12">
                                                <label for="branch"
                                                       class="form-label required">{{__('trans.branch')}}</label>
                                                <select id="branch" class="form-select" data-control="select2"
                                                        data-placeholder="" name="branch_ids[]"
                                                        multiple="multiple">
                                                    @foreach($branches as $branch)
                                                        <option
                                                            @if(in_array($branch->id,$admin->branches->pluck('id')->toArray())) selected
                                                            @endif value="{{$branch->id}}">{{$branch->title}}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger" id="branch_ids_error"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade"
                                 id="tab1"
                                 aria-labelledby="tab1-tab"
                                 role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label for="client_name"
                                               class="form-label required">{{__('trans.client_name')}}</label>
                                        <input type="text" id="client_name" class="form-control" name="client_name"
                                               placeholder="{{__('trans.client_name')}}">
                                        <span class="text-danger" id="client_name_error"></span>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="client_type"
                                               class="form-label required">{{__('trans.client_type')}}</label>
                                        <input type="text" id="client_type" class="form-control" name="client_type"
                                               placeholder="{{__('trans.client_type')}}">
                                        <span class="text-danger" id="client_type_error"></span>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="industry"
                                               class="form-label required">{{__('trans.industry')}}</label>
                                        <input type="text" id="client_type" class="form-control" name="industry"
                                               placeholder="{{__('trans.industry')}}">
                                        <span class="text-danger" id="industry_error"></span>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="business_address"
                                               class="form-label required">{{__('trans.business_address')}}</label>
                                        <textarea id="business_address" class="form-control" name="business_address"
                                                  placeholder="{{__('trans.business_address')}}" rows="4"></textarea>
                                        <span class="text-danger" id="business_address_error"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade"
                                 id="tab2"
                                 aria-labelledby="tab2-tab"
                                 role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label for="name" class="form-label required">{{__('trans.name')}}</label>
                                        <input type="text" id="name" class="form-control" name="name"
                                               placeholder="{{__('trans.name')}}" value="{{$admin->name}}">
                                        <span class="text-danger" id="name_error"></span>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="position"
                                               class="form-label required">{{__('trans.position')}}</label>
                                        <input type="text" id="position" class="form-control" name="position"
                                               placeholder="{{__('trans.position')}}" value="{{$admin->position}}">
                                        <span class="text-danger" id="position_error"></span>
                                    </div>


                                    <div class="col-md-6 mb-2">
                                        <label for="account-phone"
                                               class="form-label required">{{__('trans.phone')}}</label>
                                        <input type="tel" id="account-phone" class="form-control" name="phone"
                                               value="{{$admin->phone}}">
                                        <span class="text-danger" id="phone_error"></span>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label for="email" class="form-label required">{{__('trans.email')}}</label>
                                        <input type="email" id="email" class="form-control" name="email"
                                               placeholder="{{__('trans.email')}}" value="{{$admin->email}}">
                                        <span class="text-danger" id="email_error"></span>
                                    </div>

                                </div>
                            </div>

                            <div class="tab-pane fade"
                                 id="tab3"
                                 aria-labelledby="tab3-tab"
                                 role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label for="register_date"
                                               class="form-label required">{{__('trans.register_date')}}</label>
                                        <input type="text" id="register_date" class="form-control date"
                                               name="register_date" value="{{$admin->register_date}}"
                                               placeholder="{{__('trans.register_date')}}">
                                        <span class="text-danger" id="register_date_error"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="subscription_plans"
                                               class="form-label required">{{__('trans.subscription_plans')}}</label>
                                        <select name="subscription_plans" id="subscription_plans" class="form-select">
                                            @foreach(getStaticData('subscription_plans') ?? [] as $plans)
                                                <option @if($plans['name']  == $admin->subscription_plans) selected
                                                        @endif
                                                        value="{{$plans['name'] ?? ''}}">{{$plans['title'] ?? ''}}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger" id="subscription_plan_error"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="subscription_status"
                                               class="form-label required">{{__('trans.subscription_status')}}</label>
                                        <select name="subscription_status" id="subscription_status" class="form-select">
                                            @foreach(getStaticData('subscription_status') ?? [] as $plans)
                                                <option @if($plans['name']  == $admin->subscription_status) selected
                                                        @endif
                                                        value="{{$plans['name'] ?? ''}}">{{$plans['title'] ?? ''}}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger" id="subscription_status_error"></span>
                                    </div>
                                    <div class="col-md-6 mb-2" id="trail_expiration_date_section" style="display: none">
                                        <label for="trail_expiration_date"
                                               class="form-label required">{{__('trans.trail_expiration_date')}}</label>
                                        <input type="text" id="trail_expiration_date" class="form-control date"
                                               name="trail_expiration_date" value="{{$admin->trail_expiration_date}}"
                                               placeholder="{{__('trans.trail_expiration_date')}}">
                                        <span class="text-danger" id="trail_expiration_date_error"></span>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="next_billing_date"
                                               class="form-label required">{{__('trans.next_billing_date')}}</label>
                                        <input type="text" id="next_billing_date" class="form-control date"
                                               name="next_billing_date" value="{{$admin->next_billing_date}}"
                                               placeholder="{{__('trans.next_billing_date')}}">
                                        <span class="text-danger" id="next_billing_date_error"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="payment_method"
                                               class="form-label required">{{__('trans.payment_method')}}</label>
                                        <select name="payment_method" id="payment_method" class="form-select">
                                            @foreach(getStaticData('payment_method') ?? [] as $plans)
                                                <option @if($plans['name']  == $admin->payment_method) selected @endif
                                                value="{{$plans['name'] ?? ''}}">{{$plans['title'] ?? ''}}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger" id="payment_method_error"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="invoice_status"
                                               class="form-label required">{{__('trans.invoice_status')}}</label>
                                        <select name="invoice_status" id="invoice_status" class="form-select">
                                            @foreach(getStaticData('invoice_status') ?? [] as $plans)
                                                <option @if($plans['name']  == $admin->invoice_status) selected @endif
                                                value="{{$plans['name'] ?? ''}}">{{$plans['title'] ?? ''}}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger" id="invoice_status_error"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade"
                                 id="tab4"
                                 aria-labelledby="tab4-tab"
                                 role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label for="signed_contract"
                                               class="form-label required">{{__('trans.signed_contract')}}</label>
                                        <input type="file" id="signed_contract" class="form-control"
                                               name="signed_contract" accept="application/pdf"
                                               placeholder="{{__('trans.signed_contract')}}">
                                        <span class="text-danger" id="signed_contract_error"></span>
                                        @if($admin->signed_contract_path)
                                            <div>
                                                <a target="_blank" href="{{$admin->signed_contract_path}}">
                                                    {{__('trans.show_file')}}
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            {{Form::close()}}
        </div>
    </div>
@endsection
@section('scripts')
    {{-- Page js files --}}
    <script>
        $('.date').flatpickr();

        $('[name="subscription_status"]').on('change', function () {
            let subscription_status = $(this).val();
            $('#trail_expiration_date_section').hide();
            if (subscription_status == 'trial') {
                $('#trail_expiration_date_section').show();
            }
        }).trigger('change');
        $('#form').submit((e) => {
            e.preventDefault();
            // let data = $('#form').serialize();
            let data = new FormData(e.target);
            handleFormRequest(data)
        })

        function handleFormRequest(data) {
            showLoader();
            $('.error_span').text('')
            $.ajax({
                url: '{{route('handleEditAdmin',['id'=>$admin->id])}}',
                method: 'post',
                data: data,
                processData: false,
                contentType: false,
                success: (res) => {
                    hideLoader();
                    $('.nav-link').removeClass('invalid-tab');
                    let firstErrorTabId = null;
                    if (!res.status) {
                        $.each(res.data.validation_errors, (key, rule) => {
                            key = key.replace(/\./g, '');
                            let errorSpan = $(`#${key}_error`);
                            errorSpan.text(rule[0]);

                            // Find tab containing this field
                            let tabPane = errorSpan.closest('.tab-pane');
                            if (tabPane.length) {
                                let tabId = tabPane.attr('id');
                                // Mark tab as invalid
                                $(`.nav-tabs a[href="#${tabId}"]`).addClass('invalid-tab');

                                // Remember first tab with error to auto-activate
                                if (!firstErrorTabId) firstErrorTabId = tabId;
                            }
                        })

                        // Switch to the first tab with error
                        if (firstErrorTabId) {
                            $(`.nav-tabs a[href="#${firstErrorTabId}"]`).tab('show');
                        }
                        return;
                    }
                    show_toast('success')
                    location.href = '{{route('getAllAdmins')}}'
                }, error: () => {
                    hideLoader();
                }
            })
        }

        document.addEventListener("DOMContentLoaded", function () {
            // --- Password visibility toggle ---
            document.querySelectorAll('.input-group .btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = this.closest('.input-group').querySelector('input');
                    if (input.type === "password") {
                        input.type = "text";
                        this.querySelector('i').setAttribute('data-feather', 'eye-off');
                    } else {
                        input.type = "password";
                        this.querySelector('i').setAttribute('data-feather', 'eye');
                    }
                    if (typeof feather !== 'undefined') feather.replace();
                });
            });

            // --- Image preview ---
            const imageInput = document.getElementById("image_file");
            if (imageInput) {
                imageInput.addEventListener("change", function (e) {
                    const file = e.target.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.onload = function (event) {
                        const label = document.querySelector("label[for='image_file']");
                        if (label) {
                            label.style.backgroundImage = `url('${event.target.result}')`;
                            label.style.backgroundSize = "cover";
                            label.style.backgroundPosition = "center";
                        }
                    };
                    reader.readAsDataURL(file);
                });
            }

            // --- Optional: Reset image back to default ---
            // Just trigger manually if you want to revert
            window.resetImagePreview = function (defaultUrl) {
                const label = document.querySelector("label[for='image_file']");
                if (label) {
                    label.style.backgroundImage = `url('${defaultUrl}')`;
                }
                if (imageInput) {
                    imageInput.value = "";
                }
            };
        });

    </script>
@endsection
