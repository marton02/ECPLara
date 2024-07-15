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

<form action="{{route('oldalak.update',['page'=>'1'])}}" method="post">
    <input type="hidden" name="settingCategory" value="contact">
    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                Oldal adatai
            </h6>
            <button type="submit" class="btn btn-outline-primary">
                Mentés
            </button>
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
                        <select id="language" name="language" placeholder="Válasszon nyelvet..." required class="form-select">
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
                            Az oldal ezen a címen lesz elérhető. Az adott nyelven belül mindenképpen egyedinek kell lennie!
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <label for="thumbnail" class="form-label">Fejléckép</label>
                        <input class="form-control" type="file" id="thumbnail" name="thumbnail">
                        <p>
                            Feltöltött állomány: <a target="_blank" href="{{ Storage::url($page->thumbnail) }}">{{explode('/',$page->thumbnail)[3]}}</a>
                        </p>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    @csrf
</form>


<form action="{{route('oldalak.update',['page'=>'1'])}}" method="post">
    <input type="hidden" name="settingCategory" value="contact">
    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                Oldal felépítése
            </h6>
        </div>
        <div class="card-content">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <ul id="tree"></ul>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <ul id="tree2"></ul>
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
        const data = [
            {
                id: 1,
                level: 1,
                parent_id: 0,
                title: 'Branch 1'
            },
            {
                id: 2,
                level: 2,
                parent_id: 1,
                title: 'Branch 2'
            },
            {
                id: 3,
                level: 2,
                parent_id: 1,
                title: 'Branch 3'
            },
        ]

        const sortable = new TreeSortable({
            treeSelector: '#tree',
            maxLevel: 2,
        });

        const $content = data.map(sortable.createBranch);
        $('#tree').html($content);

        sortable.run()

        const sortable2 = new TreeSortable({
            treeSelector: '#tree2'
        });

        const $content2 = data.map(sortable2.createBranch);
        $('#tree2').html($content2);

        sortable2.run()
    </script>
@endsection