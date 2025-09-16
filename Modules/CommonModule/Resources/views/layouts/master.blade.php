<!DOCTYPE html>
<html lang="{{app()->getLocale()}}" dir="{{app()->getLocale() == 'ar' ? 'rtl' : 'ltr'}}"
      direction="{{app()->getLocale() == 'ar' ? 'rtl' : 'ltr'}}"
      style="direction:{{app()->getLocale() == 'ar' ? 'rtl' : 'ltr'}};">
<head>
    <title>@yield('title')</title>
    @include('commonmodule::includes.meta')
    @include('commonmodule::includes.themeCss')
    @yield('styles')
</head>
<body id="kt_app_body" data-kt-app-page-loading-enabled="true" data-kt-app-page-loading="on"
      data-kt-app-header-fixed="true" data-kt-app-header-fixed-mobile="true"
      data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
      data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true"
      data-kt-app-aside-enabled="true" data-kt-app-aside-fixed="true" data-kt-app-aside-push-toolbar="true"
      data-kt-app-aside-push-footer="true" class="app-default">
@include('commonmodule::includes.loader')

<!--begin::App-->
<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
    <!--begin::Page-->
    <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
        <!--begin::Header-->
        @include('commonmodule::includes.header')
        <!--end::Header-->
        <!--begin::Wrapper-->
        <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
            <!--begin::Sidebar-->
            @include('commonmodule::includes.menu')
            <!--end::Sidebar-->
            <!--begin::Main-->
            <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                @include('commonmodule::includes.alerts')
                <!--begin::Content wrapper-->
                <div class="d-flex flex-column flex-column-fluid">
                    @yield('breadcrumb')
                    @yield('content')
                </div>
                @include('commonmodule::includes.footer')
            </div>
            <!--end::Content wrapper-->
        </div>
        <!--end::Wrapper-->
    </div>
    <!--begin::aside-->
    @include('commonmodule::includes.side')
    <!--end::aside-->
</div>


@include('commonmodule::includes.themeJs')
@include('commonmodule::includes.toaster')
@yield('scripts')
</body>
</html>
