@extends('layouts.public.main')

@section('heroImage')
{{ Storage::url($page->thumbnail) }}
@endsection

@section('heroText')
{{ $page->name }}
@endsection

@section('content')

<div class="row justify-content-around"><!--Introduction-->
					<div class="col-12 col-lg-6">
						@if (!empty($content->yturl))
							<div class="embed-responsive embed-responsive-16by9">
								<iframe width="560" height="315" src="https://www.youtube-nocookie.com/embed/{{$content->yturl}}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen data-cookieconsent="ignore"></iframe>
							</div>
						@endif
						<div class="text-center @if(empty($content->yturl)) mt-5 @endif">
                            @if (!empty($content->catalog))
						        <a class="btn btn-dark mt-3" href="{{$content->catalog}}" target="blank">Katalógus</a><br>
                            @endif
                            @if (!empty($content->guide))
						        <a class="btn btn-dark mt-3" href="{{$content->guide}}" target="blank">Felhelyezési útmutató</a><br>
                            @endif
                            @if (!empty($content->guarantee))
						        <a class="btn btn-dark mt-3" href="{{$content->guarantee}}" target="blank">Garancia feltételei</a><br>
                            @endif
						</div>
					</div>
					<div class="col-lg-6 d-flex align-items-center col-12 bg-black text-white mt-lg-0 mt-5" id="introduction">
						{!! $content->lead !!}
					</div>
				</div> <!--Introduction END-->
				<div class="divider" id="termekjellemzok"></div>
				<div class="row pt-5 wrap"><!--Characteristics-->
					<div class="col-12 col-lg-6 down charPicto p-5">
						<div class="row justify-content-md-around">
							@foreach ($content->pictos as $picto)
								<div class="col-6 col-md-4 col-lg-12 my-lg-2 d-flex align-items-center gap-3">
									@include('layouts.public.pictos')
								</div>
							@endforeach
							<a class="btn btn-dark d-none d-lg-inline mt-3" target="_blank" href="./files/technicalData.pdf">Műszaki adatok</a>
						</div>
					</div>
					<div class="col-12 col-lg-6 up">
						<h2>Termékjellemzők</h2>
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
											<img src="{{ Storage::url($carousel->file) }}"class="d-block w-100 hover-shadow">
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
				</div><!--Characteristics END-->
				<div class="divider" id="meretekesmintak"></div><!--Sizes and Types-->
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
				<!--Sizes and Types END-->

				<div class="divider" id="osszetetel"></div>
				<div class="row pt-5 Head"><!--Composition-->
					<h2 class="mb-0">Összetétel</h2>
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
					<div class="col-6 col-md-4 stacks">
						<h5 class="stacks-head">Easy Cover Pro XL</h5>
						<img src="./img/icons/stack-6.png">
						<p class="thumbDesc descrip">6 csempe dobozonként</p>
					</div>
					<div class="col-6 col-md-4 stacks">
						<h5 class="stacks-head">Easy Cover Pro Tile</h5>
						<img src="./img/icons/stack-10.png">
						<p class="thumbDesc descrip">10 csempe dobozonként</p>
					</div>
					<div class="col-6 col-md-4 stacks">
						<h5 class="stacks-head">Easy Cover Pro Plank</h5>
						<img src="./img/icons/stack-10.png">
						<p class="thumbDesc descrip">10 csempe dobozonként</p>
					</div>
				</div><!--Composition END-->

				<div class="divider" id="kiegeszitok"></div>
				<div class="row pt-5 Head"><!--Accessories-->
					<h2 class="">Kiegészítők</h2>
				</div>
				<div class="row justify-content-center">
					<div class="col-lg-6 col-12 mb-md-5">
						<img class="float-left" src="./img/icons/angle-15x15.png">
						<div class="d-inline float-left text-left pictoText accessories">
							<h6 class="access-head">Multifunkcionális sarok profil</h6>
							<ul>
								<li>
									PVC-vel borított alumíniumból
								</li>
								<li>
									100% nedvesség álló
								</li>
							</ul>
							<p>Méret: 15x15x2700mm</p>
							<p><u><b>Ár:</b> 6.600,-/szál</u></p>
						</div>
					</div>
					<div class="col-lg-6 col-12 mb-md-5">
						<img class="float-left" src="./img/icons/angle-8x20.png">
						<div class="d-inline float-left text-left pictoText accessories">
							<h6 class="access-head">Végzáró profil</h6>
							<ul>
								<li>
									PVC-vel borított alumíniumból
								</li>
								<li>
									100% nedvesség álló
								</li>
							</ul>
							<p>Méret: 8x20x2000mm</p>
							<p><u><b>Ár:</b> 4.400,-/szál</u></p>
						</div>
					</div>
					<div class="col-lg-6 col-12 mt-lg-2">
						<img class="float-left" width="77px" src="./img/icons/silicone.jpg">
						<div class="d-inline float-left text-left pictoText accessories">
							<h6 class="access-head">V-Line szilikon</h6>
							<ul>
								<li>
									Építőragasztó, ideális nedves felületekre
								</li>
								<li>
									Extra erős, gyorsan szárad
								</li>
								<li>
									Optimális munkateljesítmény
								</li>
							</ul>
							<p>Kapacitás: 290 ml</p>
							<p>Kiadósság: 3 - 4 m<sup>2</sup>/tubus</p>
							<p>Szín: szürke</p>
							<p><u><b>Ár:</b> 3.200,-/db</u></p>
						</div>
					</div>
					<div class="col-lg-6 col-12 mt-lg-2">
						<img class="float-left" width="117.75px" src="./img/icons/primer.jpg">
						<div class="d-inline float-left text-left pictoText accessories">
							<h6 class="access-head">V-line Alapozó</h6>
							<ul>
								<li>
									Speciális alapozó padlókhoz és falakhoz az optimális tapadás biztosítására
								</li>
							</ul>
							<p>Kapacitás: 850 ml</p>
							<p>Kiadósság: Kb. 10 m<sup>2</sup></p>
							<p><u><b>Ár:</b> 3.850,-/db</u></p>
						</div>
					</div>
				</div><!--Accessories END-->

				<!--MODALS-->
				<div id="imgModal" class="picModal">
					<span class="close">&times;</span>
					<img class="picModal-content" id="img01">
				</div>
				<!--END MODALS-->

@endsection

@section('scripts')
	<script>
		document.addEventListener("DOMContentLoaded", function (){
			const carousel = new bootstrap.Carousel('#exampleCarousel')
		})
	</script>
@endsection