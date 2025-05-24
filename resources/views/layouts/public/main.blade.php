<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <link rel="shortcut icon" href="{{ Storage::url($favicon) }}" type="image/x-icon">

    <!-- ========== All CSS files linkup ========= -->
    <link rel="stylesheet" href="{{ asset('css/lineicons.css') }}"/>

    <!--Cookie-->
    <script src="https://cdn.websitepolicies.io/lib/cookieconsent/1.0.3/cookieconsent.min.js"></script>
    <script>
        window.addEventListener("load", function() {
            window.wpcc.init({
                "corners": "normal",
                "colors": {
                    "popup": {
                        "background": "#f6f6f6",
                        "text": "#000000",
                        "border": "#555555",
                    },
                    "button": {
                        "background": "#555555",
                        "text": "#ffffff",
                    }
                },
                "position": "bottom",
                "content": {
                    "href": "{{ $cookie }}",
                    "message": "{{ __('common.cookie_alert') }}",
                    "link": "{{ __('common.cookie_more') }}",
                    "button": "{{ __('common.cookie_okay') }}",
                }
            })
        });
    </script>
   {{--  <script id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-cbid="7f0258e1-7f3c-4638-b15f-bdb7927f6265" data-blockingmode="auto" type="text/javascript"></script>
    <script id="CookieDeclaration" src="https://consent.cookiebot.com/7f0258e1-7f3c-4638-b15f-bdb7927f6265/cd.js" type="text/javascript" async></script> --}}


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.21.2/dist/sweetalert2.all.min.js" integrity="sha256-2cF8LEvY4Y6qbBpy0hsBqgplu9hdPTfMw9in7pBNdww=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.21.2/dist/sweetalert2.min.css" integrity="sha256-H1Ft2A7EmjxJgn+YpiRX+B1/pixqC12iBTjvJEDlA3Y=" crossorigin="anonymous">

    <!-- Laravel Notify -->
    <!-- @notifyCss -->

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script async src="https://www.google.com/recaptcha/api.js"></script>
    @vite('resources/sass/app.scss')
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body id="publicSite" >
    @include('layouts.public.nav')

    <div class="container-fluid px-0" id="content">
        <div class="hero" style="background-image: url(@yield('heroImage'));">
            <div class="hero-text">
                @yield('heroText')
            </div>
        </div>
        <div class="container-fluid px-0">
            @yield('content')
        </div>
    </div>

    @include('layouts.public.footer')


<!-- ========= All Javascript files linkup ======== -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@vite('resources/js/public.js')
@yield("scripts")

@if (!empty($googleAnalytics))
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $googleAnalytics }}"></script>
    <script> window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', '{{ $googleAnalytics }}'); </script>
@endif



    <!-- Laravel Notify -->
   <!--  @include('notify::components.notify')
    @notifyJs -->

@foreach ($alerts as $alert)
<script>
    Swal.fire({
        title: '{!! $alert->title !!}',
        html: '{!! $alert->content !!}',
        confirmButtonText:'{{ __("Tovább az oldalra") }}',
        confirmButtonColor: "var(--bs-gray)",
        background: "{{ $alert->background != null ? ' center url(' . Storage::url($alert->background) . ')' : '#fff' }}",
    })
</script>
@endforeach

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: '{{ __("Sikeres művelet!") }}',
        text: '{{ session('success') }}',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: '{{ __("Hiba történt!") }}',
        text: '{{ session('error') }}',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
</script>
@endif

</body>
</html>
