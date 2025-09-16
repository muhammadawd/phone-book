@extends("commonmodule::layouts.master")

@section('title', __('trans.add_branch'))

@section('styles')
@endsection

@section('content')

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content pt-1 flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-containers container-fluids">
            <div class="row">
                <div class="col-12 mb-1">
                    {{Form::open([
                        'method'=>'post',
                        'route'=>'handleCreateBranch',
                        'id'=>'form',
                    ])}}
                    <div class="card border-0 shadow-none">
                        <div class="card-header text-center">
                            <div class="card-title text-start">
                                <!--begin::Page title-->
                                <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
                                    <!--begin::Title-->
                                    <h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">
                                        {{__('trans.branches')}}
                                    </h1>
                                    <!--end::Title-->
                                    <!--begin::Breadcrumb-->
                                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
                                        <!--begin::Item-->
                                        <li class="breadcrumb-item text-muted">
                                            <a href="/"
                                               class="text-muted text-hover-primary">{{__('trans.dashboard')}}</a>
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
                                        <li class="breadcrumb-item text-muted">{{__('trans.branches')}}</li>
                                        <!--end::Item-->
                                    </ul>
                                    <!--end::Breadcrumb-->
                                </div>
                                <!--end::Page title-->
                            </div>
                            <div class="float-right d-flex align-items-center">
                                <button type="submit"
                                        class="btn btn-primary mr-1 waves-effect waves-float waves-light">
                                    {{__('trans.save')}}
                                </button>
                                <button type="reset" class="btn btn-outline-secondary waves-effect">
                                    {{__('trans.reset')}}
                                </button>
                            </div>
                        </div>
                        <div class="card-bodys pt-5">
                            <div class="row justify-content-center">
                                <div class="col-md-5">
                                    <div class="row">
                                        @foreach($active_languages as $active_language)
                                            <div class="col-12 mb-1">
                                                <div class="form-group row">
                                                    <div class="col-sm-12 font-weight-bolder col-form-label">
                                                        <label
                                                            for="{{$active_language->locale}}-title">{{__('trans.name')}}
                                                            ({{$active_language->native  ?? ''}})</label>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <input type="text"
                                                               id="{{$active_language->locale}}-title"
                                                               class="form-control"
                                                               name="{{$active_language->locale}}[title]"
                                                               placeholder="{{__('trans.name') .' (' . $active_language->native  ?? ''}})">
                                                        <span class="text-danger error_span"
                                                              id="{{$active_language->locale}}title_error"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        <div class="col-12 mb-1">
                                            <div class="form-group row">
                                                <div class="col-sm-12 font-weight-bolder col-form-label">
                                                    <label for="plans">{{__('trans.organizations')}}</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <select name="organization_id" class="form-select">
                                                        @foreach($organizations ?? [] as $organization)
                                                            <option value="{{$organization->id}}">{{$organization->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="text-danger error_span"
                                                          id="organization_id_error"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-1">
                                            <div class="form-group row">
                                                <div class="col-sm-12 font-weight-bolder col-form-label">
                                                    <label for="contact-info">{{__('trans.phone')}}</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="tel" id="account-phone"
                                                           class="form-control" name="phone">
                                                    <span class="text-danger error_span"
                                                          id="phone_error"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-1">
                                            <div class="form-group row">
                                                <div class="col-sm-12 font-weight-bolder col-form-label">
                                                    <label for="contact-info">{{__('trans.fax')}}</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="tel" id="account-fax"
                                                           class="form-control" name="fax">
                                                    <span class="text-danger error_span"
                                                          id="fax_error"></span>
                                                </div>
                                            </div>
                                        </div>
                                        {{--                                            <div class="col-12 mb-1">--}}
                                        {{--                                                <div class="form-group row">--}}
                                        {{--                                                    <div class="col-sm-12">--}}
                                        {{--                                                        <div class="form-check form-check-custom form-check-solids">--}}
                                        {{--                                                            <input class="form-check-input" name="include_branch"--}}
                                        {{--                                                                   type="checkbox" value="1"--}}
                                        {{--                                                                   id="customSwitch"/>--}}
                                        {{--                                                            <label class="form-check-label ms-3"--}}
                                        {{--                                                                   for="customSwitch">--}}
                                        {{--                                                                {{__('trans.include_branch')}}--}}
                                        {{--                                                            </label>--}}
                                        {{--                                                        </div>--}}
                                        {{--                                                    </div>--}}
                                        {{--                                                </div>--}}
                                        {{--                                            </div>--}}
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="row">
                                        <div class="col-12 mb-1">
                                            <div class="form-group row">
                                                <div class="col-sm-12 font-weight-bolder col-form-label">
                                                    <label for="zip">{{__('trans.zip')}}</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="number" id="zip" class="form-control"
                                                           name="zip" placeholder="{{__('trans.zip')}}">
                                                    <span class="text-danger error_span"
                                                          id="zip_error"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-1">
                                            <div class="form-group row">
                                                <div class="col-sm-12 font-weight-bolder col-form-label">
                                                    <label for="email-id">{{__('trans.vat')}}</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="text" id="vat" class="form-control"
                                                           name="vat" placeholder="{{__('trans.vat')}}">
                                                    <span class="text-danger error_span"
                                                          id="vat_error"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-1">
                                            <div class="form-group row">
                                                <div class="col-sm-12 font-weight-bolder col-form-label">
                                                    <label for="email">{{__('trans.email')}}</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="text" id="email" class="form-control"
                                                           name="email" placeholder="{{__('trans.email')}}">
                                                    <span class="text-danger error_span"
                                                          id="email_error"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-1">
                                            <div class="form-group row">
                                                <div class="col-sm-12 font-weight-bolder col-form-label">
                                                    <label for="address">{{__('trans.address')}}</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="text" id="address"
                                                           class="form-control" name="address"
                                                           placeholder="{{__('trans.address')}}">
                                                    <span class="text-danger error_span"
                                                          id="address_error"></span>
                                                </div>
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
        </div>
    </div>
@endsection
@section('scripts')
    {{-- Page js files --}}
    <script>
        $('#form').submit((e) => {
            e.preventDefault();
            let data = $('#form').serialize();
            handleFormRequest(data)
        })

        function handleFormRequest(data) {
            $('.error_span').text('')
            $.ajax({
                url: '{{route('handleCreateBranch')}}',
                method: 'post',
                data: data,
                success: (res) => {
                    if (!res.status) {
                        $.each(res.data.validation_errors, (key, rule) => {
                            key = key.replace(/\./g, '');
                            $(`#${key}_error`).text(rule[0])
                        })
                        return
                    }
                    show_toast('success')
                    location.href = '{{route('getAllBranches')}}'
                }, error: () => {
                }
            })
        }

    </script>
@endsection
