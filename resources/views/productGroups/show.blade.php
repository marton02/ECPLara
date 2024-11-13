@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>{{ $productGroup->name_hun }} / {{ $productGroup->name_eng }}</h2>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->

<form action="{{route('kategoriak.update',['productGroup'=>$productGroup])}}" method="post" enctype="multipart/form-data">
    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                Kategória szerkesztése
            </h6>
            <div class="buttons">
                <button type="submit" class="btn primary-btn-outline">
                    Mentés
                </button>
                <a href="{{route('kategoriak.index')}}" class="btn secondary-btn">
                    Mégsem
                </a>
            </div>
        </div>
        <div class="card-content">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="name_hun" class="form-label required">Magyar név</label>
                        <input class="form-control" type="text" id="name_hun" name="name_hun" required value="{{ old('name_hun',$productGroup->name_hun) }}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="name_eng" class="form-label required">Angol név</label>
                        <input class="form-control" type="text" id="name_eng" name="name_eng" required value="{{ old('name_eng',$productGroup->name_eng) }}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="subtitle_hun" class="form-label">Magyar cím alatt megjelenő szöveg</label>
                        <textarea name="subtitle_hun" id="subtitle_hun" class="form-control ckeditor">{{ old('subtitle_hun',$productGroup->subtitle_hun) }}</textarea>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="subtitle_eng" class="form-label">Angol cím alatt megjelenő szöveg</label>
                        <textarea name="subtitle_eng" id="subtitle_eng" class="form-control ckeditor">{{ old('subtitle_eng',$productGroup->subtitle_eng) }}</textarea>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="desc_hun" class="form-label required">Magyar leírás</label>
                        <textarea name="desc_hun" id="desc_hun" class="form-control ckeditor" >{{ old('desc_hun',$productGroup->desc_hun) }}</textarea>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="desc_eng" class="form-label required">Angol leírás</label>
                        <textarea name="desc_eng" id="desc_eng" class="form-control ckeditor" >{{ old('desc_eng',$productGroup->desc_eng) }}</textarea>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="width" class="form-label required">Szélesség (cm)</label>
                        <input class="form-control" type="number" id="width" name="width" required value="{{ old('width',$productGroup->width) }}">
                        <p class="text-sm mb-25">
                            Az oldalon megjelenő kalkulátorban kerül felhasználásra.
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="height" class="form-label required">Magasság (cm)</label>
                        <input class="form-control" type="number" id="height" name="height" required value="{{ old('height',$productGroup->height) }}">
                        <p class="text-sm mb-25">
                            Az oldalon megjelenő kalkulátorban kerül felhasználásra.
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="image" class="form-label">Megjelenítendő kép</label>
                        <input class="form-control" type="file" id="image" name="image" >
                        <p class="text-muted">Jelenleg feltöltött kép: <a href="{{ Storage::url($productGroup->image) }}" target="_blank"> {{ explode('/',$productGroup->image)[3] }} </a> </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="packaging" class="form-label required">Kiszerelés</label>
                        <select id="packaging" name="packaging" class="form-select select2" required>
                            <option value="" class="d-none"></option>
                            <option value="pb6" {{old('packaging',($productGroup->packaging ?? "")) == "pb6" ? "selected" : ""}}>6 csempe dobozonként</option>
                            <option value="pb10" {{old('packaging',($productGroup->packaging ?? "")) == "pb10" ? "selected" : ""}}>10 csempe dobozonként</option>
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <p>
                        <i>
                            A kategóriába a termékeket azok adatlapján adhatja hozzá.
                        </i>
                    </p>
                </div>
            </div>
        </div>
    </div>
    @csrf
    @method('PUT')
</form>

@endsection