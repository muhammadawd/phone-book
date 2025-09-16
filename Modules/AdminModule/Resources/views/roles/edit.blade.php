@extends("commonmodule::layouts.master")

@section('title', __('trans.edit_role'))

@section('breadcrumb')
@endsection
@section('styles')
@endsection
@section('content')
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content pt-1 flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container container-fluid">
            <!-- Basic table -->
            <div class="row">
                <div class="col-12">
                    {{Form::open([
                        'method'=>'post',
                        'class'=>'form form-horizontal',
                        'route'=>['handleEditRole',$role->id],
                        'id'=>'form',
                    ])}}
                    <div class="card border-0">
                        <div class="card-header p-0 mb-5 text-center">
                            <div class="card-title text-start">
                                <!--begin::Page title-->
                                <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
                                    <!--begin::Title-->
                                    <h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">
                                        {{__('trans.roles')}}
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
                                        <li class="breadcrumb-item text-muted">{{__('trans.settings')}}</li>
                                        <!--end::Item-->
                                        <!--begin::Item-->
                                        <li class="breadcrumb-item">
                                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                                        </li>
                                        <!--end::Item-->
                                        <!--begin::Item-->
                                        <li class="breadcrumb-item text-muted">{{__('trans.roles')}}</li>
                                        <!--end::Item-->
                                    </ul>
                                    <!--end::Breadcrumb-->
                                </div>
                                <!--end::Page title-->
                            </div>
                            @can('update-role')
                                <div class="float-right">
                                    <button type="submit"
                                            class="btn btn-primary mr-1 waves-effect waves-float waves-light">
                                        {{__('trans.update')}}
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary waves-effect">
                                        {{__('trans.reset')}}
                                    </button>
                                </div>
                            @endcan
                        </div>
                        <div class="card-bodys">
                            <div class="row">
                                @foreach($active_languages as $active_language)
                                    <div class="col-md-5">
                                        <div class="form-group row">
                                            <div class="col-sm-12 font-weight-bolder col-form-label">
                                                <label
                                                    for="{{$active_language->locale}}-title">{{__('trans.name')}}
                                                    ({{$active_language->native  ?? ''}})</label>
                                            </div>
                                            <div class="col-sm-12">
                                                <input type="text"
                                                       id="{{$active_language->locale}}-title"
                                                       class="form-control"
                                                       value="{{$role->translate($active_language->locale)->title ?? null}}"
                                                       name="{{$active_language->locale}}[title]"
                                                       placeholder="{{__('trans.name') .' (' . $active_language->native  ?? ''}})">
                                                <span class="text-danger error_span"
                                                      id="{{$active_language->locale}}title_error"></span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="col-12">
                                    <hr>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                                        @foreach($permissions as $k=>$permission)
                                            <li class="nav-item">
                                                <a class="nav-link d-flex align-items-center @if($loop->first) active @endif"
                                                   id="tab{{$loop->iteration}}-tab"
                                                   data-bs-toggle="tab" href="#tab{{$loop->iteration}}"
                                                   aria-controls="tab{{$loop->iteration}}"
                                                   role="tab"
                                                   aria-selected="true">
                                                            <span class="d-none d-sm-block">
                                                                <i data-feather='unlock'></i>
                                                                {{$k}}
                                                            </span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="tab-content">

                                        @foreach($permissions as $k=>$permission)
                                            <div class="tab-pane fade @if($loop->first) show active @endif"
                                                 id="tab{{$loop->iteration}}"
                                                 aria-labelledby="tab{{$loop->iteration}}-tab"
                                                 role="tabpanel">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-check form-check-custom form-check-solid">
                                                                <input class="form-check-input select_all"
                                                                       type="checkbox"
                                                                       id="select-all-{{$loop->iteration}}"
                                                                       data-action="check"
                                                                       tabindex="{{$loop->iteration}}"
                                                                       data-arr="{{$permission->pluck('id')}}"/>
                                                                <label class="form-check-label ms-3"
                                                                       for="select-all-{{$loop->iteration}}">
                                                                    {{__('trans.select_all')}}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                    </div>
                                                    @foreach($permission as $pr)
                                                        <div class="col-md-2 mb-5">
                                                            <div class="form-check form-check-custom form-check-solid">
                                                                <input class="form-check-input" name="permission_ids[]"
                                                                       type="checkbox" value="{{$pr->id}}"
                                                                       id="customSwitch{{$pr->id}}"
                                                                       @if(in_array($pr->id,$role_permission)) checked @endif />
                                                                <label class="form-check-label ms-3"
                                                                       for="customSwitch{{$pr->id}}">
                                                                    {{$pr->title}}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{Form::close()}}
                </div>
            </div>
            <!--/ Basic table -->
        </div>
    </div>
@endsection
@section('scripts')
    {{-- Page js files --}}
    <script>

        $('#form').submit((e) => {
            e.preventDefault();
            let data = $('#form').serialize();
            handleFormRequest(data)
        })

        function handleFormRequest(data) {
            $('.error_span').text('')
            $.ajax({
                url: '{{route('handleEditRole',['id'=>$role->id])}}',
                method: 'post',
                data: data,
                success: (res) => {
                    if (!res.status) {
                        $.each(res.data.validation_errors, (key, rule) => {
                            key = key.replace(/\./g, '');
                            $(`#${key}_error`).text(rule[0])
                        })
                        return
                    }
                    show_toast('success')
                    location.href = '{{route('getAllRoles')}}'
                }, error: () => {
                }
            })
        }

        $(document).on("click", ".select_all", function () {
            let arr = $(this).data('arr');
            let action = $(this).is(':checked');
            if (action) {
                $.each(arr, (k, v) => {
                    $(`#customSwitch${v}`).attr('checked', true)
                })
                $(this).attr('data-action', "uncheck")
            } else {
                $.each(arr, (k, v) => {
                    $(`#customSwitch${v}`).attr('checked', false)
                })
                $(this).attr('data-action', "check")
            }
        });
    </script>
@endsection
