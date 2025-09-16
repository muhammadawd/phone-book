<div id="kt_app_aside" class="app-aside flex-column" data-kt-drawer="true" data-kt-drawer-name="app-aside"
     data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="auto"
     data-kt-drawer-direction="end" data-kt-drawer-toggle="#kt_app_aside_mobile_toggle">
    <!--begin::Wrapper-->
    <div id="kt_app_aside_wrapper"
         class="d-flex flex-column align-items-center hover-scroll-y mt-lg-n3 py-5 py-lg-0 gap-4" data-kt-scroll="true"
         data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto"
         data-kt-scroll-dependencies="#kt_app_header" data-kt-scroll-wrappers="#kt_app_aside_wrapper"
         data-kt-scroll-offset="5px">
        <br>
{{--        <a href="{{route('setBranch',['branch_id'=>null])}}"--}}
{{--           class="btn btn-icon @if(null == (getCurrentBranch()['id'] ?? null)) btn-color-primary @else btn-color-dark @endif bg-hover-body h-45px w-45px flex-shrink-0"--}}
{{--           data-bs-toggle="tooltip" title="{{__('trans.all')}}" data-bs-custom-class="tooltip-inverse">--}}
{{--            <div class="d-flex flex-column">--}}
{{--                <i class="ki-outline ki-geolocation fs-2x"></i>--}}
{{--                <small style="font-size: 10px">--}}
{{--                    {{__('trans.all')}}--}}
{{--                </small>--}}
{{--            </div>--}}
{{--        </a>--}}
{{--        @foreach(auth('admin')->user()->branches ?? [] as $i => $branch)--}}
{{--            <a href="{{route('setBranch',['branch_id'=>$branch->id])}}"--}}
{{--               class="btn btn-icon @if($branch->id == (getCurrentBranch()['id'] ?? null)) btn-color-primary @else btn-color-dark @endif bg-hover-body h-45px w-45px flex-shrink-0"--}}
{{--               data-bs-toggle="tooltip" title="{{$branch->title}}" data-bs-custom-class="tooltip-inverse">--}}
{{--                <div class="d-flex flex-column">--}}
{{--                    <i class="ki-outline ki-geolocation fs-2x"></i>--}}
{{--                    <small style="font-size: 10px">--}}
{{--                        {{__('trans.branch')}} {{$i+1}}--}}
{{--                    </small>--}}
{{--                </div>--}}
{{--            </a>--}}
{{--        @endforeach--}}
    </div>
    <!--end::Wrapper-->
</div>
