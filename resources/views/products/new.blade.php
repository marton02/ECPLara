@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>Új termék</h2>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->

<form action="{{route('termekek.store')}}" method="post" enctype="multipart/form-data">
    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                Új termék adatai
            </h6>
            <div class="buttons">
                <a href="{{route('termekek.index')}}" class="btn">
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
                        <label for="name_hun" class="form-label" id="label-name_hun">Termék magyar neve</label>
                        <input class="form-control" type="text" id="name_hun" name="name_hun" required value="{{ old('name_hun') }}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="name_eng" class="form-label" id="label-name_eng">Termék angol neve</label>
                        <input class="form-control" type="text" id="name_eng" name="name_eng" required value="{{ old('name_eng') }}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="thumbnail" class="form-label required">Termékkép</label>
                        <input class="form-control" type="file" id="thumbnail" name="thumbnail" required>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-7 m-0">
                            <div class="form-check checkbox-style mb-20 me-5 d-flex gap-2 align-items-center">
                                <input class="form-check-input" type="checkbox" value="1" id="visibleHun" name="visible_hun" {{ old('visible_hun')=="1" ? "checked" : "" }}>
                                <label class="form-check-label" for="visibleHun">
                                    Magyar oldalon megjelenik
                                </label>
                            </div>
                        </div>
                        <div class="col-12 col-md-5 m-0 p-0">
                            <div class="form-check checkbox-style mb-20 d-flex gap-2 align-items-center">
                                <input class="form-check-input" type="checkbox" value="1" id="visibleEng" name="visible_eng" {{ old('visible_eng')=="1" ? "checked" : "" }}>
                                <label class="form-check-label" for="visibleEng">
                                    Angol oldalon megjelenik
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-12 col-md-7 m-0">
                            <div class="form-check checkbox-style mb-20 me-5 d-flex gap-2 align-items-center">
                                <input class="form-check-input" type="checkbox" value="1" id="onSale" name="on_sale" {{ old('on_sale')=="1" ? "checked" : "" }}>
                                <label class="form-check-label" for="onSale">
                                    Akciós
                                </label>
                            </div>
                        </div>
                        <div class="col-12 col-md-5 m-0 p-0">
                            <div class="form-check checkbox-style mb-20 d-flex gap-2 align-items-center">
                                <input class="form-check-input" type="checkbox" value="1" id="discontinued" name="discontinued" {{ old('discontinued')=="1" ? "checked" : "" }}>
                                <label class="form-check-label" for="discontinued">
                                    Kifutó termék
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="stock" class="form-label required">Készletinformáció</label>
                        <select id="stock" name="stock" placeholder="Válasszon készletinformációt..." required class="form-select select2">
                            <option value="" class="d-none" selected>Válasszon készletinformációt...</option>
                            <option value="Készleten" {{ old('stock')=='Készleten' ? "selected" : "" }}>Készleten</option>
                            <option value="A készlet erejéig" {{ old('stock')=='A készlet erejéig' ? "selected" : "" }}>A készlet erejéig</option>
                            <option value="Rendelésre" {{ old('stock')=='Rendelésre' ? "selected" : "" }}>Rendelésre</option>
                            <option value="Nem elérhető" {{ old('stock')=='Nem elérhető' ? "selected" : "" }}>Nem elérhető</option>
                        </select>
                        <p class="text-sm mb-25">
                            A beállított készletinformáció csak a magyar oldalon jelenik meg. 
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="unitPriceHun" class="form-label " id="label-unitPriceHun">Csomagár (Ft)</label>
                        <input class="form-control" type="number" id="unitPrice" name="unit_price_hun" required value="{{ old('unit_price_hun') }}" step="0.01">
                        <p class="text-sm mb-25">
                            Magyar oldalon jelenik meg. 
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="sqmPriceHun" class="form-label" id="label-sqmPriceHun">Négyzetméterenkénti ár (Ft)</label>
                        <input class="form-control" type="number" id="sqmPrice" name="sqm_price_hun" required value="{{ old('sqm_price_hun') }}" step="0.01">
                        <p class="text-sm mb-25">
                            Magyar oldalon jelenik meg. 
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="unitPriceEng" class="form-label" id="label-unitPriceEng">Csomagár (&#163;)</label>
                        <input class="form-control" type="number" id="unitPrice" name="unit_price_eng" required value="{{ old('unit_price_eng') }}" step="0.01">
                        <p class="text-sm mb-25">
                            Angol oldalon jelenik meg. 
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="sqmPriceEng" class="form-label" id="label-sqmPriceEng">Négyzetméterenkénti ár (&#163;)</label>
                        <input class="form-control" type="number" id="sqmPrice" name="sqm_price_eng" required value="{{ old('sqm_price_eng') }}" step="0.01">
                        <p class="text-sm mb-25">
                            Angol oldalon jelenik meg. 
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="category_id" class="form-label ">Kategória</label>
                        <select id="category_id" name="category_id" class="form-select select2">
                            <option value="-1" selected>Bekategorizálatlan</option>
                            @foreach ($Categories as $category)
                                <option value="{{$category->id}}" {{ old('category_id')==$category->id ? "selected" : "" }}>{{$category->name_hun}} / {{$category->name_eng}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @csrf
</form>

@endsection

@section('scripts')
    <script>
        function setHunFieldsRequired(){
            $("#label-name_hun").addClass("required")
            $("#name_hun").attr("required","required")
            $("#label-sqmPriceHun").addClass("required")
            $("#sqmPriceHun").attr("required","required")
            $("#label-unitPriceHun").addClass("required")
            $("#unitPriceHun").attr("required","required")
        }

        function unsetHunFieldsRequired(){
            $("#label-name_hun").removeClass("required")
            $("#name_hun").attr("required",null)
            $("#label-sqmPriceHun").removeClass("required")
            $("#sqmPriceHun").attr("required",null)
            $("#label-unitPriceHun").removeClass("required")
            $("#sqmPriceHun").attr("required",null)
        }

        function setEngFieldsRequired(){
            $("#label-name_eng").addClass("required")
            $("#name_eng").attr("required","required")
            $("#label-sqmPriceEng").addClass("required")
            $("#sqmPriceEng").attr("required","required")
            $("#label-unitPriceEng").addClass("required")
            $("#unitPriceEng").attr("required","required")
        }

        function unsetEngFieldsRequired(){
            $("#label-name_eng").removeClass("required")
            $("#name_eng").attr("required",null)
            $("#label-sqmPriceEng").removeClass("required")
            $("#sqmPriceEng").attr("required",null)
            $("#label-unitPriceEng").removeClass("required")
            $("#unitPriceEng").attr("required",null)
        }

        document.addEventListener("DOMContentLoaded",()=>{
            if($("#visibleEng").is(":checked")){
                setEngFieldsRequired();
            }else{
                unsetEngFieldsRequired();
            }

            if($("#visibleHun").is(":checked")){
                setHunFieldsRequired();
            }else{
                unsetHunFieldsRequired();
            }
            
            $("#visibleEng").change(function() {
                if(this.checked){
                    setEngFieldsRequired();
                }else{
                    unsetEngFieldsRequired();
                }
            })
            $("#visibleHun").change(function() {
                if(this.checked){
                    setHunFieldsRequired();
                }else{
                    unsetHunFieldsRequired();
                }
            })
        })
    </script>
@endsection