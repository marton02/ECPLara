@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>Termékek</h2>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->

<div class="row">
    <div class="col-lg-12">
        <div class="card-style clients-table-card mb-30">
            <div class="title d-flex justify-content-end align-items-center text-white mb-4">
                <a href="{{ route('termekek.create') }}" class="main-btn primary-btn btn-hover btn-sm">
                    Új termék
                </a>
            </div>
            <div class="table-wrapper table-responsive">
                <table class="table table-stripped table-hover">
                    <thead>
                        <tr>
                            <th class="col-1 text-center">
                                <h6>Kép</h6>
                            </th>
                            <th>
                                <h6>Név</h6>
                            </th>
                            <th class="text-center">
                                <h6>Magyar</h6>
                            </th>
                            <th class="text-center">
                                <h6>Angol</h6>
                            </th>
                            <th class="text-center">
                                <h6>Akció</h6>
                            </th>
                            <th class="text-center">
                                <h6>Kifutó</h6>
                            </th>
                            <th class="text-center">
                                <h6>Műveletek</h6>
                            </th>
                        </tr>
                        <!-- end table row-->
                    </thead>
                    <tbody>
                        @if (count($Products)>0)
                            @foreach ($Products as $product)
                                <tr>
                                    <td class="">
                                        <div class="product-image mx-auto">
                                            <img src="{{Storage::url($product->thumbnail)}}" alt="">
                                        </div>
                                    </td>
                                    <td class="text-capitalize">
                                        {{ $product->name_hun }} / {{ $product->name_eng }}
                                    </td>
                                    <td >
                                        @if ($product->visible_hun)
                                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="green" class="mx-auto">
                                                <title>checkbox-marked</title>
                                                <path d="M10,17L5,12L6.41,10.58L10,14.17L17.59,6.58L19,8M19,3H5C3.89,3 3,3.89 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5C21,3.89 20.1,3 19,3Z" />
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="darkred" width="25" height="25" class="mx-auto">
                                                <title>close-box</title>
                                                <path d="M19,3H16.3H7.7H5A2,2 0 0,0 3,5V7.7V16.4V19A2,2 0 0,0 5,21H7.7H16.4H19A2,2 0 0,0 21,19V16.3V7.7V5A2,2 0 0,0 19,3M15.6,17L12,13.4L8.4,17L7,15.6L10.6,12L7,8.4L8.4,7L12,10.6L15.6,7L17,8.4L13.4,12L17,15.6L15.6,17Z" />
                                            </svg>
                                        @endif
                                    </td>
                                    <td >
                                        @if ($product->visible_eng)
                                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="green" class="mx-auto">
                                                <title>checkbox-marked</title>
                                                <path d="M10,17L5,12L6.41,10.58L10,14.17L17.59,6.58L19,8M19,3H5C3.89,3 3,3.89 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5C21,3.89 20.1,3 19,3Z" />
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="darkred" width="25" height="25" class="mx-auto">
                                                <title>close-box</title>
                                                <path d="M19,3H16.3H7.7H5A2,2 0 0,0 3,5V7.7V16.4V19A2,2 0 0,0 5,21H7.7H16.4H19A2,2 0 0,0 21,19V16.3V7.7V5A2,2 0 0,0 19,3M15.6,17L12,13.4L8.4,17L7,15.6L10.6,12L7,8.4L8.4,7L12,10.6L15.6,7L17,8.4L13.4,12L17,15.6L15.6,17Z" />
                                            </svg>
                                        @endif
                                    </td>
                                    <td >
                                        @if ($product->on_sale)
                                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="green" class="mx-auto">
                                                <title>checkbox-marked</title>
                                                <path d="M10,17L5,12L6.41,10.58L10,14.17L17.59,6.58L19,8M19,3H5C3.89,3 3,3.89 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5C21,3.89 20.1,3 19,3Z" />
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="darkred" width="25" height="25" class="mx-auto">
                                                <title>close-box</title>
                                                <path d="M19,3H16.3H7.7H5A2,2 0 0,0 3,5V7.7V16.4V19A2,2 0 0,0 5,21H7.7H16.4H19A2,2 0 0,0 21,19V16.3V7.7V5A2,2 0 0,0 19,3M15.6,17L12,13.4L8.4,17L7,15.6L10.6,12L7,8.4L8.4,7L12,10.6L15.6,7L17,8.4L13.4,12L17,15.6L15.6,17Z" />
                                            </svg>
                                        @endif
                                    </td>
                                    <td >
                                        @if ($product->discontinued)
                                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="green" class="mx-auto">
                                                <title>checkbox-marked</title>
                                                <path d="M10,17L5,12L6.41,10.58L10,14.17L17.59,6.58L19,8M19,3H5C3.89,3 3,3.89 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5C21,3.89 20.1,3 19,3Z" />
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="darkred" width="25" height="25" class="mx-auto">
                                                <title>close-box</title>
                                                <path d="M19,3H16.3H7.7H5A2,2 0 0,0 3,5V7.7V16.4V19A2,2 0 0,0 5,21H7.7H16.4H19A2,2 0 0,0 21,19V16.3V7.7V5A2,2 0 0,0 19,3M15.6,17L12,13.4L8.4,17L7,15.6L10.6,12L7,8.4L8.4,7L12,10.6L15.6,7L17,8.4L13.4,12L17,15.6L15.6,17Z" />
                                            </svg>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action justify-content-center">
                                            <a href="{{route('termekek.show',['product'=>$product])}}" class="text-primary">
                                                <i class="lni lni-pencil"></i>
                                            </a>
                                            <form action="{{route('termekek.archive',['product'=>$product])}}" method="post">
                                                @csrf
                                                @method('delete')
                                                <button class="text-danger">
                                                    <i class="lni lni-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else

                        @endif
                    </tbody>
                </table>
                <!-- end table -->
            </div>
        </div>
        <!-- end card -->
    </div>
    <!-- end col -->
</div>
@endsection