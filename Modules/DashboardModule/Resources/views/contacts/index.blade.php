@extends("commonmodule::layouts.master")

@section('title', __('trans.all_contacts'))

@section('breadcrumb')
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar pt-6 pb-2">
        <!--begin::Toolbar container-->
        <div id="kt_app_toolbar_container"
             class="app-container container-fluid d-flex align-items-stretch">
            <!--begin::Toolbar wrapper-->
            <div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
                <!--begin::Page title-->
                <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
                    <!--begin::Title-->
                    <h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">
                        {{__('trans.contacts')}}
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
                        <li class="breadcrumb-item text-muted">{{__('trans.contacts')}}</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                {{--                @can('create-organization')--}}
                <div class="d-flex align-items-center gap-2 gap-lg-3">
                    <a href="{{route('getCreateContacts')}}"
                       class="btn btn-flex btn-primary h-40px fs-7 fw-bold">
                        {{__('trans.create')}}
                    </a>
                    <a href="{{route('createContactsBulk')}}"
                       class="btn btn-flex btn-primary h-40px fs-7 fw-bold">
                        {{__('trans.create_bulk')}}
                    </a>
                </div>
                {{--                @endcan--}}
            </div>
            <!--end::Toolbar wrapper-->
        </div>
        <!--end::Toolbar container-->
    </div>
    <!--end::Toolbar-->
@endsection
@section('styles')
@endsection

@section('content')

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container container-fluid">

            <div class="row">
                <div class="col-12 mb-2">
                    <form action="">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">{{__('trans.name')}}</label>
                                <div class="input-group">
                                    <div class="position-relative">
                                        <i class="ki-outline ki-magnifier search-icon fs-2 text-gray-500 position-absolute top-50 translate-middle-y ms-5"></i>
                                        <input type="text"
                                               class="search-input form-control form-control border h-lg-45px ps-13  min-w-250px"
                                               name="search_name" value="{{request()->get('search_name')}}"
                                               placeholder="{{__('trans.search_name')}}"/>
                                    </div>
                                    <div class="input-group-text p-0 border-0">
                                        <select name="search_name_operator" class="form-select border-0">
                                            <option value="">{{__('trans.any_like')}}</option>
                                            <option @if(request()->get('search_name_operator') == "start_like") selected @endif value="start_like">{{__('trans.start_like')}}</option>
                                            <option @if(request()->get('search_name_operator') == "end_like") selected @endif value="end_like">{{__('trans.end_like')}}</option>
                                            <option @if(request()->get('search_name_operator') == "exact") selected @endif value="exact">{{__('trans.exact')}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">{{__('trans.phone')}}</label>
                                <div class="input-group">
                                    <div class="position-relative">
                                        <i class="ki-outline ki-magnifier search-icon fs-2 text-gray-500 position-absolute top-50 translate-middle-y ms-5"></i>
                                        <input type="text"
                                               class="search-input form-control form-control border h-lg-45px ps-13  min-w-250px"
                                               name="search_phone" value="{{request()->get('search_phone')}}"
                                               placeholder="{{__('trans.search_phone')}}"/>
                                    </div>
                                    <div class="input-group-text p-0 border-0">
                                        <select name="search_phone_operator" class="form-select border-0">
                                            <option value="">{{__('trans.any_like')}}</option>
                                            <option @if(request()->get('search_phone_operator') == "start_like") selected @endif value="start_like">{{__('trans.start_like')}}</option>
                                            <option @if(request()->get('search_phone_operator') == "end_like") selected @endif value="end_like">{{__('trans.end_like')}}</option>
                                            <option @if(request()->get('search_phone_operator') == "exact") selected @endif value="exact">{{__('trans.exact')}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="country_slug" class="form-label">{{__('trans.country_slug')}}</label>
                                <select id="country_slug" class="form-select" name="country_slug">
                                    <option value="">{{__('trans.choose')}}</option>
                                    @foreach(getStaticData('country_slug') ?? [] as $country)
                                        <option @if(request()->get('country_slug') == $country['name']) selected
                                                @endif value="{{$country['name']}}">{{$country['title'] ?? ''}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 text-center mb-2">
                                <button class="btn btn-warning">{{__('trans.filter')}}</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-12">
                    <div class="card">
                        <table class="datatables-basic table table-bordered table-striped" id="table">
                            <thead>
                            <tr>
                                <th width="10"></th>
                                <th>{{__('trans.name')}}</th>
                                <th>{{__('trans.phone')}}</th>
                                <th>{{__('trans.country_slug')}}</th>
                                <th width="50">{{__('trans.operation')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($contacts ?? [] as $k=>$contact)
                                <tr id="row_{{$contact->id}}">
                                    <td>{{$contact->id}}</td>
                                    <td class="text-start">{{$contact->name}}</td>
                                    <td dir="ltr" class="text-start">{{$contact->phone}}</td>
                                    <td class="text-start">
                                        <img class="img-thumbnail"
                                             src="{{asset('assets/media/flags/'.getStaticData('country_slug',$contact->country_slug)[0]['image'] ?? '')}}"
                                             width="30px">
                                        {{getStaticData('country_slug',$contact->country_slug)[0]['title'] ?? ''}}
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{route('getEditContacts',['id'=>$contact->id])}}"
                                               class="btn btn-sm btn-flex btn-outline btn-color-gray-700 btn-active-color-primary bg-body h-40px fs-7 fw-bold">
                                                <i class="ki-outline ki-notepad-edit fs-4"></i>
                                            </a>
                                            <button data-toggle="tooltip" data-placement="top"
                                                    title="{{__('trans.delete')}}"
                                                    onclick="deleteRow('{{$contact->id}}')"
                                                    class="btn btn-sm btn-danger">
                                                <i class="ki-outline ki-trash fs-4"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="text-center">
                            @if(!count($contacts ?? []))
                                <img src="{{asset('assets/media/no-data.png')}}" alt="">
                                <h4>{{__('trans.no_data')}}</h4>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    {{-- Page js files --}}
    <script>


        function deleteRow(id) {
            Swal.fire({
                title: '{{__('trans.warning')}}',
                text: "{{__('trans.are_you_sure')}}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '{{__('trans.yes')}}',
                cancelButtonText: '{{__('trans.no')}}',
                customClass: {
                    confirmButton: 'btn btn-primary',
                    cancelButton: 'btn btn-outline-danger ml-1'
                },
                showLoaderOnConfirm: true,
                buttonsStyling: false,
                preConfirm: (login) => {
                    return $.ajax({
                        url: '{{route('deleteContact')}}',
                        method: 'post',
                        data: {
                            id: id,
                            _token: '{{csrf_token()}}'
                        },
                        success: function (response) {
                            if (response.status) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '{{__('trans.success')}}',
                                    text: '{{__('trans.success_msg')}}',
                                    customClass: {
                                        confirmButton: 'btn btn-success'
                                    }
                                });
                                $('#row_' + id).remove();
                                return
                            }
                            Swal.hideLoading();
                            Swal.showValidationMessage(
                                `{{__('trans.error')}} : ${response.data.validation_errors.error_id[0]}`
                            )
                        },
                        error: function (error) {
                            Swal.hideLoading();
                            Swal.showValidationMessage(
                                `{{__('trans.error_msg')}}`
                            )
                        }
                    })
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then(function (result) {
                if (result.value) {
                }
            });
        }
    </script>
@endsection
