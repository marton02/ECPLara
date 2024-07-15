@extends('layouts.public.main')

@section('heroImage')
{{ Storage::url('images/heros/hero-img-main.jpg') }}
@endsection

@section('heroText')
FAL és PADLÓBURKOLATOK
@endsection

@section('content')

<div class="divider" id="falburkolatok"></div>
<div class="row pt-5 wrap">
    <div class="col-12 col-lg-6 up">
        <a href="/falburkolatok"><img src="{{ Storage::url('images/productCards/easy-cover-pro.jpg') }}" alt="Easy Cover Pro" class="img-fluid"></a>
    </div>
    <div class="col-12 col-lg-6 charPicto p-5 down">
        <div class="row justify-content-md-around text-left p-5 p-lg-0">
            <h3 class="text-center mb-3">Easy Cover Pro falburkolat</h3>
            <p class="text-justify">

                Az EASY COVER PRO egy végleges megoldás még a legnagyobb kihívást jelentő falburkolási projektekre is.<br>
                A prémium minőségű EASY COVER PRO egy olyan burkolat amit más falburkolatokhoz képest könnyeben fel lehet helyezni. Felejtsd el a csempét! Az EASY COVER PRO falburkolattal időt és pénzt takarítasz meg! Nem kell szakember, nincs kosz, törmelék és nincs felesleges idegeskedés! DIY!<br>
                Tiszta, gyors, egyszerű burkolás a régi csempe lebontása nélkül.
            </p>
            <a class="btn btn-outline-dark mt-3" href="/falburkolatok">Tudjon meg többet</a>
        </div>
    </div>
</div>
<div class="divider" id="padloburkolatok"></div>
<div class="row pt-5 wrap">
    <div class="col-12 col-lg-6 charPicto p-5 down">
        <div class="row justify-content-md-around text-left p-5 p-lg-0">
            <h3 class="text-center">Living Plus HD padlóburkolat</h3>
            <p class="text-justify">
                SPC: szilárd, kompakt és megváltoztathatatlan; az új generációs padlóburkolat. Magját főleg megújuló és környezetbarát alapanyagok alkotják. Ez a kombináció megadja a terméknek azt a pontos robusztusságot, hogy a padlóburkolat-ágazatban az egyik legstabilabb és legtartósabbnak lehessen tekinteni, és lehetővé teszi annak alkalmazását minden típusú projektben, mind kereskedelmi, mind lakóterületeken.
            </p>
            <a class="btn btn-outline-dark mt-3" href="/padloburkolatok">Tudjon meg többet</a>
        </div>
    </div>
    <div class="col-12 col-lg-6 up">
        <a href="/padloburkolatok"><img src="./img/Living-plus-HD.jpg" class="img-fluid"></a>
    </div>
</div>
<div class="row pt-5 wrap">
    <div class="col-12 col-lg-6 up">
        <a href="/legendpadlo"><img src="./img/legend.jpg" class="img-fluid"></a>
    </div>
    <div class="col-12 col-lg-6 charPicto p-5 down">
        <div class="row justify-content-md-around text-left p-5 p-lg-0">
            <h3 class="text-center">Legend padlóburkolat</h3>
            <p class="text-justify">
                Ismerje meg a Legendet, az avantgárd padlóburkolatok ódáját...<br>
                Ez a kollekció a világ legkiválóbb fapadlószíneit képviseli. Színek, amelyek mindig megfelelnek minden piacnak és projektnek, lakossági és kereskedelmi használatra fejlesztve. Az avantgárd jelentése „a hétköznapiság határainak feszegetése”. Ezzel a kollekcióval valami mást, kreatívabbat szeretnénk létrehozni, egyedi magas minőséggel.<br>
                LEGEND SPC, szilárd, tartós, megváltoztathatatlan, legendás.
            </p>
            <a class="btn btn-outline-dark" href="/legendpadlo">Tudjon meg többet</a>
        </div>
    </div>
</div>
@endsection