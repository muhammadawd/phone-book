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
<body id="kt_app_body" data-kt-app-header-fixed="true" data-kt-app-header-fixed-mobile="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" data-kt-app-aside-enabled="true" data-kt-app-aside-fixed="true" data-kt-app-aside-push-toolbar="true" data-kt-app-aside-push-footer="true" class="app-default">
<div class="flex grow">
    <div class="wrapper flex grow flex-col">
        <main class="grow content pt-5" id="content" role="content">
            @yield('content')
        </main>
    </div>
</div>
@include('commonmodule::includes.themeJs')
@yield('scripts')
</body>
</html>
