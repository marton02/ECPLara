@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>Kategóriák</h2>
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
                <a href="{{ route('kategoriak.create') }}" class="main-btn primary-btn btn-hover btn-sm">
                    Új kategória
                </a>
            </div>
            <div class="table-wrapper table-responsive">
                <table class="table table-stripped table-hover">
                    <thead>
                        <tr>
                            <th>
                                <h6>Név (magyar / angol)</h6>
                            </th>
                            <th class="text-center">
                                <h6>Termékek száma</h6>
                            </th>
                            <th class="text-center">
                                <h6>Műveletek</h6>
                            </th>
                        </tr>
                        <!-- end table row-->
                    </thead>
                    <tbody>
                        @if (count($ProductGroups)>0)
                            @foreach ($ProductGroups as $productGroup)
                                <tr>
                                    <td class="text-capitalize">
                                        {{ $productGroup->name_hun }} / {{ $productGroup->name_eng }}
                                    </td>
                                    <td class="text-center">
                                        {{ count($productGroup->products) }} db
                                    </td>
                                    <td>
                                        <div class="action justify-content-center">
                                            <a href="{{route('kategoriak.show',['productGroup'=>$productGroup])}}" class="text-primary">
                                                <i class="lni lni-pencil"></i>
                                            </a>
                                            <form action="{{route('kategoriak.destroy',['productGroup'=>$productGroup])}}" method="post">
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