@extends("commonmodule::layouts.master")

@section('title', __('trans.all_admins'))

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
                        {{__('trans.all_admins')}}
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
                        <li class="breadcrumb-item text-muted">{{__('trans.all_admins')}}</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                @can('create-admin')
                    <div class="d-flex align-items-center gap-2 gap-lg-3">
                        <a href="{{route('getCreateAdmin')}}" class="btn btn-flex btn-primary h-40px fs-7 fw-bold">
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
            <div class="card card-grid min-w-full">
                {{--                <div class="card-header flex-wrap gap-2">--}}
                {{--                    <h3 class="card-title font-medium text-sm">--}}

                {{--                        <div class="flex flex-wrap gap-2 lg:gap-5">--}}
                {{--                            <div class="flex">--}}
                {{--                                <form action="">--}}
                {{--                                    <div class="d-flex align-items-center position-relative my-1">--}}
                {{--                                        <i class="ki-outline ki-magnifier fs-3 position-absolute ms-5"></i>--}}
                {{--                                        <input name="query"--}}
                {{--                                               type="text" data-kt-customer-table-filter="search"--}}
                {{--                                               class="form-control form-control-solid w-250px ps-12"--}}
                {{--                                               placeholder="{{__('trans.search')}}"--}}
                {{--                                               value="{{request()->get('query')}}">--}}
                {{--                                    </div>--}}
                {{--                                </form>--}}
                {{--                            </div>--}}
                {{--                        </div>--}}
                {{--                    </h3>--}}
                {{--                </div>--}}
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable">
                            <thead class="text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                            <tr>
                                <th class="text-start">{{ __('trans.name') }}</th>
                                <th class="text-start">{{ __('trans.branches') }}</th>
                                <th class="text-start">{{ __('trans.phone') }}</th>
                                <th class="text-start">{{ __('trans.type') }}</th>
                                <th class="text-start">{{ __('trans.status') }}</th>
                                <th class="text-start">{{ __('trans.role') }}</th>
                                <th class="text-end">{{ __('trans.operation') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($admins as $k => $admin)
                                <tr id="row_{{ $admin->id }}">
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img
                                                    src="{{ $admin->image_path ?? asset('assets/media/avatars/blank.png') }}"
                                                    alt="" class="rounded-circle" style="width:46px;height:46px;">
                                            <div>
                                                <a href="{{route('getLoggerData',['admin_id'=>$admin->id])}}"
                                                   class="fw-semibold text-dark text-decoration-none d-block">
                                                    <b>{{ $admin->name }}</b>
                                                </a>
                                                <a href="{{route('getLoggerData',['admin_id'=>$admin->id])}}"
                                                   class="small  text-decoration-none" dir="ltr">
                                                    {{'@'. $admin->username }}
                                                </a>
                                                <div>
                                                    <span>{{$admin->email  ?? ''}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>

                                        <div>
                                            <b>{{$admin->organization->name ?? ''}}</b>
                                        </div>
                                        <ul>
                                            @foreach($admin->branches ?? [] as $branch)
                                                <li>{{$branch->title ?? ''}}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="fw-medium">{{ $admin->phone }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            {{getStaticData('admin_type',$admin->type)[0]['title'] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($admin->is_active)
                                            <span class="badge bg-success text-white">
                                                {{ __('trans.active') }}
                                            </span>
                                        @else
                                            <span class="badge bg-danger text-white">
                                                {{ __('trans.inactive') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary text-wrap">
                                            {{ $admin->role->title ?? '' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group" role="group">
                                            @can('show-admin')
                                                <a href="{{ route('showLoginRegistryAdmin',['id'=>\Illuminate\Support\Facades\Crypt::encrypt($admin->id)]) }}"
                                                   class="btn btn-sm btn-flex btn-outline btn-color-gray-700 btn-active-color-primary bg-body h-40px fs-7 fw-bold">
                                                    <i class="ki-outline ki-eye  fs-4"></i>
                                                </a>
                                                <a href="{{ route('getEditAdmin',['id'=>\Illuminate\Support\Facades\Crypt::encrypt($admin->id)]) }}"
                                                   class="btn btn-sm btn-flex btn-outline btn-color-gray-700 btn-active-color-primary bg-body h-40px fs-7 fw-bold">
                                                    <i class="ki-outline ki-notepad-edit fs-4"></i>
                                                </a>
                                            @endcan
                                            @can('delete-admin')
                                                <button onclick="deleteRow('{{ $admin->id }}')"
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
                    </div>
                    <div class="text-center">
                        @if(!count($admins ?? []))
                            <img src="{{asset('assets/media/no-data.png')}}" alt="">
                            <h4>{{__('trans.no_data')}}</h4>
                        @endif
                        {{$admins->appends(request()->except(['page','paginated']))}}
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')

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
                        url: '{{route('deleteAdmin')}}',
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
