@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>Oldalak</h2>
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
                <a href="{{ route('oldalak.create') }}" class="main-btn primary-btn btn-hover btn-sm">
                    Új oldal
                </a>
            </div>
            <div class="table-wrapper table-responsive">
                <table class="table clients-table">
                    <thead>
                        <tr>
                            <th>
                                <h6>Név</h6>
                            </th>
                            <th>
                                <h6>Nyelv</h6>
                            </th>
                            <th>
                                <h6>URL</h6>
                            </th>
                            <th>
                                <h6>Védett?</h6>
                            </th>
                            <th class="text-center">
                                <h6>Action</h6>
                            </th>
                        </tr>
                        <!-- end table row-->
                    </thead>
                    <tbody>
                        @if (count($Pages)>0)
                            @foreach ($Pages as $page)
                                <tr>
                                    <td class="min-width">
                                        <p>{{$page->name}}</p>
                                    </td>
                                    <td class="min-width">
                                        <p>{{$page->language == "hun" ? "Magyar" : "Angol"}}</p>
                                    </td>
                                    <td class="min-width">
                                        <p><a href="{{url($page->slug)}}" target="_blank">{{url($page->slug)}}</a></p>
                                    </td>
                                    <td>
                                        @if ($page->is_protected)
                                            <span class="status-btn success-btn">Igen</span>
                                        @else
                                            <span class="status-btn danger-btn">Nem</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action justify-content-center">
                                            <a href="{{route('oldalak.show',['page'=>$page])}}" class="text-primary">
                                                <i class="lni lni-pencil"></i>
                                            </a>
                                            @if (!$page->is_protected)
                                                <form action="{{ route('oldalak.destroy',['page'=>$page]) }}" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-danger">
                                                        <i class="lni lni-trash-can"></i>
                                                    </button>
                                                </form>
                                            @endif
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