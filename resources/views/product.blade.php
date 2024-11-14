@extends('layouts.public.main')

@section('heroImage')
{{ Storage::url($page->thumbnail) }}
@endsection

@section('heroText')
{{ $page->name }}
@endsection

@section('content')
<div data-bs-spy="scroll" data-bs-target="#navbar"  data-bs-smooth-scroll="true">

	<section id="intro">
		<div class="row justify-content-around"><!--Introduction-->
			<div class="col-12 col-lg-6">
				@if (!empty($content->yturl))
				<div class="embed-responsive embed-responsive-16by9">
					<iframe width="560" height="315" src="https://www.youtube-nocookie.com/embed/{{$content->yturl}}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen data-cookieconsent="ignore"></iframe>
				</div>
				@endif
				<div class="text-center @if(empty($content->yturl)) mt-5 @endif">
					@if (!empty($content->catalog))
					<a class="btn btn-dark mt-3" href="{{$content->catalog}}" target="blank">{{ __("product.catalog") }}</a><br>
					@endif
					@if (!empty($content->guide))
					<a class="btn btn-dark mt-3" href="{{$content->guide}}" target="blank">{{ __("product.installation_guide") }}</a><br>
					@endif
					@if (!empty($content->guarantee))
					<a class="btn btn-dark mt-3" href="{{$content->guarantee}}" target="blank">{{ __("product.guarantee_conditions") }}</a><br>
					@endif
				</div>
			</div>
			<div class="col-lg-6 d-flex align-items-center col-12 bg-black text-white mt-lg-0 mt-5" id="introduction">
				{!! $content->lead !!}
			</div>
		</div> <!--Introduction END-->
	</section>
	<section class="divider" id="{{__('navigation.characteristics_slug')}}">
		<div class="row pt-5 wrap"><!--Characteristics-->
			<div class="col-12 col-lg-6 down charPicto p-5">
				<div class="row justify-content-md-around">
					@foreach ($content->pictos as $picto)
					<div class="col-6 col-md-4 col-lg-12 my-lg-2 d-flex align-items-center gap-3">
						@include('layouts.public.pictos')
					</div>
					@endforeach
					<a class="btn btn-dark d-none d-lg-inline mt-3" target="_blank" href="./files/technicalData.pdf">{{ __("product.technical_data") }}</a>
				</div>
			</div>
			<div class="col-12 col-lg-6 up">
				<h2>{{ __('product.characteristics') }}</h2>
				{!! $content->characteristic !!}
				@if (!empty($page->carousels) && count($page->carousels)>0)
				<div id="exampleCarousel" class="carousel slide eltol">
					<div class="carousel-indicators">
						<button type="button" data-bs-target="#exampleCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
						@if (count($page->carousels)>1)
						@foreach ($page->carousels as $key=>$carousel)
						@if ($key==0)
						@continue
						@endif
						<button type="button" data-bs-target="#exampleCarousel" data-bs-slide-to="{{$key}}"></button>
						@endforeach
						@endif
					</div>
					<div class="carousel-inner">
						@foreach ($page->carousels as $key=>$carousel)
						<div class="carousel-item @if ($key==0) active @endif">
							<img src="{{ Storage::url($carousel->file) }}" class="d-block w-100 hover-shadow">
						</div>
						@endforeach
					</div>
					<button type="button" class="carousel-control-prev" data-bs-target="#exampleCarousel" data-bs-slide="prev">
						<span class="carousel-control-prev-icon" aria-hidden="true"></span>
						<span class="visually-hidden">Előző</span>
					</button>
					<button type="button" class="carousel-control-next" data-bs-target="#exampleCarousel" data-bs-slide="next">
						<span class="carousel-control-next-icon" aria-hidden="true"></span>
						<span class="visually-hidden">Következő</span>
					</button>
				</div>
				@endif
			</div>
	</section><!--Characteristics END-->
	<section class="divider" id="{{__('navigation.sizes_and_colours_slug')}}"><!--Sizes and Types-->
		@foreach ($content->categories as $category)
		<div class="row pt-5 Head">
			<h2 class="mb-0">{{$category->name}}</h2>
			<div class="sectionDesc mb-5" style="min-width:100%">
				{!! $category->subtitle !!}
			</div>
		</div>
		<div class="row">
			<span class="col-12 col-lg-6 text-left">
				{!! $category->desc !!}
			</span>
			<img src="{{Storage::url($category->image)}}" class="img col-12 col-lg-6 SaTPic">
		</div>
		<div class="row mt-5">
			@foreach ($category->products as $product)

			<div class="thumb col-6 col-md-4 col-lg-2 imgCont">
				<div class="img" data-src="{{Storage::url($product->thumbnail)}}"></div>
				<p class="thumbDesc">
					{{$product->name}}<br>
					@if (App::getLocale()=="hu")
					<i><span class="text-success">{{$product->stock}}</span></i><br>
					<i><span class="text-muted fs-small">Ár: {{$product->sqm_price}},-/m<sup>2</sup></span></i><br>
					<i><span class="text-muted fs-small">Csomag ár: {{$product->unit_price}},-</span></i>
					@endif
				</p>
			</div>
			@endforeach
		</div>
		@endforeach
	</section>
	<!--Sizes and Types END-->

	<section class="divider" id="{{__('navigation.composition_slug')}}">
		<div class="row pt-5 Head"><!--Composition-->
			<h2 class="mb-0">{{ __('product.composition') }}</h2>
		</div>
		<div class="row pt-2">
			<img class="col-12 col-lg-6" width="50%" src="{{Storage::url($content->layer_image)}}" style="mix-blend-mode: multiply;">
			<div class="col-12 col-lg-6">
				{!! $content->composition ?? "" !!}
				<div class="row justify-content-around">
					@include('layouts.public.warranty')
				</div>
			</div>
		</div>
		<div class="row pt-3 justify-content-around">
			@include('layouts.public.packaging')
		</div>
	</section><!--Composition END-->

	@if (!empty($content->accessories) && count($content->accessories) != 0)
	<section class="divider" id="{{__('navigation.accessories_slug')}}">
		<div class="row pt-5 Head"><!--Accessories-->
			<h2 class="">{{ __('product.accessories') }}</h2>
		</div>
		<div class="row justify-content-center">
			@foreach ($content->accessories as $accessory)
				<div class="col-lg-6 col-12 mb-md-5">
					<div class="row">
						<div class="col-12 col-md-6">
							<img class="float-left" src="{{ Storage::url($accessory->image) }}">
						</div>
						<div class="col-12 col-md-6">
							<div class="d-inline float-left text-left pictoText accessories">
								<h6 class="access-head">{{ $accessory->name }}</h6>
								{!! $accessory->desc !!}
							</div>
						</div>
					</div>
				</div>
			@endforeach
		</div>
	</section><!--Accessories END-->
	@endif

	@if(!empty($content->calculator) && $content->calculator==1)
	<section class="divider" id="{{__('navigation.calculator_slug')}}">
		<div class="row pt-5 Head"><!--Calculator-->
			<h2 class="mb-0">{{ __('product.calculator') }}</h2>
		</div>
		<div class="row justify-content-center">
			<p class="text-muted text-center">
				<i>
					{{ __('common.soon') }}
				</i>
			</p>
		</div>
	</section>
	@endif
	<section class="divider" id="{{__('navigation.webshop_slug')}}">
		<div class="row pt-5 Head"><!--Webshop-->
			<h2 class="mb-4">{{ __('product.webshop') }}</h2>
		</div>
		<div class="row justify-content-center">
			<div class="col-12 col-sm-6 col-md-3">
				<a href="{{ $content->webshop }}" class="btn btn-dark d-block">{{ __('product.go_to_webshop') }}</a>
			</div>
		</div>
	</section>
</div>

<!--MODALS-->
<div id="imgModal" class="picModal">
	<span class="close">&times;</span>
	<img class="picModal-content" id="img01">
</div>
<!--END MODALS-->

@endsection

@section('scripts')
<script>
	document.addEventListener("DOMContentLoaded", function() {
		const carousel = new bootstrap.Carousel('#exampleCarousel')
	})
</script>
@endsection