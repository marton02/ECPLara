@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>Kiegészítők</h2>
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
                <a href="{{ route('kiegeszitok.create') }}" class="main-btn primary-btn btn-hover btn-sm">
                    Új kiegészítő
                </a>
            </div>
            <div class="table-wrapper table-responsive">
                <table class="table table-stripped table-hover">
                    <thead>
                        <tr>
                            <th>
                                <h6>Név (magyarul)</h6>
                            </th>
                            <th>
                                <h6>Név (angolul)</h6>
                            </th>
                            <th class="text-center">
                                <h6>Műveletek</h6>
                            </th>
                        </tr>
                        <!-- end table row-->
                    </thead>
                    <tbody>
                        @if (count($Accessories)>0)
                            @foreach ($Accessories as $accessory)
                                <tr>
                                    <td class="text-capitalize">
                                        {{ $accessory->name_hun }}
                                    </td>
                                    <td class="text-capitalize">
                                        {{ $accessory->name_eng }}
                                    </td>
                                    <td>
                                        <div class="action justify-content-center">
                                            <a href="{{route('kiegeszitok.show',['accessory'=>$accessory])}}" class="text-primary">
                                                <i class="lni lni-pencil"></i>
                                            </a>
                                            <form action="{{route('kiegeszitok.destroy',['accessory'=>$accessory])}}" method="post">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="text-danger">
                                                    <i class="lni lni-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="text-center" colspan="3">
                                    <i>
                                        Nincsenek kiegészítők...
                                    </i>
                                </td>
                            </tr>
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