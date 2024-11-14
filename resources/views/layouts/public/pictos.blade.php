@switch($picto)
    @case('thick')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/extrathin.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.extra_thin') }}</h4>
            <p>{{ __('pictos.extra_thin_desc') }}</p>
        </div>
        @break

    @case('durability')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/highResistance.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.high_resistance') }}</h4>
            <p>{{ __('pictos.high_resistance_desc') }}</p>
        </div>
        @break

    @case('fireresistance')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/fireBehavior.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.fire_behavior') }}</h4>
            <p>{{ __('pictos.fire_behavior_desc') }}</p>
        </div>
        @break

    @case('easycut')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/easyToCut.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.easy_to_cut') }}</h4>
            <p>{{ __('pictos.easy_to_cut_desc') }}</p>
        </div>
        @break

    @case('waterproof')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/waterResistant.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.water_Resistant') }}</h4>
            <p>{{ __('pictos.water_Resistant_desc') }}</p>
        </div>
        @break

    @case('petfriendly')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/petFriendly.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.pet_friendly') }}</h4>
            <p>{{ __('pictos.pet_friendly_desc') }}</p>
        </div>
        @break

    @case('kids')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/idealForChildren.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.kids_friendly') }}</h4>
            <p>{{ __('pictos.kids_friendly_desc') }}</p>
        </div>
        @break

    @case('eco')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/ecoFriendly.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.eco_friendly') }}</h4>
            <p>{{ __('pictos.eco_friendly_desc') }}</p>
        </div>
        @break

    @case('quickinstall')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/fasterInstallation.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.quick_install') }}</h4>
            <p>{{ __('pictos.quick_install_desc') }}</p>
        </div>
        @break

    @case('temperature')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/temperatureResistant.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.temperature_resistant') }}</h4>
            <p>{{ __('pictos.temperature_resistant_desc') }}</p>
        </div>
        @break

    @case('comfort')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/confortAndSoundIsulation.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.comfort') }}</h4>
            <p>{{ __('pictos.comfort_desc') }}</p>
        </div>
        @break

    @case('core')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/highStabilityCore.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.core_stability') }}</h4>
            <p>{{ __('pictos.core_stability_desc') }}</p>
        </div>
        @break

    @case('heavyusage')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/readyForHeavyUse.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.heavy_usage') }}</h4>
            <p>{{ __('pictos.heavy_usage_desc') }}</p>
        </div>
        @break

    @case('heating')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/suitableOnHeatingSystems.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.heating_compatible') }}</h4>
            <p>{{ __('pictos.heating_compatible_desc') }}</p>
        </div>
        @break

    @case('unilin')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/unilinClickTechnology.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.unilin_click') }}</h4>
            <p>{{ __('pictos.unilin_click_desc') }}</p>
        </div>
        @break

    @case('comfywalk')
        <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/walkingComfort.png')}}">
        <div class="d-inline text-lg-left pictoText">
            <h4>{{ __('pictos.comfy_walk') }}</h4>
            <p>{{ __('pictos.comfy_walk_desc') }}</p>
        </div>
        @break

@endswitch
