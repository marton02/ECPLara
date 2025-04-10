@extends('layouts.public.main')

@section('heroImage')
{{ Storage::url($page->thumbnail) }}
@endsection

@section('heroText')
{{ $page->name }}
@endsection

@php
$card = 1;
@endphp

@section('content')

<div data-bs-spy="scroll" data-bs-target="#navbar" data-bs-smooth-scroll="true">

    <div class="container">

        <div class="divider" id="{{__('navigation.wall_coverings_slug')}}"></div>
        @foreach ($content->fal as $key=>$subPage)
        @if ($card%2!=0)
        <div class="row pt-5 wrap">
            <div class="col-12 col-lg-6 up p-0">
                <a href="{{url($subPage->slug)}}">
                    {{-- <img src="{{ Storage::url($subPage->home_thumbnail) }}" alt="{{$subPage->name}}" class="img-fluid"> --}}
                    <div style="background-image: url('{{ Storage::url($subPage->home_thumbnail) }}'); background-size: cover; background-position: center; height: 100%; width: 100%;"></div>
                </a>
            </div>
            <div class="col-12 col-lg-6 charPicto p-5 down">
                <div class="row justify-content-md-around text-left p-5 p-lg-0">
                    <h3 class="text-center mb-3">{{$subPage->name}}</h3>
                    <p class="text-justify">
                        {!! ((object)json_decode($subPage->content,true))->lead !!}
                    </p>
                    <a class="btn btn-outline-dark mt-3" href="{{url($subPage->slug)}}">{{ __('common.find_out_more') }}</a>
                </div>
            </div>
        </div>
        @else
        <div class="row pt-5 wrap">
            <div class="col-12 col-lg-6 charPicto p-5 down">
                <div class="row justify-content-md-around text-left p-5 p-lg-0">
                    <h3 class="text-center">{{$subPage->name}}</h3>
                    <p class="text-justify">
                        {!! ((object)json_decode($subPage->content,true))->lead !!}
                    </p>
                    <a class="btn btn-outline-dark mt-3" href="{{url($subPage->slug)}}">{{ __('common.find_out_more') }}</a>
                </div>
            </div>
            <div class="col-12 col-lg-6 up p-0">
                <a href="{{url($subPage->slug)}}">
                    {{-- <img src="{{ Storage::url($subPage->home_thumbnail) }}" alt="{{$subPage->name}}" class="img-fluid"> --}}
                    <div style="background-image: url('{{ Storage::url($subPage->home_thumbnail) }}'); background-size: cover; background-position: center; height: 100%; width: 100%;"></div>
                </a>
            </div>
        </div>
        @endif

        @php
        $card++;
        @endphp
        @endforeach

        <div class="divider" id="{{__('navigation.floor_coverings_slug')}}"></div>
        @foreach ($content->padlo as $key=>$subPage)
        @if ($card%2!=0)
        <div class="row pt-5 wrap">
            <div class="col-12 col-lg-6 up p-0">
                <a href="{{url($subPage->slug)}}">
                    {{-- <img src="{{ Storage::url($subPage->home_thumbnail) }}" alt="{{$subPage->name}}" class="img-fluid"> --}}
                    <div style="background-image: url('{{ Storage::url($subPage->home_thumbnail) }}'); background-size: cover; background-position: center; height: 100%; width: 100%;"></div>
                </a>
            </div>
            <div class="col-12 col-lg-6 charPicto p-5 down">
                <div class="row justify-content-md-around text-left p-5 p-lg-0">
                    <h3 class="text-center mb-3">{{$subPage->name}}</h3>
                    <p class="text-justify">
                        {!! ((object)json_decode($subPage->content,true))->lead ?? "" !!}
                    </p>
                    <a class="btn btn-outline-dark mt-3" href="{{url($subPage->slug)}}">{{ __('common.find_out_more') }}</a>
                </div>
            </div>
        </div>
        @else
        <div class="row pt-5 wrap">
            <div class="col-12 col-lg-6 charPicto p-5 down">
                <div class="row justify-content-md-around text-left p-5 p-lg-0">
                    <h3 class="text-center">{{$subPage->name}}</h3>
                    <p class="text-justify">
                        {!! ((object)json_decode($subPage->content,true))->lead ?? "" !!}
                    </p>
                    <a class="btn btn-outline-dark mt-3" href="{{url($subPage->slug)}}">{{ __('common.find_out_more') }}</a>
                </div>
            </div>
            <div class="col-12 col-lg-6 up p-0">
                <a href="{{url($subPage->slug)}}">
                    {{-- <img src="{{ Storage::url($subPage->home_thumbnail) }}" alt="{{$subPage->name}}" class="img-fluid"> --}}
                    <div style="background-image: url('{{ Storage::url($subPage->home_thumbnail) }}'); background-size: cover; background-position: center; height: 100%; width: 100%;"></div>
                </a>
            </div>
        </div>
        @endif

        @php
        $card++;
        @endphp
        @endforeach
    </div>
</div>
@endsection