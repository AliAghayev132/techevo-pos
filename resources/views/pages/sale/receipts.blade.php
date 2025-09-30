@extends('layouts.app')

@section('title')
    Məhsullar
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('back/css/receipt.css') }}"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .cost, .barcode {
            width: 80px;
        }
    </style>

    <style type="text/css" media="print">
        @page {
            size: auto;
            margin: 0;
        }
    </style>
@endsection

@section('content')
    <!-- Page wrapper start -->
    <div class="page-wrapper">

        @include('includes.header')

        <!-- Main container start -->
        <div class="main-container">

            @include('includes.sidebar')

            <!-- Content wrapper scroll start -->
            <div class="content-wrapper-scroll">
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <!-- Card start -->
                        <div class="card">
                            <div class="card-body">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <td colspan="100%">{!! 'Model : '.$stock->model . '<br> Xüsusiyyətlər : '.$stock->xususiyyetler !!}</td>
                                    </tr>
                                    <tr>
                                        <th>İşçi</th>
                                        <th>Qəbz nömrəsi</th>
                                        <td>Tarix</td>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($sales as $sale)
                                        <tr>
                                            <td>{{ $sale->getWorker->name.' '.$sale->getWorker->last_name }}</td>
                                            <td>{{ $sale->receipt_no }}</td>
                                            <td>{{ \Carbon\Carbon::parse($sale->created_at)->format('d-m-Y H:i:s') }}</td>
                                            <td width="100">
                                                <a href="javascript:void(0)"
                                                   onclick="openCenteredWindow('{!! route('sale.index',['receipt_no'=>$sale->receipt_no,'follow'=>true]) !!}','{!! $sale->receipt_no !!}',900,900)"
                                                   class="btn btn-primary"><i class="fa fa-eye"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <div class="pagination float-end">
                                    {{ $sales->appends(['stock_id' => request('stock_id')])->links('pagination::bootstrap-4') }}
                                </div>
                            </div>
                            <!-- Card end -->
                        </div>
                    </div>
                    <!-- Content wrapper scroll end -->
                </div>

                @include('includes.footer')
            </div>
            <!-- Main container end -->

        </div>
        <!-- Page wrapper end -->
        @endsection

        @section('js')
            <script src="{{ asset('back/js/open-center-window.js') }}"></script>
@endsection
