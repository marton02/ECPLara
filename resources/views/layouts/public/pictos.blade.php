@switch($picto)
    @case('thick')
            <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/extrathin.png')}}">
            <div class="d-inline text-lg-left pictoText">
                <h4>Extra vékony</h4>
                <p>6,5 mm vastagság</p>
            </div>
        
        @break
    @case('durability')
        
            <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/highResistance.png')}}">
            <div class="d-inline text-lg-left pictoText">
                <h4>Magas ellenállóság</h4>
                <p>Ütésálló</p>
            </div>
        
        @break
    @case('fireresistance')
        
            <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/fireBehavior.png')}}">
            <div class="d-inline text-lg-left pictoText">
                <h4>Tűzálló C-s2, d0</h4>
                <p>Alkalmas kereskedelmi helységekhez</p>
            </div>
        
        @break
    @case('easycut')
        
            <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/easyToCut.png')}}">
            <div class="d-inline text-lg-left pictoText">
                <h4>Könnyű vághatóság</h4>
                <p>Snitzerrel vágható</p>
            </div>
        
        @break
    @case('waterproof')
        
            <img class="float-lg-left mr-lg-3" src="{{asset('images/pictos/waterResistant.png')}}">
            <div class="d-inline text-lg-left pictoText">
                <h4>100% vízállóság</h4>
				<p>100% nedvesség álló</p>
            </div>
        
        @break
@endswitch