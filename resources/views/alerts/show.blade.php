@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>{{$alert->title}}</h2>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->

<form action="{{route('ertesitesek.update',['alert'=>$alert])}}" method="post" enctype="multipart/form-data">
    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                Értesítés módosítása
            </h6>
            <div class="buttons">
                <button type="submit" class="btn primary-btn-outline">
                    Mentés
                </button>
                <a href="{{route('ertesitesek.index')}}" class="btn secondary-btn">
                    Mégsem
                </a>
            </div>
        </div>
        <div class="card-content">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="title" class="form-label required">Cím</label>
                        <input class="form-control" type="text" id="title" name="title" required value="{{ old('title',$alert->title) }}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="language" class="form-label required">Értesítés nyelve</label>
                        <select id="language" name="language" placeholder="Válasszon nyelvet..." required class="form-select select2">
                            <option value="" class="d-none" selected>Válasszon nyelvet...</option>
                            <option value="hu" {{ old('language',$alert->language)=='hu' ? "selected" : "" }}>Magyar</option>
                            <option value="en" {{ old('language',$alert->language)=='en' ? "selected" : "" }}>Angol</option>
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label for="content" class="form-label required">Tartalom</label>
                        <textarea class="form-control ckeditor" id="content" name="content">{{old('content',$alert->content)}}</textarea>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="start" class="form-label required">Kezdés</label>
                        <input class="form-control" type="datetime-local" id="start" name="start" required value="{{ old('start',$alert->start) }}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="end" class="form-label required">Vége</label>
                        <input class="form-control" type="datetime-local" id="end" name="end" required value="{{ old('end',$alert->end) }}">
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label for="image" class="form-label">Háttérkép <sup class="text-muted">(opcionális)</sup></label>
                        <input class="form-control" type="file" id="image" name="image" value="{{ old('image',$alert->background) }}">
                        @if (empty($alert->background))
                            <p class="text-muted"><i>Még nincs feltöltve háttérkép</i></p>
                        @else
                            <p class="text-muted">Jelenleg feltöltött kép: <a href="{{ Storage::url($alert->background) }}" target="_blank"> {{ explode('/',$alert->background)[3] }} </a> </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @csrf
    @method('PUT')
</form>

@endsection