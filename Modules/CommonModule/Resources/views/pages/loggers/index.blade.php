@extends("commonmodule::layouts.master")

@section('title', __('trans.all_loggers'))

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
                        {{__('trans.all_loggers')}}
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
                        <li class="breadcrumb-item text-muted">{{__('trans.all_loggers')}}</li>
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

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-containers container-fluids">
            <div class="p-5">
                <form action="">
                    <div class="d-flex justify-content-between align-items-center mx-50 row pt-0">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="font-weight-bolder">{{__('trans.date')}}</label>
                                    <br>
                                    <input type="date" class="form-control text-center date_range" dir="ltr">
                                    <input type="hidden" name="start_date" value="{{request()->get('start_date')}}">
                                    <input type="hidden" name="end_date" value="{{request()->get('end_date')}}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-md-12 text-center pb-2">
                            <button class="btn btn-primary m-auto" type="submit">
                                <i data-feather="search"></i>
                                {{__('trans.filter')}}</button>
                        </div>
                    </div>
                </form>
            </div>

            <section id="basic-datatable">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div id="kt_activity_today" class="card-body p-2 tab-pane fade show active" role="tabpanel"
                                 aria-labelledby="kt_activity_today_tab">
                                @foreach ($_loggers as $k => $loggers_collection)
                                    <!--begin::Timeline-->
                                    <div class="timeline timeline-border-dashed">
                                        @forelse ($loggers_collection as $logger)
                                            <!--begin::Timeline item-->
                                            <div class="timeline-item">
                                                <!--begin::Timeline line-->
                                                <div class="timeline-line"></div>
                                                <!--end::Timeline line-->

                                                <!--begin::Timeline icon-->
                                                <div class="timeline-icon">
                                                    <i class="ki-outline ki-calendar fs-2 text-gray-500"></i>
                                                </div>
                                                <!--end::Timeline icon-->

                                                <!--begin::Timeline content-->
                                                <div class="timeline-content mt-n1">
                                                    <!--begin::Timeline heading-->
                                                    <div class="overflow-auto pe-3">
                                                        <div class="pe-3 mb-5">
                                                            <!--begin::Title-->
                                                            <div class="fs-5 fw-semibold mb-2">
                                                                &nbsp;&nbsp;

                                                                @switch($logger->description)
                                                                    @case('created')
                                                                        <span
                                                                            class="badge badge-circle badge-primary w-10px h-10px ms-n4 mt-3"></span>
                                                                        @break
                                                                    @case('updated')
                                                                        <span
                                                                            class="badge badge-circle badge-warning w-10px h-10px ms-n4 mt-3"></span>
                                                                        @break
                                                                    @case('deleted')
                                                                        <span
                                                                            class="badge badge-circle badge-danger w-10px h-10px ms-n4 mt-3"></span>
                                                                        @break
                                                                @endswitch

                                                                @if (\Carbon\Carbon::parse($k)->diffInDays() === 0)
                                                                    {{ __('trans.today') }}
                                                                @else
                                                                    {{ \Carbon\Carbon::parse($k)->diffForHumans() }}
                                                                @endif
                                                                |
                                                                {{__('trans.'.$logger->description)}}
                                                                {{$logger->log_name}}
                                                            </div>
                                                            <!--end::Title-->

                                                            <!--begin::Description-->
                                                            <div class="d-flex align-items-center mt-1 fs-6">
                                                                <!--begin::Info-->
                                                                <div class="text-muted me-2 fs-7">
                                                                    {{ __('trans.placed_at') }} {{ $logger->created_at->format('h:i A') }} {{ __('trans.by') }}
                                                                </div>
                                                                <!--end::Info-->
                                                                <div class="symbol symbol-circle symbol-30px"
                                                                     data-bs-toggle="tooltip"
                                                                     data-bs-custom-class="tooltip-inverse"
                                                                     aria-label="{{'@'. ($logger->causer->username ?? __('trans.unknown_user')) }}"
                                                                     title="{{'@'. ($logger->causer->username ?? __('trans.unknown_user')) }}"
                                                                     data-bs-original-title="{{'@'. ($logger->causer->username ?? __('trans.unknown_user')) }}"
                                                                     data-kt-initialized="1">
                                                                    <img
                                                                        src="{{$logger->causer->image_path ?? asset('assets/media/avatars/blank.png')}}"
                                                                        alt="img">
                                                                </div>
                                                                &nbsp;
                                                            </div>
                                                            <!--end::Description-->
                                                        </div>
                                                    </div>
                                                    <!--end::Timeline heading-->


                                                    @php
                                                        $properties = json_decode($logger->properties, true);
                                                    @endphp
                                                    @if(in_array($logger->description,['created','updated']))
                                                        <div class="row">
                                                            @if(!empty($properties['attributes']))
                                                                <div class="col-md-6">
                                                                    <div
                                                                        class="mt-2 p-2 text-muted fs-7 border border-dashed border-2">
                                                                        <strong
                                                                            class="text-dark">{{__('trans.changes')}}
                                                                            :</strong>
                                                                        <br>
                                                                        <br>
                                                                        <ul class="mb-0">
                                                                            @foreach($properties['attributes'] as $key => $value)
                                                                                <li>{{ __('trans.'.$key) }}
                                                                                    : {{ $value ?? '-' }}</li>
                                                                            @endforeach
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if(!empty($properties['old']))
                                                                <div class="col-md-6">
                                                                    <div
                                                                        class="mt-2 p-2 text-muted fs-7 border border-dashed border-2">
                                                                        <strong
                                                                            class="text-dark">{{__('trans.original')}}
                                                                            :</strong>
                                                                        <br>
                                                                        <br>
                                                                        <ul class="mb-0">
                                                                            @foreach($properties['old'] as $key => $value)
                                                                                <li>{{ __('trans.'.$key) }}
                                                                                    : {{ $value ?? '-' }}</li>
                                                                            @endforeach
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                                <!--end::Timeline content-->
                                            </div>
                                            <!--end::Timeline item-->
                                        @empty
                                            <li class="timeline-item">
                                                <div class="card p-2 mb-0 timeline-event">
                                                    <p class="mb-0">{{ __('trans.no_data') }}</p>
                                                </div>
                                            </li>
                                        @endforelse
                                    </div>
                                    <!--end::Timeline-->
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-2">
                        {{$loggers->appends(request()->except(['page','paginated']))}}
                    </div>
                </div>
            </section>

        </div>
    </div>
@endsection

@section('scripts')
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
