@if(session()->has('info'))
    <script>
        setTimeout(function () {
            toastr['info'](
                '{{session()->get('info')}}',
                '{{__('trans._info')}}',
                {
                    closeButton: true,
                    tapToDismiss: false,
                    rtl: {{app()->getLocale() == "ar" ? "true":"false"}}
                }
            );
        }, 1000);
    </script>
@endif

@if(session()->has('success'))
    <script>
        setTimeout(function () {
            toastr['success'](
                '{{session()->get('success')}} 👋',
                '{{__('trans.success')}}',
                {
                    closeButton: true,
                    tapToDismiss: false,
                    rtl: {{app()->getLocale() == "ar" ? "true":"false"}}
                }
            );
        }, 1000);
    </script>
@endif

@if(session()->has('error'))
    <script>
        setTimeout(function () {
            toastr['error'](
                '{{session()->get('error')}}',
                '{{__('trans.error')}}',
                {
                    closeButton: true,
                    tapToDismiss: false,
                    rtl: {{app()->getLocale() == "ar" ? "true":"false"}}
                }
            );
        }, 1000);
    </script>
@endif

<script>
    function show_toast(type, msg = null) {
        return;
        let title = '';
        let message = '';
        if (type == "success") {
            title = '{{__('trans.success')}}';
            message = '{{__('trans.success_msg')}}';
        }
        if (type == "info") {
            title = '{{__('trans._info')}}';
            message = '{{__('trans._info_msg')}}';
        }
        if (type == "error") {
            title = '{{__('trans.error')}}';
            message = '{{__('trans.error_msg')}}';
        }
        if (msg) {
            message = msg;
        }
        toastr[type](
            message,
            title,
            {
                positionClass: "toast-bottom-right",
                closeButton: true,
                tapToDismiss: false,
                rtl: {{app()->getLocale() == "ar" ? "true":"false"}}
            }
        );
    }


</script>
