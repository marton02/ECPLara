@switch($content->domestic_guarantee ?? null)
    @case('y20')
        <div class="warranty col-3">
            <img src="{{ asset('images/warranty/warranty-20.png') }}">
            <p class="thumbDesc descrip">{{ __('warrantly.domestic_20') }}</p>
        </div>
    @break
    @case('y25')
        <div class="warranty col-3">
            <img src="{{ asset('images/warranty/warranty-25.png') }}">
            <p class="thumbDesc descrip">{{ __('warrantly.domestic_25') }}</p>
        </div>
    @break
@endswitch

@switch($content->commercial_guarantee ?? null)
    @case('y10')
        <div class="warranty col-3">
            <img src="{{ asset('images/warranty/warranty-10.png') }}">
            <p class="thumbDesc descrip">{{ __('warrantly.commercial_10') }}</p>
        </div>
    @break
@endswitch