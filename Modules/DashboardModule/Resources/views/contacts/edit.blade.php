@extends("commonmodule::layouts.master")

@section('title', __('trans.edit_contact'))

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
                        'route'=>['handleEditContact',$item->id],
                        'id'=>'form',
                    ])}}
                    <div class="card border-0 shadow-none">
                        <div class="card-header text-center">
                            <div class="card-title text-start">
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
                                        <li class="breadcrumb-item text-muted">{{__('trans.contacts')}}</li>
                                        <!--end::Item-->
                                    </ul>
                                    <!--end::Breadcrumb-->
                                </div>
                                <!--end::Page title-->
                            </div>
                            <div class="float-right d-flex align-items-center">
                                <button type="submit"
                                        class="btn btn-primary mr-1 waves-effect waves-float waves-light">
                                    {{__('trans.update')}}
                                </button>
                                <a href="{{route('indexContacts')}}" class="btn btn-outline-secondary waves-effect">
                                    {{__('trans.reset')}}
                                </a>
                            </div>
                        </div>
                        <div class="card-body pt-5">
                            <div class="row justify-content-centers">

                                <div class="col-md-4 mb-2">
                                    <label for="name"
                                           class="form-label required">{{__('trans.name')}}</label>
                                    <input type="text" id="name" class="form-control" name="name"
                                           placeholder="{{__('trans.name')}}" value="{{$item->name}}"/>
                                    <span class="text-danger error_span" id="name_error"></span>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="phone"
                                           class="form-label required">{{__('trans.phone')}}</label>
                                    <input type="tel" id="phone" class="form-control" name="phone"
                                           placeholder="{{__('trans.phone')}}" value="{{$item->phone}}"/>
                                    <span class="text-danger error_span" id="phone_error"></span>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="country_slug"
                                           class="form-label required">{{__('trans.country_slug')}}</label>
                                    <select id="country_slug" class="form-select" name="country_slug">
                                        <option value="">{{__('trans.choose')}}</option>
                                        @foreach(getStaticData('country_slug') ?? [] as $country)
                                            <option @if($item->country_slug == $country['name']) selected
                                                    @endif value="{{$country['name']}}">{{$country['title'] ?? ''}}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger error_span" id="country_slug_error"></span>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for="address"
                                           class="form-label">{{__('trans.address')}}</label>
                                    <input type="text" id="address" class="form-control" name="address"
                                           placeholder="{{__('trans.address')}}" value="{{$item->address}}"/>
                                    <span class="text-danger error_span" id="address_error"></span>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for="job"
                                           class="form-label">{{__('trans.job')}}</label>
                                    <input type="text" id="job" class="form-control" name="job"
                                           placeholder="{{__('trans.job')}}" value="{{$item->job}}"/>
                                    <span class="text-danger error_span" id="job_error"></span>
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
            // let data = $('#form').serialize();
            let data = new FormData(e.target);
            handleFormRequest(data)
        })

        function handleFormRequest(data) {
            showLoader();
            $('.error_span').text('')
            $.ajax({
                url: '{{route('handleEditContact',['id'=>$item->id])}}',
                method: 'post',
                data: data,
                processData: false,
                contentType: false,
                success: (res) => {
                    hideLoader();
                    if (!res.status) {
                        $.each(res.data.validation_errors, (key, rule) => {
                            key = key.replace(/\./g, '');
                            $(`#${key}_error`).text(rule[0])
                        })
                        return;
                    }
                    show_toast('success')
                    location.href = '{{route('indexContacts')}}'
                }, error: () => {
                }
            })
        }

    </script>
@endsection
