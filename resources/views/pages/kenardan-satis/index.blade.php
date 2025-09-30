@extends('layouts.app')

@section('title')
    Məhsullar
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@endsection

@section('content')
    <!-- Page wrapper start -->
    <div class="page-wrapper">

        @include('includes.header')

        <!-- Main container start -->
        <div class="main-container">

            @if(auth()->user()->role_id != 3)
                @include('includes.sidebar')
            @endif

            <!-- Content wrapper scroll start -->
            <div class="content-wrapper-scroll">
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <table class="table">
                            <thead>
                            <tr>
                                <form action="" method="get">
                                    <th colspan="2">
                                        <div class="input-group">
                                            <input type="date" name="start_date" class="form-control"
                                                   value="{{ request('start_date') }}">
                                        </div>
                                    </th>
                                    <th colspan="3">
                                        <div class="input-group">
                                            <input type="date" name="end_date" class="form-control"
                                                   value="{{ request('end_date') }}">
                                            <button class="btn btn-success" type="submit">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </div>
                                    </th>
                                </form>
                            </tr>
                            <tr>
                                <th>Hesabatı yazan</th>
                                <th>İşçi</th>
                                <th>Pul (<b>interval üzrə cəm</b> : {{ $hesabat_sum }} AZN)</th>
                                <th>Təsvir</th>
                                <th>Tarix</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($hesabats as $hesabat)
                                <tr>
                                    <td>{{ $hesabat->getAccountWriter->name.' '.$hesabat->getAccountWriter->last_name }}</td>
                                    <td>{{ $hesabat->getOutSeller->name.' '.$hesabat->getOutSeller->last_name }}</td>
                                    <td>{{ $hesabat->amount }}</td>
                                    <td>{{ $hesabat->description }}</td>
                                    <td>{{ $hesabat->created_at }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $hesabats->appends(request()->query())->links('vendor.pagination.bootstrap-4') }}
                    </div>
                </div>
                @include('includes.footer')
            </div>
            <!-- Main container end -->

        </div>
        <!-- Page wrapper end -->
        @endsection

@section('js')

@endsection
