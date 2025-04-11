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

<form action="{{route('oldalak.update',['page'=>$page])}}" method="post">
    <input type="hidden" name="settingCategory" value="contact">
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
                            <input type="text" class="form-control" id="slug" name="slug" aria-describedby="slug slug-addon" value="{{ $page->slug }}" readonly disabled>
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
    
    <div class="card-style-3 mb-30">
        <div class="title mb-20 d-flex justify-content-between align-items-center">
            <h6>
                Oldal felépítése
                <i class="text-muted text-sm d-block">
                    Amennyiben csak egy darab elem van az adott kategóriában, úgy mozgassa meg az adott elemet, hogy rögzítse a pozícióját.
                </i>
            </h6>
        </div>
        <div class="card-content">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <h2>
                            Falburkolatok
                        </h2>
                        <ul id="tree"></ul>
                        <input type="hidden" name="fal" id="falOrder" value="[{{implode(', ',$rawPageData->fal ?? [])}}]">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mb-3">
                        <h2>
                            Padlóburkolatok
                        </h2>
                        <ul id="tree2"></ul>
                        <input type="hidden" name="padlo" id="padloOrder" value="[{{implode(', ',$rawPageData->padlo ?? [])}}]">
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    @csrf
    @method('PUT')
</form>


@endsection

@section('scripts')
    <script>
        const falburkolatok = [
            @foreach ($pageData->fal ?? [] as $fal)
                {
                    id: {{$fal->id}},
                    level: 1,
                    parent_id: 0,
                    title: '{{$fal->name}}'
                },
            @endforeach
            @foreach ($otherFalPages as $fal)
                {
                    id: {{$fal->id}},
                    level: 1,
                    parent_id: 0,
                    title: '{{$fal->name}}<br><i>(mentés után jelenik meg)</i>'
                },
            @endforeach
        ]

        const padloburkolatok = [
            @foreach ($pageData->padlo ?? [] as $padlo)
                {
                    id: {{$padlo->id}},
                    level: 1,
                    parent_id: 0,
                    title: '{{$padlo->name}}'
                },
            @endforeach
            @foreach ($otherPadloPages as $padlo)
                {
                    id: {{$padlo->id}},
                    level: 1,
                    parent_id: 0,
                    title: '{{$padlo->name}}<br><i>(mentés után jelenik meg)</i>'
                },
            @endforeach
        ]

        const sortable = new TreeSortable({
            treeSelector: '#tree',
            maxLevel: 1,
        });

        const $content = falburkolatok.map(sortable.createBranch);
        $('#tree').html($content);

        sortable.run()

        sortable.onSortCompleted(function(event, ui) {
            var orders = getOrders('#tree > li'); // get the object

            $('#falOrder').val(JSON.stringify(orders))
        });

        sortable.addListener("mouseover",".fa-up-down-left-right",function (event, instance) {
            var orders = getOrders('#tree > li'); // get the object

            $('#falOrder').val(JSON.stringify(orders))
        })

        const sortable2 = new TreeSortable({
            treeSelector: '#tree2',
            maxLevel: 1,
        });

        const $content2 = padloburkolatok.map(sortable2.createBranch);
        $('#tree2').html($content2);

        sortable2.run()

        // call it from reorder/level change event for example (and you could use it on the other event listeners)
        sortable2.onSortCompleted((event, ui) => {
            var orders = getOrders('#tree2 > li'); // get the object

            $('#padloOrder').val(JSON.stringify(orders))
        });

        sortable2.addListener("mouseover",".fa-up-down-left-right",function (event, instance) {
            var orders = getOrders('#tree2 > li'); // get the object

            $('#padloOrder').val(JSON.stringify(orders))
        })


        function getOrders(selector)
        {
            var data =[];
            // #sortable is your <ul> tag, change it
            $(selector).each(function(){
                data.push($(this).attr("data-id")*1);
            });
            return data;
        }
    </script>
@endsection