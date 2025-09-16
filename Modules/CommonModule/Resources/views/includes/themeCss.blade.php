<link
    href="https://fonts.googleapis.com/css2?family=Alexandria:wght@100..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
    rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.15.10/sweetalert2.css" rel="stylesheet"/>
<link href="{{asset('assets/plugins/custom/datatables/datatables.bundle.css')}}" rel="stylesheet"/>
@if(app()->getLocale() == 'ar')
    <link href="{{asset('assets/plugins/global/plugins.bundle.rtl.css')}}" rel="stylesheet"/>
    <link href="{{asset('assets/css/style.bundle.rtl.css')}}" rel="stylesheet"/>
@else
    <link href="{{asset('assets/plugins/global/plugins.bundle.css')}}" rel="stylesheet"/>
    <link href="{{asset('assets/css/style.bundle.css')}}" rel="stylesheet"/>
@endif
<script>
    const defaultThemeMode = 'light'; // light|dark|system
    let themeMode;

    if (document.documentElement) {
        if (localStorage.getItem('theme')) {
            themeMode = localStorage.getItem('theme');
        } else if (document.documentElement.hasAttribute('data-theme-mode')) {
            themeMode = document.documentElement.getAttribute('data-theme-mode');
        } else {
            themeMode = defaultThemeMode;
        }

        if (themeMode === 'system') {
            themeMode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }

        document.documentElement.classList.add(themeMode);
    }
</script>
<link href="{{asset('assets/css/custom.css')}}" rel="stylesheet"/>
@if(app()->getLocale() == "ar")
    <link href="{{asset('assets/css/custom_ar.css')}}" rel="stylesheet"/>
@else
    <link href="{{asset('assets/css/custom_en.css')}}" rel="stylesheet"/>
@endif
