@if ($page->theme == "product")
<nav class="navbar navbar-expand-custom sticky-top bg-light" id="navbar">
    <a class="navbar-brand ms-3 my-0 p-0" href="/">
        <img src="{{ Storage::url($menuLogo) }}" width="75%" alt="">
    </a>
    <div class="logo-text lang lang1"><a class="{{ App::currentLocale()=='hu' ? 'lngCur' : '' }}" href="/hu">HUN</a>/<a class="{{ App::currentLocale()=='en' ? 'lngCur' : '' }}" href="/en">ENG</a></div>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24" ><title>menu</title><path d="M3,6H21V8H3V6M3,11H21V13H3V11M3,16H21V18H3V16Z" /></svg>
    </button>
    <div class="logo-text lang lang2"><a class="{{ App::currentLocale()=='hu' ? 'lngCur' : '' }}" href="/hu">HUN</a>/<a class="{{ App::currentLocale()=='en' ? 'lngCur' : '' }}" href="/en">ENG</a></div>
    <div class="collapse navbar-collapse mx-3" id="navbarNavAltMarkup">
      <div class="navbar-nav nav-pills ms-auto align-items-center flex-wrap">
        <a class="nav-link" href="/">{{__('navigation.home')}}</a>
        <a class="nav-link" href="#{{__('navigation.characteristics_slug')}}">{{__('navigation.characteristics')}}</a>
        <a class="nav-link" href="#{{__('navigation.sizes_and_colours_slug')}}">{{__('navigation.sizes_and_colours')}}</a>
        <a class="nav-link" href="#{{__('navigation.composition_slug')}}">{{__('navigation.composition')}}</a>
        @if (!empty($content->accessories) && count($content->accessories) != 0)
          <a class="nav-link" href="#{{__('navigation.accessories_slug')}}">{{__('navigation.accessories')}}</a>
        @endif
        @if (!empty($content->accessories) && $content->calculator != 0)
          <a class="nav-link" href="#{{__('navigation.calculator_slug')}}">{{__('navigation.calculator')}}</a>
        @endif
        <a class="nav-link" href="#{{__('navigation.webshop_slug')}}">{{__('navigation.webshop')}}</a>
        <a class="nav-link" href="#{{__('navigation.contact_slug')}}">{{__('navigation.contact')}}</a>
      </div>
    </div>
</nav>
@else
<nav class="navbar navbar-expand-custom sticky-top bg-light" id="navbar">
    <a class="navbar-brand ms-3 my-0 p-0" href="/">
        <img src="{{ Storage::url($menuLogo) }}" width="75%" alt="">
    </a>
    <div class="logo-text lang lang1"><a class="{{ App::currentLocale()=='hu' ? 'lngCur' : '' }}" href="/hu">HUN</a>/<a class="{{ App::currentLocale()=='en' ? 'lngCur' : '' }}" href="/en">ENG</a></div>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24" ><title>menu</title><path d="M3,6H21V8H3V6M3,11H21V13H3V11M3,16H21V18H3V16Z" /></svg>
    </button>
    <div class="logo-text lang lang2"><a class="{{ App::currentLocale()=='hu' ? 'lngCur' : '' }}" href="/hu">HUN</a>/<a class="{{ App::currentLocale()=='en' ? 'lngCur' : '' }}" href="/en">ENG</a></div>
    <div class="collapse navbar-collapse mx-3" id="navbarNavAltMarkup">
      <div class="navbar-nav nav-pills ms-auto align-items-center">
        <a class="nav-link" href="#{{__('navigation.wall_coverings_slug')}}">{{__('navigation.wall_coverings')}}</a>
        <a class="nav-link" href="#{{__('navigation.floor_coverings_slug')}}">{{__('navigation.floor_coverings')}}</a>
      </div>
    </div>
</nav>
@endif