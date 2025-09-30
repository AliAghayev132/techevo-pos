@extends('layouts.app')

@section('title')
    Stoklar
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .cost, .barcode {
            width: 80px;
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
                <div class="col-md-10 offset-md-1">
                    <!-- Card start -->
                    <div class="card">
                        @include('includes.edit-ticket-form')
                        <div class="card-body">
                            <div class="row mb-1 float-end">
                                <form action="{{ route('receipts') }}">
                                    <input type="search" name="receipt_no" value="{{ request('receipt_no') }}" placeholder="Qəbz № ..." class="form-control" autocomplete="off" >
                                </form>
                            </div>
                            <table class="table">
                                <thead>
                                <tr>
                                    <td>#</td>
                                    <td>İşçi</td>
                                    <td>Müştəri</td>
                                    <td>Qəbz №</td>
                                    <td>Tarix</td>
                                    <td></td>
                                </tr>
                                </thead>
                                <tbody id="stocks">
                                @if($receipts->count() == 0)
                                    <tr>
                                        <td colspan="100%">Qəbz tapılmadı</td>
                                    </tr>
                                @else
                                    @foreach($receipts as $receipt)
                                        <tr>
                                            <td>{{ $loop->iteration + $receipts->firstItem() - 1 }}</td>
                                            <td>{{ $receipt->full_name }}</td>
                                            <td>{{ $receipt->customer_name ?? '- - - - - - - - - ' }}</td>
                                            <td class="model">{{ $receipt->receipt_no }}</td>
                                            <td>{{ $receipt->created_at }}</td>
                                            <td class="action ">
                                                <div class="btn-toolbar float-end">
                                                    <a href="{!! route('sale.index',['receipt_no'=>$receipt->receipt_no,'follow'=>true]) !!}" class="btn btn-primary stock-editor m-1">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                            <div class="pagination float-end">
                                {{ $receipts->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Card end -->
            </div>
        </div>
        <!-- Content wrapper scroll end -->

        @include('includes.footer')
    </div>
    <!-- Main container end -->

    </div>
    <!-- Page wrapper end -->
@endsection

@section('js')

@endsection
