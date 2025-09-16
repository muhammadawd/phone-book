@extends("commonmodule::layouts.master")

@section('title', __('trans.all_branches'))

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
                        {{__('trans.branches')}}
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
                        <li class="breadcrumb-item text-muted">{{__('trans.branches')}}</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                @can('create-branch')
                    <div class="d-flex align-items-center gap-2 gap-lg-3">
                        <a href="{{route('getCreateBranch')}}" class="btn btn-flex btn-primary h-40px fs-7 fw-bold">
                            {{__('trans.create')}}
                        </a>
                    </div>
                @endcan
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
                <div class="col-12">
                    <div class="card">
                        <table class="datatables-basic table table-bordered table-striped" id="table">
                            <thead>
                            <tr>
                                <th width="100">{{__('trans.id')}}</th>
                                {{--                                <th>{{__('trans.type')}}</th>--}}
                                <th>{{__('trans.name')}}</th>
                                <th>{{__('trans.phone')}}</th>
                                <th>{{__('trans.address')}}</th>
                                <th width="50">{{__('trans.operation')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($branches ?? [] as $k=>$branch)
                                <tr id="row_{{$branch->id}}">
                                    <td>{{$branch->id}}</td>
                                    <td>
                                        <b>{{$branch->title}}</b>
                                        <div>{{$branch->organization->name ?? '-'}}</div>
                                    </td>
                                    <td dir="ltr" class="text-start">{{$branch->phone}}</td>
                                    <td>{{$branch->address}}</td>
                                    <td>
                                        <div class="btn-group">
                                            @can('update-branch')
                                                <a href="{{route('getEditBranch',['id'=>\Illuminate\Support\Facades\Crypt::encrypt($branch->id)])}}"
                                                   data-toggle="tooltip" data-placement="top"
                                                   title="{{__('trans.edit')}}"
                                                   class="btn btn-sm btn-flex btn-outline btn-color-gray-700 btn-active-color-primary bg-body h-40px fs-7 fw-bold">
                                                    <i class="ki-outline ki-notepad-edit fs-4"></i>
                                                </a>
                                            @endcan
                                            @can('delete-branch')
                                                <button data-toggle="tooltip" data-placement="top"
                                                        title="{{__('trans.delete')}}"
                                                        onclick="deleteRow('{{$branch->id}}')"
                                                        class="btn btn-sm btn-danger">
                                                    <i class="ki-outline ki-trash fs-4"></i>
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="text-center">
                            @if(!count($branches ?? []))
                                <img src="{{asset('assets/media/no-data.png')}}" alt="">
                                <h4>{{__('trans.no_data')}}</h4>
                            @endif
                            {{$branches->appends(request()->except(['page','paginated']))}}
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
                        url: '{{route('deleteBranch')}}',
                        method: 'post',
                        data: {
                            ids: [id],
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
