@extends("commonmodule::layouts.master")

@section('title', __('trans.all_notifications'))

@section('vendor-style')
    {{-- vendor css files --}}
    <link rel="stylesheet" type="text/css"
          href="{{asset('public/assets/admin/app-assets/vendors/css/vendors.min.css')}}">
    <link rel="stylesheet" type="text/css"
          href="{{asset('public/assets/admin/app-assets/vendors/css/tables/datatable/dataTables.bootstrap4.min.css')}}">
    <link rel="stylesheet" type="text/css"
          href="{{asset('public/assets/admin/app-assets/vendors/css/tables/datatable/responsive.bootstrap4.min.css')}}">
    <link rel="stylesheet" type="text/css"
          href="{{asset('public/assets/admin/app-assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css')}}">
    <link rel="stylesheet" type="text/css"
          href="{{asset('public/assets/admin/app-assets/vendors/css/tables/datatable/rowGroup.bootstrap4.min.css')}}">
    <link rel="stylesheet" type="text/css"
          href="{{asset('public/assets/admin/app-assets/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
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
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-left mb-0">{{__('trans.system')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a
                                                href="{{route('getDashboardHome')}}">{{__('trans.home')}}</a>
                                    </li>
                                    <li class="breadcrumb-item active"> {{__('trans.all_notifications')}}
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">

                <!-- Basic table -->
                <section id="basic-datatable">
                    <div class="row">
                        @if(count($notifications  ?? []) == 0)
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <img
                                                src="{{asset('public/assets/admin/app-assets/images/gifs/happy_envelope.gif')}}"
                                                class="w-25" alt="">
                                        <h1 class="text-primary font-weight-bolder m-0">{{__('trans.no_data')}}</h1>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @foreach($notifications  ?? [] as $k=>$notification)
                            <div class="col-12 wow bounceInDown" data-wow-dalay="2s" data-wow-duration="1.{{$k}}s">
                                <div class="card mb-1" @if($notification->admins_count == "0") style="background:#f9f9f9" @endif>
                                    <div class="p-1">
                                        <div class="d-flex">
                                            <div class="media w-100 d-flex align-items-start">
                                                <div class="media-left">
                                                    @if(($notification->type ?? null) == 'new_sale')
                                                        <div class="avatar bg-light-info">
                                                            <div class="avatar-content">
                                                                <i class="avatar-icon font-medium-3"
                                                                   data-feather="shopping-bag"></i>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="media-body pr-1 pl-1">
                                                    <div
                                                            class="float-right">{{$notification->created_at->diffForHumans()?? ''}}</div>
                                                    <span class="media-heading p-0 mb-0">
                                                        <span class="font-weight-bolder font-medium-3">{{$notification->title}}</span>&nbsp;
                                                    </span>
                                                    <p class="mb-0 p-0">{{$notification->description}}</p>&nbsp;
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
                <!--/ Basic table -->
            </div>
        </div>
    </div>
@endsection
@section('vendor-script')
    {{-- vendor files --}}

    <script src="{{asset('public/assets/admin/app-assets/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{asset('public/assets/admin/app-assets/vendors/js/moment.js')}}"></script>
@endsection

@section('page-script')
    {{-- Page js files --}}
    <script>

        $('.date_range').flatpickr({
            mode: 'range',
            defaultDate: ['{{request()->get('start_date') ?? "today"}}', '{{request()->get('end_date') ?? "today"}}'],
            onChange: function (selectedDates, dateStr, instance) {
                if (selectedDates[0]) {
                    let start_date = (moment(selectedDates[0]).format('Y-MM-DD'))
                    $('input[name="start_date"]').val(start_date)
                }
                if (selectedDates[1]) {
                    let end_date = (moment(selectedDates[1]).format('Y-MM-DD'))
                    $('input[name="end_date"]').val(end_date)
                }
            },
        });
    </script>

@endsection
