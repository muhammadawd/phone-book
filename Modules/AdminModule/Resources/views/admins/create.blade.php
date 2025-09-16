@extends("commonmodule::layouts.master")

@section('title', __('trans.add_admin'))

@section('breadcrumb')

@endsection

@section('styles')
@endsection

@section('content')

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-containers container-fluids">

            {{Form::open([
                'method'=>'post',
                'route'=>'handleCreateAdmin',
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
                                {{__('trans.add_admin')}}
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
                                <li class="breadcrumb-item text-muted">{{__('trans.add_admin')}}</li>
                                <!--end::Item-->
                            </ul>
                            <!--end::Breadcrumb-->
                        </div>
                        <!--end::Page title-->
                        <div class="d-flex align-items-center gap-2 gap-lg-3">
                            <button type="submit"
                                    class="btn btn-primary mr-1 waves-effect waves-float waves-light">
                                {{__('trans.save')}}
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
                                       style="background-image: url('{{asset('assets/media/avatars/blank.png')}}'); background-size: cover; background-position: center; cursor: pointer;">
                                </label>
                                <span class="tooltip" id="image_input_tooltip">Click to remove or revert</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">


                        <!-- Input Fields -->
                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label for="name" class="form-label required">{{__('trans.name')}}</label>
                                <input type="text" id="name" class="form-control" name="name"
                                       placeholder="{{__('trans.name')}}">
                                <span class="text-danger error_span" id="name_error"></span>
                            </div>

                            <div class="col-12">
                                <label for="username" class="form-label required">{{__('trans.username')}}</label>
                                <input type="text" id="username" class="form-control" name="username"
                                       placeholder="{{__('trans.username')}}">
                                <span class="text-danger error_span" id="username_error"></span>
                            </div>
                            <div class="col-12">
                                <label for="password" class="form-label required">{{__('trans.password')}}</label>
                                <input type="password" id="password" name="password" class="form-control"
                                       placeholder="{{__('trans.password')}}">
                                <span class="text-danger error_span" id="password_error"></span>
                            </div>

                            <div class="col-12">
                                <label for="password_confirmation"
                                       class="form-label required">{{__('trans.password_confirmation')}}</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control" placeholder="{{__('trans.password_confirmation')}}">
                            </div>
                        </div>


                    </div>
                    <div class="col-md-5">
                        <!-- Dropdowns -->
                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label for="type" class="form-label required">{{__('trans.type')}}</label>
                                <select name="type" id="type" class="form-select">
                                    @foreach(getStaticData('admin_type') ?? [] as $admin_type)
                                        <option
                                            value="{{$admin_type['name'] ?? ''}}">{{$admin_type['title'] ?? ''}}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error_span" id="type_error"></span>
                            </div>
                            <div class="col-12" id="organization_section" style="display: none">
                                <label for="organization_id"
                                       class="form-label required">{{__('trans.organizations')}}</label>
                                <select name="organization_id" id="organization_id" class="form-select">
                                    <option value="">{{__('trans.choose')}}</option>
                                    @foreach($organizations ?? [] as $organization)
                                        <option
                                            value="{{$organization->id}}">{{$organization->name ?? ''}}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error_span" id="organization_id_error"></span>
                            </div>
                            <div class="col-12" style="display: none" id="branches_section">
                                <label for="branch" class="form-label required">{{__('trans.branch')}}</label>
                                <select id="branch" class="form-select" data-control="select2"
                                        data-placeholder="{{__('trans.choose')}}" name="branch_ids[]" multiple="multiple">
                                </select>
                                <span class="text-danger error_span" id="branch_ids_error"></span>
                            </div>

                            <div class="col-12">
                                <label for="account-phone" class="form-label required">{{__('trans.phone')}}</label>
                                <input type="tel" id="account-phone" class="form-control" name="phone">
                                <span class="text-danger error_span" id="phone_error"></span>
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label required">{{__('trans.email')}}</label>
                                <input type="email" id="email" class="form-control" name="email"
                                       placeholder="{{__('trans.email')}}">
                                <span class="text-danger error_span" id="email_error"></span>
                            </div>

                            <div class="col-12">
                                <label for="role" class="form-label required">{{__('trans.role')}}</label>
                                <select id="role" class="form-select" name="role_id">
                                    @foreach($roles as $role)
                                        <option value="{{$role->id}}">{{$role->title}}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error_span" id="role_id_error"></span>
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
                url: '{{route('handleCreateAdmin')}}',
                method: 'post',
                data: data,
                processData: false,
                contentType: false,
                success: (res) => {
                    hideLoader();
                    if (!res.status) {
                        $.each(res.data.validation_errors, (key, rule) => {
                            key = key.replace(/\./g, '');
                            $(`#${key}_error`).text(rule[0])
                        })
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

        $('[name="type"]').on('change', function () {
            let type = $('[name="type"]').val();
            $("#branches_section").hide();
            $("#organization_section").hide();
            if (type == 'user') {
                $("#branches_section").show();
                $("#organization_section").show();
            }
            $('#branch').empty().trigger('change');
        }).trigger('change');

        $('#organization_id').on('change', function () {
            let orgId = $(this).val();
            let type = $('[name="type"]').val();

            if (type === 'user' && orgId) {
                callBranchesApi(orgId);
            } else {
                $('#branch').empty().trigger('change');
            }
        });

        function callBranchesApi(orgId) {
            showLoader();
            $.ajax({
                url: '{{route('getAllBranchesApi')}}',
                type: 'GET',
                data: {
                    organization_id: orgId
                },
                success: function (res) {
                    let $branchSelect = $('#branch');
                    $branchSelect.empty();

                    if (res.data && res.data.length > 0) {
                        res.data.forEach(function (branch) {
                            console.log(branch)
                            $branchSelect.append(
                                new Option(branch.title, branch.id, false, false)
                            );
                        });
                    }

                    $branchSelect.trigger('change');
                    hideLoader();
                },
                error: function (xhr) {
                    hideLoader();
                    console.error("Error fetching branches", xhr);
                }
            });
        }
    </script>
@endsection
