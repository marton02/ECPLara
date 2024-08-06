@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>Letölthető tartalmak</h2>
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
                <a href="{{ route('letolthetotartalmak.create') }}" class="main-btn primary-btn btn-hover btn-sm">
                    Új letölthető tartalom
                </a>
            </div>
            <div class="table-wrapper table-responsive">
                <table class="table table-stripped table-hover">
                    <thead>
                        <tr>
                            <th>
                                <h6>Név</h6>
                            </th>
                            <th>
                                <h6>URL</h6>
                            </th>
                            <th class="text-center">
                                <h6>Műveletek</h6>
                            </th>
                        </tr>
                        <!-- end table row-->
                    </thead>
                    <tbody>
                        @if (count($Downloadables)>0)
                            @foreach ($Downloadables as $downloadable)
                                <tr>
                                    <td class="">
                                        {{ $downloadable->name }}
                                    </td>
                                    <td class="">
                                        {{ url('files/'.$downloadable->slug) }}
                                    </td>
                                    <td>
                                        <div class="action justify-content-center">
                                            <a href="{{route('letolthetotartalmak.show',['downloader'=>$downloadable])}}" class="text-primary">
                                                <i class="lni lni-pencil"></i>
                                            </a>
                                            <form action="{{route('termekek.archive',['product'=>$downloadable])}}" method="post">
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