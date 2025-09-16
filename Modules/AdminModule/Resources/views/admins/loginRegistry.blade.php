@extends("commonmodule::layouts.master")

@section('title', __('trans.show_login_registry'))

@section('breadcrumb')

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
                        {{__('trans.show_login_registry')}}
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
                        <li class="breadcrumb-item text-muted">{{__('trans.show_login_registry')}}</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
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

    <!-- account setting page -->
    <section id="page-account-settings">
        <div class="row justify-content-center">
            <!-- right content section -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>{{__('trans.login_time')}}</th>
                                <th>{{__('trans.login_ip')}}</th>
                                <th>{{__('trans.device')}}</th>
                                <th>{{__('trans.logout_time')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($admin->authentications ?? [] as $authentication)
                                <tr>
                                    <td>{{$authentication->id}}</td>
                                    <td>{{$authentication->login_at}}</td>
                                    <td>{{$authentication->ip_address}}</td>
                                    <td>
                                                    <span class="font-weight-bolder" data-bs-toggle="tooltip" data-bs-placement="top"
                                                          data-bs-original-title="{{$authentication->user_agent}}">
                                                        {{__('trans.type')}} {{__('trans.device')}}
                                                    </span>
                                    </td>
                                    <td>{{$authentication->logout_at}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--/ right content section -->
        </div>
    </section>
    <!-- / account setting page -->
@endsection
