@switch($content->domestic_guarantee ?? null)
    @case('y20')
        <div class="warranty col-3">
            <img src="{{ asset('images/warranty/warranty-20.png') }}">
            <p class="thumbDesc descrip">Háztartási felhasználási garancia 20 év</p>
        </div>
    @break
    @case('y25')
        <div class="warranty col-3">
            <img src="{{ asset('images/warranty/warranty-25.png') }}">
            <p class="thumbDesc descrip">Háztartási felhasználási garancia 25 év</p>
        </div>
    @break
@endswitch

@switch($content->commercial_guarantee ?? null)
    @case('y10')
        <div class="warranty col-3">
            <img src="{{ asset('images/warranty/warranty-10.png') }}">
            <p class="thumbDesc descrip">Kereskedelmi felhasználási garancia 10 év</p>
        </div>
    @break
@endswitch