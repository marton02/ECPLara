@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>Új letölthető tartalom</h2>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->

<form action="{{route('letolthetotartalmak.store')}}" method="post" enctype="multipart/form-data">
    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                Új letölthető tartalom adatai
            </h6>
            <div class="buttons">
                <button type="submit" class="btn primary-btn-outline">
                    Mentés
                </button>
                <a href="{{route('letolthetotartalmak.index')}}" class="btn secondary-btn">
                    Mégsem
                </a>
            </div>
        </div>
        <div class="card-content">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label required">Tartalom neve</label>
                        <input class="form-control" type="text" id="name" name="name" required value="{{ old('name') }}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="file" class="form-label required">Fájl</label>
                        <input class="form-control" type="file" id="file" name="file" required>
                        <p class="text-sm mb-25">
                            A következő fájl formátumok fogadhatóak csak el: png, jpg, webp, jpeg, pdf, doc, docx, xls, xlsx!
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="slug" class="form-label required">Slug</label>
                        <div class="input-group">
                            <span class="input-group-text" id="slug-addon">{{url('files')}}/</span>
                            <input type="text" class="form-control" id="slug" name="slug" aria-describedby="slug slug-addon" value="{{ old('slug') }}">
                        </div>
                        <p class="text-sm mb-25">
                            A feltöltött állományt ezen a linken keresztül lehet majd elérni. Ennek egyedinek kell lennie!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @csrf
</form>

@endsection