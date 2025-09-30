@extends('layouts.app')

@section('title')
    Stoklar
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .cost {
            width: 80px;
        }

        .barcode {
            width: 200px;
        }

        .btn-toolbar {
            flex-wrap: inherit;
        }

        .select2-container {
            z-index: 99999;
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
                <div class="col-md-12">
                    <!-- Card start -->
                    <div class="card">
                        @include('includes.edit-ticket-form')
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th></th>
                                    <th>
                                        <input type="text" class="form-control" placeholder="Model" id="model">
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" placeholder="Xüsusiyyətlər"
                                               id="xususiyyetler">
                                    </th>
                                    <th>
                                        <input type="text" class="form-control cost" placeholder="Nağd" id="nagd">
                                    </th>
                                    <th>
                                        <input type="text" class="form-control cost" placeholder="Birkart" id="birkart">
                                    </th>
                                    <th>
                                        <input type="text" class="form-control barcode" placeholder="Barcode"
                                               id="barcode">
                                    </th>
                                    <th>
                                        <button class="btn btn-primary" id="saveStock"><i class="fa fa-save"></i>
                                        </button>
                                    </th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th>Kateqoriya</th>
                                    <th>Model</th>
                                    <th>Xüsusiyyətlər</th>
                                    <th>Nağd</th>
                                    <th>Birkart</th>
                                    <th>Barcode</th>
                                    <th>Say</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody id="stocks">
                                @foreach($stocks as $stock)
                                    <tr>
                                        <td class="" data-id="{{ $stock->id }}">
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                    data-bs-target="#exampleModalCenter"
                                                    onclick="$('#modal_stock_id').val($(this).attr('data-id'));"
                                                    data-id="{{ $stock->id }}">
                                                <span class="categoryShower" data-id="{{ $stock->id }}">{{ $stock->getCategory ? $stock->getCategory->name : 'Kateqoriya' }}</span> <i class="fa fa-save"></i>
                                            </button>
                                        </td>
                                        <td class="model" data-id="{{ $stock->id }}">{{ $stock->model }}</td>
                                        <td class="xususiyyetler"
                                            data-id="{{ $stock->id }}">{{ $stock->xususiyyetler }}</td>
                                        <td class="nagd" data-id="{{ $stock->id }}">{{ $stock->nagd }}</td>
                                        <td class="birkart" data-id="{{ $stock->id }}">{{ $stock->birkart }}</td>
                                        <td class="mehsulun_kodu"
                                            data-id="{{ $stock->id }}">{{ $stock->mehsulun_kodu }}</td>
                                        <td class="count" data-id="{{ $stock->id }}">{{ $stock->say }}</td>
                                        <td class="action" data-id="{{ $stock->id }}">
                                            <div class="btn-toolbar">
                                                <button class="btn btn-primary stock-editor m-1"
                                                        onclick="$('#editStockFormButtonShower').click();"
                                                        data-id="{{ $stock->id }}"><i
                                                        class="fa fa-pen"></i></button>
                                                <a href="{{ route('sale.index',['stock_id'=>$stock->id]) }}"
                                                   class="btn btn-success" target="_blank"><i class="fa fa-eye"></i></a>
                                                <form action="{{ route('stocks.destroy',$stock->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger m-1 show_confirm" type="submit"
                                                            onclick="remover($(this), `Silmək istədiyinizdən əminsiniz?`, `Təsdiqlə`, `Ləğv et`);">
                                                        <i class="fa fa-times"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Card end -->
            </div>
        </div>
        <!-- Content wrapper scroll end -->

        <div class="modal fade" id="exampleModalCenter" aria-labelledby="exampleModalCenterTitle" style="display: none;"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle">
                            Kateqoriya
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="modal_stock_id" id="modal_stock_id">
                        <select name="category_id" id="category_id" class="form-control categories">
                            <option value="">Birini seçin</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="categorySave">
                            <i class="fa fa-save"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @include('includes.footer')
    </div>
    <!-- Main container end -->

    </div>
    <!-- Page wrapper end -->
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {

            $('.categories').select2({
                dropdownParent: $("#exampleModalCenter"),
                width: '100%',
            });

            $('#saveStock').click(function () {
                let model = $('#model').val();
                let xususiyyetler = $('#xususiyyetler').val();
                let nagd = $('#nagd').val();
                let birkart = $('#birkart').val();
                let barcode = $('#barcode').val();

                $.ajax({
                    type: 'POST',
                    data: {
                        model: model,
                        xususiyyetler: xususiyyetler,
                        nagd: nagd,
                        birkart: birkart,
                        barcode: barcode,
                    },
                    url: '{!! route('stocks.store') !!}',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        toastr.success('Stok yadda saxlanıldı');
                        $('#model').val('');
                        $('#xususiyyetler').val('');
                        $('#nagd').val('');
                        $('#birkart').val('');
                        $('#barcode').val('');

                        $('#stocks').prepend(`
                        <tr>
                            <td class="model" data-id="` + response.id + `">` + response.model + `</td>
                            <td class="xususiyyetler" data-id="` + response.id + `">` + response.xususiyyetler + `</td>
                            <td class="nagd" data-id="` + response.id + `">` + response.nagd + `</td>
                            <td class="birkart" data-id="` + response.id + `">` + response.birkart + `</td>
                            <td class="mehsulun_kodu" data-id="` + response.id + `">` + response.mehsulun_kodu + `</td>
                            <td class="count" data-id="` + response.id + `">0</td>
                            <td class="action" data-id="` + response.id + `">
                                <div class="btn-toolbar">
                                    <button class="btn btn-primary stock-editor m-1" onclick="$('#editStockFormButtonShower').click();" data-id="` + response.id + `"><i class="fa fa-pen"></i></button>
                                    <form action="/admin/stocks/` + response.id + `" method="POST">
                                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger m-1 show_confirm" type="submit" onclick="remover($(this), 'Silmək istədiyinizdən əminsiniz?', 'Təsdiqlə', 'Ləğv et');"><i class="fa fa-times"></i></button>
                    </form>
                </div>
            </td>
        </tr>
`);
                    },
                    error: function (myErrors) {
                        $.each(myErrors.responseJSON.errors, function (key, value) {
                            toastr.error(value);
                        })
                    }
                });
            });

            $('#categorySave').click(function () {
                let stock_id = $('#modal_stock_id').val();
                let category_id = $('#category_id').val();

                let selectedText = $('#category_id').select2('data');
                if (selectedText.length > 0) {
                    selectedText = selectedText[0].text;
                } else {
                    selectedText = "";
                }

                $.ajax({
                    type: 'POST',
                    data: {
                        stock_id,
                        category_id
                    },
                    url: '{!! route('stockCategory') !!}',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function () {
                        $('.categoryShower[data-id="'+stock_id+'"]').html(selectedText);
                        $('.btn-close').click();
                        toastr.success('Kateqoriya yadda saxlanıldı')
                    },
                    error: function (myErrors) {
                        $.each(myErrors.responseJSON.errors, function (key, value) {
                            toastr.error(value);
                        })
                    }
                });
            });
        });

        $(document).on('click', '.stock-editor', function () {
            let stock_id = $(this).attr('data-id');
            let model = $('.model[data-id="' + stock_id + '"]').html();
            let xususiyyetler = $('.xususiyyetler[data-id="' + stock_id + '"]').html();
            let nagd = $('.nagd[data-id="' + stock_id + '"]').html();
            let birkart = $('.birkart[data-id="' + stock_id + '"]').html();
            let mehsulun_kodu = $('.mehsulun_kodu[data-id="' + stock_id + '"]').html();

            $('#stock_id').val(stock_id);
            $('#edit_model').val(model);
            $('#edit_xususiyyetler').val(xususiyyetler);
            $('#edit_nagd').val(nagd);
            $('#edit_birkart').val(birkart);
            $('#edit_barcode').val(mehsulun_kodu);
        });

        $('#editStock').click(function () {
            stock_id = $('#stock_id').val();
            model = $('#edit_model').val();
            xususiyyetler = $('#edit_xususiyyetler').val();
            nagd = $('#edit_nagd').val();
            birkart = $('#edit_birkart').val();
            barcode = $('#edit_barcode').val();

            $.ajax({
                type: 'POST',
                data: {
                    stock_id,
                    model,
                    xususiyyetler,
                    nagd,
                    birkart,
                    barcode,
                    'action': 'update'
                },
                url: '{!! route('stocks.store') !!}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    toastr.success('Stok yadda saxlanıldı');
                    $('.model[data-id="' + stock_id + '"]').html(model);
                    $('.xususiyyetler[data-id="' + stock_id + '"]').html(xususiyyetler);
                    $('.nagd[data-id="' + stock_id + '"]').html(nagd);
                    $('.birkart[data-id="' + stock_id + '"]').html(birkart);
                    $('.mehsulun_kodu[data-id="' + stock_id + '"]').html(barcode);
                },
                error: function (myErrors) {
                    $.each(myErrors.responseJSON.errors, function (key, value) {
                        toastr.error(value);
                    })
                }
            });
        });

        function remover(myThis, title, confirmButtonText, cancelButtonText) {
            event.preventDefault();
        
            let form = myThis[0].closest("form"); // jQuery -> DOM element
            let actionUrl = form.getAttribute("action");
            let row = myThis.closest("tr");
        
            Swal.fire({
                title: title,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: confirmButtonText,
                cancelButtonText: cancelButtonText
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: actionUrl,
                        type: 'POST',
                        data: {
                            _token: form.querySelector('input[name="_token"]').value,
                            _method: 'DELETE'
                        },
                        success: function (response) {
                            myThis.closest("tr").remove(); // bu jQuery-dir, əvvəlki DOM idi
        
                            toastr.success('Məlumat uğurla silindi.');
                        },
                        error: function (xhr) {
                            toastr.error('Xəta baş verdi: ' + xhr.responseText);
                        }
                    });
                }
            });
        }

    </script>
@endsection
