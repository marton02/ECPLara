@extends('layouts.public.main')

@section('heroImage')
{{ Storage::url($page->thumbnail) }}
@endsection

@section('heroText')
{{ $page->name }}
@endsection

@section('content')
<div data-bs-spy="scroll" data-bs-target="#navbar" data-bs-smooth-scroll="true" >


	<section id="intro">
		<div class="row justify-content-around mx-0"><!--Introduction-->
			<div class="col-12 bg-black text-white mt-lg-0" id="introduction">
				<div class="container">
					{!! $content->lead !!}
				</div>
			</div>
		</div> <!--Introduction END-->
		@if (!empty($content->yturl))
			<div class="container">
				<div class="row justify-content-center mx-0 px-0">
					<div class="col-12 mx-0 px-0">
						<div class="embed-responsive embed-responsive-16by9 mx-auto">
							<iframe width="560" height="700" src="https://www.youtube-nocookie.com/embed/{{$content->yturl}}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen data-cookieconsent="ignore" style="width: 100% !important;"></iframe>
						</div>
					</div>
				</div>
			</div>
		@endif
		<div class="container">
			<div class="row justify-content-around mt-3">
				@if (!empty($content->catalog))
				<div class="col-auto text-center">
					<a class="btn btn-dark mt-3" href="{{$content->catalog}}" target="blank">{{ __("product.catalog") }}</a>
				</div>
				@endif
				@if (!empty($content->guide))
				<div class="col-auto text-center">
					<a class="btn btn-dark mt-3" href="{{$content->guide}}" target="blank">{{ __("product.installation_guide") }}</a>
				</div>
				@endif
				@if (!empty($content->guarantee))
				<div class="col-auto text-center">
					<a class="btn btn-dark mt-3" href="{{$content->guarantee}}" target="blank">{{ __("product.guarantee_conditions") }}</a>
				</div>
				@endif
			</div>
		</div>
	</section>
	
	<div class="container">
		<section class="divider" id="{{__('navigation.characteristics_slug')}}">
			<div class="row pt-5 wrap"><!--Characteristics-->
				@if (!empty($content->pictos) || !empty($content->technical))
					<div class="col-12 col-lg-6 down charPicto p-5">
						<div class="row justify-content-md-around">
							@if (!empty($content->pictos))
								@foreach ($content->pictos as $picto)
								<div class="col-12 my-2 mt-md-1 col-lg-12 my-lg-2 d-flex align-items-center gap-3">
									@include('layouts.public.pictos')
								</div>
								@endforeach
							@endif
							@if (!empty($content->technical))
								<a class="btn btn-dark d-none d-lg-inline mt-3" target="_blank" href="{{$content->technical}}">{{ __("product.technical_data") }}</a>
							@endif
						</div>
					</div>
					<div class="col-12 col-lg-6 up">
				@else
					<div class="col-12">
				@endif
				@if (!empty($content->characteristic))
					<h2>{{ __('product.characteristics') }}</h2>
				@endif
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
					<span class="col-12 col-lg-6">
					<img src="{{Storage::url($category->image)}}" class="img-fluid" alt="{{$category->name}}">
					</span>
				</div>
				<div class="row mt-5">
					@foreach ($category->products as $product)

						<div class=" col-12 imgCont mb-3">
							<div class="img" data-src="{{Storage::url($product->thumbnail)}}">
							</div>
							<p class="thumbDesc">
								@if ($product->on_sale == 1)
									<span class="text-danger">{{ __('product.sale') }}</span> -
								@endif
								{{$product->name}}<br>
								@if ($product->discontinued == 1)
									<span class="text-danger">{{ __('product.last_pieces') }}</span><br>
								@endif
								<i><span class="text-success">
									{{__($product->stock)}}
								</span></i><br>
								<i><span class="text-muted fs-small">
									{{ __('product.price') }}:
									@if (App::getLocale() == "en")
										&#163;
									@endif
									{{$product->sqm_price}}
									@if (App::getLocale() == "hu")
										Ft
									@endif
									/m<sup>2</sup>
								</span></i><br>
								<i><span class="text-muted fs-small">
									{{ __('product.package_price') }}:
									@if (App::getLocale() == "en")
										&#163;
									@endif
									{{$product->unit_price}}
									@if (App::getLocale() == "hu")
										Ft
									@endif
								</span></i>
							</p>
						</div>
					@endforeach
				</div>
			@endforeach
		</section>
		<!--Sizes and Types END-->

		<section class="divider" id="{{__('navigation.composition_slug')}}">
			@if (!empty($content->composition) || !empty($content->layer_image))
				<div class="row pt-5 Head"><!--Composition-->
					<h2 class="mb-0">{{ __('product.composition') }}</h2>
				</div>
				<div class="row pt-2">
					@if (!empty($content->layer_image))
						<img class="col-12 col-lg-6" width="50%" src="{{Storage::url($content->layer_image)}}" style="mix-blend-mode: multiply;">
						<div class="col-12 col-lg-6">
					@else
						<div class="col-12">
					@endif
						{!! $content->composition ?? "" !!}
						<div class="row justify-content-around">
							@include('layouts.public.warranty')
						</div>
					</div>
				</div>
				<div class="row pt-3 justify-content-around">
					@include('layouts.public.packaging')
				</div>
			@endif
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
					<a href="{{ $content->webshop }}" class="btn btn-dark d-block" target="_blank">{{ __('product.go_to_webshop') }}</a>
				</div>
			</div>
		</section>
		<section class="divider" id="{{__('navigation.contact_slug')}}">
			<div class="row pt-5 Head"><!--Webshop-->
				<h2 class="mb-4">{{ __('product.contact') }}</h2>
			</div>

			<div class="row">
				<div class="col-12 col-lg-6 down mt-lg-0 mt-5 text-end">
					<h4>
						<i class="material-icons">business</i>
						{{ __('contact.registered_office_address') }}
					</h4>
					<p>
						{{ $location }}
					</p>
					<h4 class="mt-3">
						<i class="material-icons">call</i>
						{{__('contact.phone')}}
					</h4>
					{!! implode("<br />",explode(', ',$phone)) !!}
					<h4 class="mt-3">
						<i class="material-icons">email</i>
						{{__('contact.email')}}
					</h4>
					<p>
						{{ $email }}
					</p>
					@if (!empty($opening))
					<h4 class="mt-3">
						<i class="material-icons">calendar_today</i>
						{{__('contact.opening')}}
					</h4>
					{!! $opening !!}
					@endif
				</div>
				<div class="col-12 col-lg-6 up">
					@if (!empty($errors) && count($errors) > 0)
						<div class="alert alert-danger px-5" role="alert">
							<ul>
								{!! implode('', $errors->all('<li>:message</li>')) !!}
							</ul>
						</div>
					@endif
					<form method="POST" action="{{ route('public.sendemail') }}">
						<div class="input-group mb-2">
							<span class="input-group-text required" id="name">{{__('contact.name')}}</span>
							<input type="text" class="form-control" name="name" required aria-label="Default" aria-describedby="name" value="{{ old('name') }}" required>
						</div>
						<div class="input-group mb-2">
							<span class="input-group-text required" id="email">{{__('contact.email')}}</span>
							<input type="email" class="form-control" name="email" required aria-label="Default" aria-describedby="email" value="{{ old('email') }}" required>
						</div>
						<div class="input-group mb-2">
							<span class="input-group-text" id="phone">{{__('contact.phone')}}</span>
							<input type="phone" class="form-control" name="phone" aria-label="Default" aria-describedby="phone" value="{{ old('phone') }}">
						</div>
						<div class="input-group mb-2">
							<span class="input-group-text required" id="subject">{{__('contact.subject')}}</span>
							<input type="text" class="form-control" name="subject" required aria-label="Default" aria-describedby="subject" value="{{ old('subject') }}" required>
						</div>
						<div class="input-group mb-2">
							<span class="input-group-text required" id="message">{{__('contact.message')}}</span>
							<textarea class="form-control" aria-label="Default" name="message" required aria-describedby="message" required>{{ old('message') }}</textarea>
						</div>
						@if (!empty(config('services.recaptcha.key')))
							<div class="g-recaptcha mb-2" data-sitekey="{{ config('services.recaptcha.key') }}"></div>
						@endif
						<input type="submit" class="btn btn-dark float-right" value="{{__('contact.send')}}">
						@csrf
					</form>
				</div>
			</div>
		</section>
	</div>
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
	@if (!empty($page->carousels) && count($page->carousels)>0)
		document.addEventListener("DOMContentLoaded", function() {
			const carousel = new bootstrap.Carousel('#exampleCarousel')
		})
	@endif
</script>
@endsection