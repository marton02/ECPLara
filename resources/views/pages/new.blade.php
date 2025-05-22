@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>Új oldal</h2>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->

<form action="{{route('oldalak.store')}}" method="post" enctype="multipart/form-data">
    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                Új oldal adatai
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
                        <input class="form-control" type="text" id="name" name="name" required value="{{ old('name') }}">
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
                            <option value="hun" {{ old('language')=='hun' ? "selected" : "" }}>Magyar</option>
                            <option value="eng" {{ old('language')=='eng' ? "selected" : "" }}>Angol</option>
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="slug" class="form-label required">Slug</label>
                        <div class="input-group">
                            <span class="input-group-text" id="slug-addon">{{url('/')}}/</span>
                            <input type="text" class="form-control" id="slug" name="slug" aria-describedby="slug slug-addon" value="{{ old('name') }}" required>
                        </div>
                        <p class="text-sm mb-25">
                            Az új oldal ezen a címen lesz elérhető. Az adott nyelven belül mindenképpen egyedinek kell lennie! Csak az angol ABC betűit és kötőjelet (-) tartalmazhat.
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
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="thumbnail" class="form-label required">Fejléckép</label>
                        <input class="form-control" type="file" id="thumbnail" name="thumbnail" required>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="home_thumbnail" class="form-label">Főoldalon megjelenő kép</label>
                        <input class="form-control" type="file" id="home_thumbnail" name="home_thumbnail">
                    </div>
                </div>
            </div>
        </div>
    </div>
    @csrf
</form>

@endsection