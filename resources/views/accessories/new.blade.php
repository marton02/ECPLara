@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>Új kiegészítő</h2>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->

<form action="{{route('kiegeszitok.store')}}" method="post" enctype="multipart/form-data">
    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                Új kiegészítő adatai
            </h6>
            <div class="buttons">
                <button type="submit" class="btn primary-btn-outline">
                    Mentés
                </button>
                <a href="{{route('kiegeszitok.index')}}" class="btn secondary-btn">
                    Mégsem
                </a>
            </div>
        </div>
        <div class="card-content">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="name_hun" class="form-label required">Magyar név</label>
                        <input class="form-control" type="text" id="name_hun" name="name_hun" required value="{{ old('name_hun') }}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="name_eng" class="form-label required">Angol név</label>
                        <input class="form-control" type="text" id="name_eng" name="name_eng" required value="{{ old('name_eng') }}">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="desc_hun" class="form-label required">Magyar leírás</label>
                        <textarea class="form-control ckeditor" id="desc_hun" name="desc_hun">{{old('desc_hun')}}</textarea>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="desc_eng" class="form-label required">Angol leírás</label>
                        <textarea class="form-control ckeditor" id="desc_eng" name="desc_eng">{{old('desc_eng')}}</textarea>
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label for="image" class="form-label required">Termékkép</label>
                        <input class="form-control" type="file" id="image" name="image" value="{{ old('image') }}" required>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @csrf
</form>

@endsection