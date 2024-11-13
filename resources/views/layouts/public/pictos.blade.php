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
@endswitch