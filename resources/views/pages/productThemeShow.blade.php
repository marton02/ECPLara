@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>Oldal szerkesztése</h2>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->

<form action="{{route('oldalak.update',['page'=>$page])}}" method="post" enctype="multipart/form-data">
    @method('put')
    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                Oldal adatai
            </h6>
            <div class="buttons">
                <a href="{{route('oldalak.index')}}" class="btn">
                    Mégsem
                </a>
                <button type="submit" class="btn primary-btn-outline">
                    Mentés
                </button>
            </div>
        </div>
        <div class="card-content">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label required">Oldal címe</label>
                        <input class="form-control" type="text" id="name" name="name" required value="{{old('name') ?? $page->name}}">
                        <p class="text-sm mb-25">
                            Az itt megadott cím fog megjelenni az oldal tetején és a főmenüben.
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="language" class="form-label required">Oldal nyelve</label>
                        <select id="language" name="language" placeholder="Válasszon nyelvet..." required class="form-select select2">
                            <option value="" class="d-none" selected>Válasszon nyelvet...</option>
                            <option value="hun" {{ old('language')=='hun' || $page->language == 'hun' ? "selected" : "" }}>Magyar</option>
                            <option value="eng" {{ old('language')=='eng' || $page->language == 'eng' ? "selected" : "" }}>Angol</option>
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="slug" class="form-label required">Slug</label>
                        <div class="input-group">
                            <span class="input-group-text" id="slug-addon">https://{{$_SERVER['HTTP_HOST']}}/</span>
                            <input type="text" class="form-control" id="slug" name="slug" aria-describedby="slug slug-addon" value="{{ $page->slug }}">
                        </div>
                        <p class="text-sm mb-25">
                            Az oldal ezen a címen lesz elérhető. Az adott nyelven belül mindenképpen egyedinek kell lennie! Csak az angol ABC betűit és kötőjelet (-) tartalmazhat.
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="thumbnail" class="form-label">Fejléckép</label>
                        <input class="form-control" type="file" id="thumbnail" name="thumbnail">
                        <p>
                            Feltöltött állomány:
                            @if (empty($page->thumbnail))
                                <i>Még nem töltött fel képet...</i>
                            @else
                                <a target="_blank" href="{{ Storage::url($page->thumbnail) }}">{{explode('/',$page->thumbnail)[3]}}</a>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="home_thumbnail" class="form-label">Főoldalon megjelenő kép</label>
                        <input class="form-control" type="file" id="home_thumbnail" name="home_thumbnail">
                        <p>
                            Feltöltött állomány:
                            @if (empty($page->home_thumbnail))
                                <i>Még nem töltött fel képet...</i>
                            @else
                                <a target="_blank" href="{{ Storage::url($page->home_thumbnail) }}">{{explode('/',$page->home_thumbnail)[3] ?? "A feltöltött kép hibás! Ismételje meg a feltöltést!"}}</a>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="category" class="form-label required">Oldal kategóriája</label>
                        <select id="category" name="category" placeholder="Válasszon kategóriát..." required class="form-select select2">
                            <option value="" class="d-none" selected>Válasszon kategóriát...</option>
                            <option value="fal" {{ old('category')=='fal' || ($page->category ?? "" ) == 'fal' ? "selected" : "" }}>Falburkolatok</option>
                            <option value="padlo" {{ old('category')=='padlo' || ($page->category ?? "" ) == 'padlo' ? "selected" : "" }}>Padlóburkolatok</option>
                        </select>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                Oldal felépítése
            </h6>
        </div>
        <div class="card-content">
            <div class="row">
                <div class="col-12">
                    <div class="mb-3">
                        <label for="lead" class="form-label required">Felvezetőszöveg</label>
                        <textarea class="form-control ckeditor" id="lead" name="lead">{{old('lead') ?? $pageData->lead ?? ''}}</textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="yturl" class="form-label">YouTube videó link <sup>(Opcionális)</sup></label>
                        <div class="input-group">
                            <span class="input-group-text" id="yturl-addon">https://www.youtube.com/watch?v=</span>
                            <input type="text" class="form-control" id="yturl" name="yturl" aria-describedby="yturl-addon" value="{{ old('yturl') ?? $pageData->yturl ?? '' }}">
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="catalog" class="form-label">Katalógus url <sup>(Opcionális)</sup></label>
                        <input class="form-control" type="text" id="catalog" name="catalog" value="{{old('catalog') ?? $pageData->catalog ?? ''}}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="guide" class="form-label">Felhelyezési útmutató url <sup>(Opcionális)</sup></label>
                        <input class="form-control" type="text" id="guide" name="guide" value="{{old('guide') ?? $pageData->guide ?? ''}}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="guarantee" class="form-label">Garanciális feltételek url <sup>(Opcionális)</sup></label>
                        <input class="form-control" type="text" id="guarantee" name="guarantee" value="{{old('guarantee') ?? $pageData->guarantee ?? ''}}">
                    </div>
                </div>
            </div>
            <hr class="mb-3">
            <div class="row">
                <div class="col-12">
                    <div class="mb-3">
                        <label for="characteristic" class="form-label required">Termékjellemzők</label>
                        <textarea class="form-control ckeditor" id="characteristic" name="characteristic">{{old('characteristic') ?? $pageData->characteristic ?? ''}}</textarea>
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label d-block">Megjelenítendő piktogrammok</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_thick" name="pictos[]" value="thick" {{ in_array('thick',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_thick">Extra vékony (6,5mm)</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_durability" name="pictos[]" value="durability" {{ in_array('durability',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_durability">Magas ellenállóság</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_fireresistance" name="pictos[]" value="fireresistance" {{ in_array('fireresistance',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_fireresistance">Tűzálló C-s2, d0</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_easycut" name="pictos[]" value="easycut" {{ in_array('easycut',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_easycut">Könnyű vághatóság</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_waterproof" name="pictos[]" value="waterproof" {{ in_array('waterproof',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_waterproof">100% vízállóság</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_petfriendly" name="pictos[]" value="petfriendly" {{ in_array('petfriendly',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_petfriendly">Kisállat-barát</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_kids" name="pictos[]" value="kids" {{ in_array('kids',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_kids">Ideális gyermekeknek</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_eco" name="pictos[]" value="eco" {{ in_array('eco',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_eco">Környezetbarát anyagok</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_quickinstall" name="pictos[]" value="quickinstall" {{ in_array('quickinstall',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_quickinstall">Gyorsabb telepítés</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_temperature" name="pictos[]" value="temperature" {{ in_array('temperature',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_temperature">A hőmérséklet-változásoknak ellenáll</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_comfort" name="pictos[]" value="comfort" {{ in_array('comfort',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_comfort">Komfort és hangszigetelés</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_core" name="pictos[]" value="core" {{ in_array('core',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_core">Nagy satbilitású mag</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_heavyusage" name="pictos[]" value="heavyusage" {{ in_array('heavyusage',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_heavyusage">Készen áll a nagy igénybevételre</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_heating" name="pictos[]" value="heating" {{ in_array('heating',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_heating">Fűtési rendszerekhez alkalmas</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_unilin" name="pictos[]" value="unilin" {{ in_array('unilin',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_unilin">"Unilin click" rendszer szakembereknek</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="picto_comfywalk" name="pictos[]" value="comfywalk" {{ in_array('comfywalk',old('pictos') ?? $pageData->pictos ?? []) ? "checked" : "" }}>
                            <label class="form-check-label" for="picto_comfywalk">Kényelem a járásban</label>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="technical" class="form-label">Műszaki adatok url <sup>(Opcionális)</sup></label>
                        <input class="form-control" type="text" id="technical" name="technical" value="{{old('technical') ?? $pageData->technical ?? ''}}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3 w-100">
                        <label for="technical" class="form-label">Képkörhinta</label>
                        <button class="btn primary-btn w-100 btn-hover" type="button"  data-bs-toggle="modal" data-bs-target="#carouselModal">
                            Képkörhinta szerkesztése
                        </button>
                    </div>
                </div>
            </div>
            <hr class="mb-3">
            <div class="row">
                <div class="col-12">
                    <div class="mb-3">
                        <label for="categories" class="form-label">Megjelenítendő kategóriák</label>
                        <select id="categories" name="categories[]" multiple class="form-select select2-multi-clear">
                            @foreach ($productGroups as $pGroup)
                                <option value="{{ $pGroup->id }}" {{in_array($pGroup->id,old('categories') ?? $pageData->categories ?? []) ? "selected" : ""}}>{{ $pGroup->name_hun }} / {{ $pGroup->name_eng }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <hr class="mb-3">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="layer_image" class="form-label">Rétegminta</label>
                        <input class="form-control" type="file" id="layer_image" name="layer_image">
                        <p>
                            Feltöltött állomány:
                            @if (!empty($pageData->layer_image))
                                <a target="_blank" href="{{ Storage::url($pageData->layer_image) }}">{{explode('/',$pageData->layer_image)[3]}}</a>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="composition" class="form-label required">Összetétel</label>
                        <textarea class="form-control ckeditor" id="composition" name="composition">{{old('composition') ?? $pageData->composition ?? ''}}</textarea>
                    </div>
                </div>
            </div>
            <hr class="mb-3">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="domestic_guarantee" class="form-label">Háztartási garancia</label>
                        <select id="domestic_guarantee" name="domestic_guarantee" class="form-select select2-clear">
                            <option value="" class="d-none"></option>
                            <option value="y20" {{old('domestic_guarantee') == "y20" || ($pageData->domestic_guarantee ?? "") == "y20" ? "selected" : ""}}>20 év</option>
                            <option value="y25" {{old('domestic_guarantee') == "y25" || ($pageData->domestic_guarantee ?? "") == "y25" ? "selected" : ""}}>25 év</option>
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="commercial_guarantee" class="form-label">Kereskedelmi garancia</label>
                        <select id="commercial_guarantee" name="commercial_guarantee" class="form-select select2-clear">
                            <option value="" class="d-none"></option>
                            <option value="y10" {{old('commercial_guarantee') == "y10" || ($pageData->commercial_guarantee ?? "") == "y10" ? "selected" : ""}}>10 év</option>
                        </select>
                    </div>
                </div>
            </div>
            <hr class="mb-3">
            <div class="row">
                <div class="col-12">
                    <div class="mb-3 w-100">
                        <label for="technical" class="form-label">Kiegészítők</label>
                        <button class="btn primary-btn w-100 btn-hover" type="button"  data-bs-toggle="modal" data-bs-target="#accessoryModal">
                            Kiegészítők szerkesztése
                        </button>
                    </div>
                </div>
            </div>
            <hr class="mb-3">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="form-check checkbox-style mb-20 me-5 d-flex gap-2 align-items-center">
                        <input class="form-check-input" type="checkbox" value="1" id="calculator" name="calculator" {{ old('calculator')=="1" || !empty($pageData) && !empty($pageData->calculator) && $pageData->calculator =="1" ? "checked" : "" }}>
                        <label class="form-check-label" for="calculator">
                            Kalkulátor megjelenítése
                        </label>
                    </div>
                </div>
            </div>
            <hr class="mb-3">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="webshop" class="form-label required">Webshop URL</label>
                        <input class="form-control" type="text" id="catalog" name="webshop" value="{{old('webshop') ?? $pageData->webshop ?? ''}}" required>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="map" class="form-label">Google Maps embed URL <sup>(Opcionális)</sup></label>
                        <input class="form-control" type="text" id="map" name="map" value="{{old('map') ?? $pageData->map ?? ''}}">
                    </div>
                </div>
            </div>
            <hr class="mb-3">
        </div>
    </div>
    @csrf
</form>

@include('pages.accessory')
@include('pages.carousel')


@endsection

@section('scripts')

<script>
    document.addEventListener("DOMContentLoaded",function(){
        $(".delBtn").on("click",async function () {
            var imgId = $(this).attr("data-img-id")

            var url = "{{route('carousel.destroy',['carousel'=>'idComesHere'])}}"

            url = url.replace("idComesHere",imgId)

            var keres = await fetch(url,{
                method: "delete",
                headers: {
                    'X-CSRF-TOKEN': "{{csrf_token()}}",
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({})
            })

            var valasz = await keres.json()
            
            if (valasz.state == "success") {
                $(this).parent().parent().remove()
                toastr.success('Kép sikeresen eltávolítva');
            }else {
                toastr.error('A kép eltávolítása közben hiba történt.');
            }
        })
        $(".accessoryActionBtn").on("click",async function () {
            var accessoryId = $(this).attr("data-accessory-id")
            var pageId = $(this).attr("data-page-id")

            if ($(this).attr("data-action")=="add") {
                var url = "{{route('kiegeszitok.addto',['accessory'=>'accessoryIdComesHere','page'=>'pageIdComesHere'])}}"
            }else{
                var url = "{{route('kiegeszitok.removefrom',['accessory'=>'accessoryIdComesHere','page'=>'pageIdComesHere'])}}"
            }

            url = url.replace("accessoryIdComesHere",accessoryId)
            url = url.replace("pageIdComesHere",pageId)

            var keres = await fetch(url,{
                headers: {
                    'X-CSRF-TOKEN': "{{csrf_token()}}",
                    "Content-Type": "application/json",
                },
            })

            var valasz = await keres.json()

            if ($(this).attr("data-action")=="add") {
                if (valasz.state == "success") {
                    toastr.success('Kiegészítő sikeresen hozzáadva');
                    $(this).attr("data-action","remove")
                    $(this).text("Kiegészítő eltávolítása")
                    $(this).toggleClass("btn-danger primary-btn")
                }else {
                    toastr.error('A kép eltávolítása közben hiba történt.');
                }
            }else{
                if (valasz.state == "success") {
                    toastr.success('Kiegészítő sikeresen eltávolítva');
                    $(this).attr("data-action","add")
                    $(this).text("Kiegészítő hozzáadása")
                    $(this).toggleClass("btn-danger primary-btn")
                }else {
                    toastr.error('A kép eltávolítása közben hiba történt.');
                }
            }
        })
    })
</script>

@endsection