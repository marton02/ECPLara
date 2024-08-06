@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>{{$downloadable->name}}</h2>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->

<form action="{{route('letolthetotartalmak.update',['downloader'=>$downloadable])}}" method="post" enctype="multipart/form-data">
    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                {{$downloadable->name}} adatai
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
                        <label for="name" class="form-label required">Termék neve</label>
                        <input class="form-control" type="text" id="name" name="name" required value="{{ old('name') ?? $downloadable->name }}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="file" class="form-label">Fájl</label>
                        <input class="form-control" type="file" id="file" name="file">
                        <p class="text-sm mb-1">
                            A következő fájl formátumok fogadhatóak csak el: png, jpg, webp, jpeg, pdf, doc, docx, xls, xlsx!
                        </p>
                        <p class="mb-25">
                            <a target="_blank" href="{{ Storage::url($downloadable->file) }}" class="d-inline-flex gap-1">
                                Feltöltött állomány megtekintése
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" stroke="none" stroke-width="1" class="d-inline">
                                    <title>open-in-new</title>
                                    <path d="M14,3V5H17.59L7.76,14.83L9.17,16.24L19,6.41V10H21V3M19,19H5V5H12V3H5C3.89,3 3,3.9 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V12H19V19Z" />
                                </svg>
                            </a>
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="slug" class="form-label required">Slug</label>
                        <div class="input-group">
                            <span class="input-group-text" id="slug-addon">{{url('files')}}/</span>
                            <input type="text" class="form-control" id="slug" name="slug" aria-describedby="slug slug-addon" value="{{ old('slug') ?? $downloadable->slug }}">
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
    @method('put')
</form>

@endsection