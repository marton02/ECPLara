<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="shortcut icon" href="{{ Storage::url($favicon) }}" type="image/x-icon">

    <!-- ========== All CSS files linkup ========= -->
    <link rel="stylesheet" href="{{ asset('css/lineicons.css') }}"/>

    <!--Cookie-->
    <!-- <script src="https://cdn.websitepolicies.io/lib/cookieconsent/1.0.3/cookieconsent.min.js"></script>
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
                    "href": "https://easycoverpro.com/files/Cookie_hun.pdf",
                    "message": "A weboldal sütiket (cookie) használ a jobb felhasználói élmény érdekében.",
                    "link": "Bővebben",
                    "button": "Rendben!",
                }
            })
        });
    </script> -->
    <script id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-cbid="7f0258e1-7f3c-4638-b15f-bdb7927f6265" data-blockingmode="auto" type="text/javascript"></script>
    
    @vite('resources/sass/app.scss')
</head>
<body id="publicSite" data-bs-spy="scroll" data-bs-target="#navbar" data-bs-root-margin="0px 0px 0%" data-bs-smooth-scroll="true">
    @include('layouts.public.nav')

    <div class="container-fluid px-0" id="content">
        <div class="hero" style="background-image: url(@yield('heroImage'));">
            <div class="hero-text">
                @yield('heroText')
            </div>
        </div>
        <div class="container">
            @yield('content')
        </div>
    </div>

    @include('layouts.public.footer')


<!-- ========= All Javascript files linkup ======== -->
@vite('resources/js/app.js')
<script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
