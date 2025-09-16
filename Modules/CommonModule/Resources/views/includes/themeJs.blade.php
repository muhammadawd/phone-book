<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.15.10/sweetalert2.min.js"></script>
<script src="{{asset('assets/plugins/global/plugins.bundle.js')}}"></script>
<script src="{{asset('assets/js/scripts.bundle.js')}}"></script>
<script src="{{asset('assets/js/custom/authentication/sign-in/general.js')}}"></script>
<!-- End of Scripts -->
<script>
    function showLoader() {
        $('body').attr('data-kt-app-page-loading', 'on')
    }

    function hideLoader() {
        $('body').attr('data-kt-app-page-loading', 'off')
    }
</script>
