@foreach ($content->categories as $category)
    @if (!empty($category->packaging))
    <div class="col-6 col-md-4 stacks">
        <h5 class="stacks-head mb-2">{{$category->name}}</h5>
        @switch($category->packaging)
            @case("pb6")
                <img src="{{asset('images/packaging/stack-6.png')}}">
                <p class="thumbDesc descrip"> {{ __('packages.pb6') }} </p>
                @break
            @case("pb10")
                <img src="{{asset('images/packaging/stack-10.png')}}">
                <p class="thumbDesc descrip"> {{ __('packages.pb10') }} </p>
                @break
                
        @endswitch($category)
    </div>
    @endif
@endforeach