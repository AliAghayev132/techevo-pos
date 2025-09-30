@extends('layouts.app')

@section('title')
    Məhsullar
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"
          integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <link rel="stylesheet" href="{{ asset('back/css/receipt.css') }}"/>

    <style>
        .cost, .barcode {
            width: 80px;
        }

        span.select2-selection.select2-selection--single {
            height: 38px !important;
            display: block;
            width: 100%;
        }
    </style>
@endsection

@section('content')
    <!-- Page wrapper start -->
    <div class="page-wrapper mt-5 m-1">

        @if(request()->segment(4) != 'input-products')
            @include('includes.header')
        @endif

        <!-- Main container start -->
        <div class="main-container">
            @if(request()->segment(4) != 'input-products')
                @include('includes.sidebar')
            @endif

            <!-- Content wrapper scroll start -->
            <div class="content-wrapper-scroll">
                <div class="col-md-10 offset-md-1">
                    <!-- Card start -->
                    <div class="card">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-btn">
                                        <button type="button"
                                                class="btn btn-default bg-white btn-flat"
                                                data-toggle="modal"
                                                data-target="#configure_search_modal"
                                                title="Configure product search"
                                                style="border-radius: 0;border: 1px solid;"><i
                                                class="fa fa-barcode"></i></button>
                                    </div>
                                    <select name="search_product" id="search_product"
                                            class="form-control mousetrap ui-autocomplete-input">
                                        <option value=""></option>
                                        @foreach($stocks as $stock)
                                            <option
                                                value="{{ $stock->mehsulun_kodu }}">{{ $stock->model.' - '.$stock->xususiyyetler.' - '.$stock->mehsulun_kodu }}</option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>
                        </div>
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th style="width: 225px">Miqdar</th>
                                <th style="width: 64px">Firma</th>
                                <th style="width: 118px;">Ad</th>
                                <th style="width: 264px;">Maya</th>
                                <th>Barcode</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>
                                    <!-- Form group start -->
                                    <div class="m-0">
                                        <input type="number" class="form-control" min="0" id="count" autocomplete="off">
                                    </div>
                                    <!-- Form group end -->
                                </td>
                                <td>
                                    <!-- Form group start -->
                                    <div class="m-0" id="model"></div>
                                    <!-- Form group end -->
                                </td>
                                <td>
                                    <!-- Form group start -->
                                    <div class="m-0" id="xususiyyetler"></div>
                                    <!-- Form group end -->
                                </td>
                                <td>
                                    <!-- Form group start -->
                                    <div class="input-group m-0">
                                        <input type="number" class="form-control" id="maya_deyeri" step=".01" autocomplete="off">
                                        <span class="input-group-text">
                                            <i class="bi bi-currency-dollar"></i>
                                        </span>
                                    </div>
                                    <!-- Form group end -->
                                </td>
                                <td>
                                    <div class="d-inline-flex gap-3">
                                        <button class="btn btn-outline-primary product-adder">
                                            <i class="bi bi-plus m-0"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>

                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 225px"></th>
                                <th style="width: 64px"></th>
                                <th style="width: 118px;"></th>
                                <th style="width: 264px;"></th>
                                <th></th>
                            </tr>
                            <tbody id="input-products">
                            @foreach($products as $product)
                                <tr data-id="{{ $product->id }}">
                                    <td class="count" data-id="{{ $product->id }}">{{ $product->count }}</td>
                                    <td class="model" data-id="{{ $product->id }}">{{ $product->getStock ? $product->getStock->model : '' }}</td>
                                    <td class="xususiyyetler"
                                        data-id="{{ $product->id }}">{{ $product->getStock ? $product->getStock->xususiyyetler : '' }}</td>
                                    <td class="maya_deyeri"
                                        data-id="{{ $product->id }}">{{ $product->maya_deyeri }}</td>
                                    <td class="barcode" data-id="{{ $product->id }}">{{ $product->getStock ? $product->getStock->mehsulun_kodu : '' }}</td>
                                    <td class="actions" data-id="{{ $product->id }}">
                                        <form
                                            action="{{ route('input-products.destroy',['invoice_id'=>request()->segment(3),'input_product'=>$product->id]) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger show_confirm" type="submit"
                                                    onclick="remover($(this), `Silmək istədiyinizdən əminsiniz?`, `Təsdiqlə`, `Ləğv et`);">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Card end -->
            </div>
        </div>
        <!-- Content wrapper scroll end -->

        <button id="enableAudio" class="d-none">Enable Audio</button>
        <audio id="scannerBeep" src="{{ asset('back/assets/audios/scanner-beep.mp3') }}" preload="auto"></audio>

        @include('includes.footer')
    </div>
    <!-- Main container end -->

    </div>
    <!-- Page wrapper end -->
@endsection

@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"
            integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('back/js/remover.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('#search_product').select2({
                width: '100%',
                height: '30px',
            });
        });

        $(document).on('input', '#search_product', function () {
            let search_product = $(this).val().trim();
            if (search_product) {
                $('#enableAudio').click();
                $('#model').html('');
                $('#xususiyyetler').html('');
                $.ajax({
                    type: "GET",
                    url: '/admin/stocks/' + search_product,
                    success: function (response) {
                        $('#model').html(response.model);
                        $('#xususiyyetler').html(response.xususiyyetler);
                    }
                });
            }
        });

        $(document).ready(function () {
            $('.product-adder').click(function () {
                let search_product = $('#search_product').val();
                let count = $('#count').val();
                let maya_deyeri = $('#maya_deyeri').val();
                let invoice_id = '{!! request()->segment(3) !!}';

                $.ajax({
                    type: 'POST',
                    data: {
                        search_product,
                        count,
                        maya_deyeri,
                        invoice_id
                    },
                    url: '{!! route('input-products.store',['invoice_id'=>request()->segment(3)]) !!}',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.update == 'false') {
                            let url = '/admin/invoices/{!! request()->segment(3) !!}/input-products/' + response.product.id;
                            $('tbody#input-products').prepend(`
                                <tr data-id="` + response.product.id + `">
                                    <td class="count" data-id="` + response.product.id + `">` + response.product.count + `</td>
                                    <td class="model" data-id="` + response.product.id + `">` + response.product.get_stock.model + `</td>
                                    <td class="xususiyyetler" data-id="` + response.product.id + `">` + response.product.get_stock.xususiyyetler + `</td>
                                    <td class="maya_deyeri" data-id="` + response.product.id + `">` + response.product.maya_deyeri + `</td>
                                    <td class="barcode" data-id="` + response.product.id + `">` + response.product.get_stock.mehsulun_kodu + `</td>
                                    <td class="actions" data-id="` + response.product.id + `">
                                        <form
                                            action="` + url + `"
                                            method="POST">
                                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger show_confirm" type="submit"
                                    onclick="remover($(this), 'Silmək istədiyinizdən əminsiniz?', 'Təsdiqlə', 'Ləğv et');">
                                    <i class="fa fa-times"></i>
                            </button>
                        </form>
                    </td>
                </tr>
`);
                        } else {
                            $('td.count[data-id="' + response.product.id + '"]').html(response.product.count);
                            $('td.maya_deyeri[data-id="' + response.product.id + '"]').html(response.product.maya_deyeri);
                        }

                        $('#search_product').val('');
                        $('#count').val('');
                        $('#maya_deyeri').val('');
                        $('#model').html('');
                        $('#xususiyyetler').html('');

                        toastr.success('Yadda saxlanıldı');
                    },
                    error: function (myErrors) {
                        $.each(myErrors.responseJSON.errors, function (key, value) {
                            toastr.error(value);
                        })
                    }
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            const enableAudioButton = document.getElementById('enableAudio');
            const scannerBeep = document.getElementById('scannerBeep');

            enableAudioButton.addEventListener('click', function () {
                scannerBeep.play();
            });

            function playBeep() {
                scannerBeep.currentTime = 0;
                scannerBeep.play();
            }
        });
    </script>
@endsection
