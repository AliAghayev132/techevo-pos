@extends('layouts.app')

@section('title')
    Məhsullar
@endsection

@section('css')
    <link href="https://fonts.cdnfonts.com/css/ocr-a-std" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"
          integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('back/css/receipt.css') }}"/>
    {{--    <link rel="stylesheet" href="{{ asset('back/css/receipt-58.css') }}"/>--}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"
          integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-5-theme/1.3.0/select2-bootstrap-5-theme.min.css"
          integrity="sha512-z/90a5SWiu4MWVelb5+ny7sAayYUfMmdXKEAbpj27PfdkamNdyI3hcjxPxkOPbrXoKIm7r9V2mElt5f1OtVhqA=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>

    <style>
        .cost, .barcode {
            width: 80px;
        }

        body {
            overflow: hidden;
        }

        #printableArea {
            height: 640px;
            overflow: auto;
        }

        div#offcanvasRight, div#offcanvasLeft {
            width: 50%;
        }
    </style>

    <style type="text/css" media="print">
        @page {
            size: auto;
            margin: 0;
        }
    </style>

    <style>
        @media print {

            #printableArea, #printableArea * {
                visibility: visible;
            }

            #printableArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-size: 12px; /* Adjust font size if necessary */
                page-break-inside: avoid;
            }

            .container-ticket {
                width: 80mm; /* Width for typical receipt printers */
                margin: auto;
                page-break-inside: avoid;
            }

            .ticket {
                width: 100%;
                margin: 0;
                padding: 10px;
                box-sizing: border-box;
                page-break-inside: avoid;
            }

            .col2 {
                display: flex;
                justify-content: space-between;
                page-break-inside: avoid;
            }

            .hr-lg {
                border-top: 1px solid #000;
                margin: 5px 0;
                page-break-inside: avoid;
            }

            @page {
                size: 80mm auto;
                margin: 0;
            }

            .text-start {
                text-align: left;
                page-break-inside: avoid;
            }

            .text-align-left {
                text-align: left;
                page-break-inside: avoid;
            }

            .x-bold {
                font-weight: 900;
                page-break-inside: avoid;
            }

            .bold {
                font-weight: 900;
                page-break-inside: avoid;
            }

            .prix {
                text-align: right;
                page-break-inside: avoid;
            }

            .title-footer {
                /*text-align: center;*/
                page-break-inside: avoid;
            }

            ul, li {
                page-break-inside: avoid;
            }

            p {
                color: #000 !important;
            }
        }
    </style>

@endsection

@section('content')
    <!-- Page wrapper start -->
    <div class="page-wrapper">

        @include('includes.header')

        <!-- Main container start -->
        <div class="
        @if(auth()->user()->role_id != 3)
        main-container
        @else
        container
        @endif
        ">

            @if(auth()->user()->role_id != 3)
                @include('includes.sidebar')
            @endif

            <!-- Content wrapper scroll start -->
            <div class="content-wrapper-scroll">
                <div class="row">
                    <div class="col-md-4 {{ request('follow') == '1' ? 'offset-md-4' : '' }}">
                        @include('pages.sale.receipt')
                    </div>
                    @if(request('follow') != '1')
                        <div class="col-md-8 pos-section">
                            <!-- Card start -->
                            <div class="card">
                                @include('includes.edit-ticket-form')
                                @include('includes.sablon-hazirla')
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="row w-75 float-start mb-2">
                                            <div class="col-auto pe-0">
                                                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas"
                                                        data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                                                    Stendlər
                                                </button>
                                            </div>
                                            <div class="col-auto pe-0">
                                                <button class="btn btn-primary" id="musteriCekiCapEt" type="button">
                                                    Müstəri
                                                    çeki
                                                </button>
                                            </div>
                                            <div class="col-5 pe-0">
                                                <div class="input-group">
                                                    <select name="customer_id" id="customer_id"
                                                            class="form-select">
                                                        <option value="">Müstəri axtarın . . .</option>
                                                    </select>
                                                    <button id="addCustomerFormButtonShower" class="btn btn-primary" type="button"
                                                            data-bs-toggle="offcanvas" data-bs-target="#staticCustomer" aria-controls="staticCustomer">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            @include('includes.add-customer-form')
                                        </div>

                                        <div class="form-group w-25 float-end mb-2">
                                            <div class="input-group">
                                                <input class="form-control mousetrap ui-autocomplete-input"
                                                       id="discount"
                                                       placeholder="Endirim" name="discount" type="text"
                                                       pattern="^[0-9]"
                                                       min="0" step=".01"
                                                       value="{{ $discount_amount ? $discount_amount->discount_amount : null }}"
                                                       onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode == 46"
                                                       autocomplete="off">
                                            </div>
                                        </div>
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
                                                            value="{{ $stock->mehsulun_kodu }}">{{ $stock->model.' - '.$stock->mehsulun_kodu }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>
                                    </div>
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr>
                                            <th style="width: 225px">Miqdar</th>
                                            <th style="width: 64px">Model</th>
                                            <th style="width: 118px;">Xüsusiyyətlər</th>
                                            <th style="width: 264px;">Qiymət</th>
                                            <th>
                                                <select name="sale_type" id="sale_type" class="form-control">
                                                    <option value="1">Nağd</option>
                                                    <option value="2">Birkart</option>
                                                </select>
                                            </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>
                                                <!-- Form group start -->
                                                <div class="m-0">
                                                    <input type="text" class="form-control" min="0" id="count"
                                                           autocomplete="off">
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
                                                    <input type="text" class="form-control" id="cost" step=".01">
                                                    <span class="input-group-text">
                                                        <i class="bi bi-currency-dollar"></i>
                                                    </span>
                                                </div>
                                                <!-- Form group end -->
                                            </td>
                                            <td rowspan="2">
                                                <div class="">
                                                    <button class="btn btn-primary product-adder w-100"
                                                            style="height: 200px">
                                                        <i class="bi bi-plus m-0" style="font-size: 90px;"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4">
                                            <textarea name="description" id="description" class="form-control" rows="4"
                                                      placeholder="Təsvir(vacib deyil)"></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="100%">
                                                <div id="dynamicInputs"></div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="5">
                                                <button class="btn btn-danger sale-confirm w-100"
                                                        onclick="confirmSale($(this))"
                                                        style="height: 150px">
                                                    SATIŞI TƏSDİQLƏ
                                                </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- Card end -->
                            </div>
                        </div>
                        <!-- Content wrapper scroll end -->
                    @endif
                </div>
                <button id="enableAudio" class="d-none">Enable Audio</button>
                <audio id="scannerBeep" src="{{ asset('back/assets/audios/scanner-beep.mp3') }}" preload="auto"></audio>

                @include('includes.footer')
            </div>
            <!-- Main container end -->

        </div>
        <!-- Page wrapper end -->
        {{--        @include('includes.keyboard')--}}
        @endsection

        @section('js')
            @if(request('follow') != '1')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"
                        integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A=="
                        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script src="{{ asset('back/js/remover.js') }}"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"
                        integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A=="
                        crossorigin="anonymous" referrerpolicy="no-referrer">
                </script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/i18n/az.min.js"
                        integrity="sha512-5h/4MstAOhpL8LHF6e7tTEv31xdr5wY7JL9w7nqOI2zs/tL1ofuRfX+g+RwJ7l/3xc5cIAeLMLne6m+QYX67hg=="
                        crossorigin="anonymous" referrerpolicy="no-referrer">
                </script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/i18n/en.min.js"
                        integrity="sha512-IS4cS3xCf0ASMwMgYwIo/fiAz3UCorMca4XSHGAEIvd/Qzy0SBez7HtLrKrjzGdKjAwPBS0B7yEi3zxVIcCXKA=="
                        crossorigin="anonymous" referrerpolicy="no-referrer">
                </script>
                <script>
                    $(document).ready(function () {
                        $("#customer_id").select2({
                            language: "az",
                            width: '100%',
                            allowClear: true,
                            ajax: {
                                url: '{!! route('customers.list')  !!}',
                                dataType: 'json',
                                delay: 250,
                                data: function (params) {
                                    return {
                                        term: params.term,
                                        page: params.page || 1
                                    };
                                },
                                processResults: function (data) {
                                    return {
                                        results: data.data,
                                        pagination: {
                                            more: data.next_page_url !== null
                                        }
                                    };
                                },
                                cache: true,
                            },
                            placeholder: 'Müştəri axtarın . . . ',
                            theme: 'bootstrap-5',
                            templateResult: function (data) {
                                if (!data.id) {
                                    return 'Müştəri axtarın . . . ';
                                }
                                return data.name + ' ' + data.last_name + ' / ' + data.phone;
                            },
                            templateSelection: function (data) {
                                if (!data.id) {
                                    return 'Müştəri axtarın . . .';
                                }

                                return data.name + ' ' + data.last_name + ' / ' + data.phone;
                            }
                        });

                        $("#customer_origin_id").select2({
                            language: "az",
                            width: 'resolve',
                            allowClear: true,
                            ajax: {
                                url: '{!! route('customer-origins.list')  !!}',
                                dataType: 'json',
                                delay: 250,
                                data: function (params) {
                                    return {
                                        term: params.term,
                                        page: params.page || 1
                                    };
                                },
                                processResults: function (data) {
                                    return {
                                        results: data.data,
                                        pagination: {
                                            more: data.next_page_url !== null
                                        }
                                    };
                                },
                                cache: true,
                            },
                            placeholder: 'Mənbə axtarın . . . ',
                            theme: 'bootstrap-5',
                            templateResult: function (data) {
                                if (!data.id) {
                                    return 'Mənbə axtarın . . . ';
                                }
                                return data.name;
                            },
                            templateSelection: function (data) {
                                if (!data.id) {
                                    return 'Mənbə axtarın . . .';
                                }

                                return data.name;
                            }
                        });

                        $('#search_product').select2({
                            width: '90%',
                            height: '30px',
                        });

                        $('#search_product').on('select2:open', function () {
                            document.querySelector('.select2-search__field').focus();
                        });
                    });

                    $(document).on('input', '#count', function () {
                        let dynamicInputs = $('#dynamicInputs');
                        dynamicInputs.html('');
                        let count = $(this).val();

                        for (let i = 0; i < count; i++) {
                            dynamicInputs.append(`
                                <div class="form-group">
                                    <label for="dynamicInput${i}">SN ${i + 1}:</label>
                                    <input type="text" class="form-control" id="dynamicInput${i}" name="serial_numbers[]" placeholder="SN ${i + 1}" autocomplete="off">
                                </div>
                            `);
                        }

                    });

                    $(document).on('change', '#search_product', function () {
                        let search_product = $(this).val().trim();
                        if (search_product) {
                            $('#enableAudio').click();
                            $('#model').html('');
                            $('#xususiyyetler').html('');
                            $('#count').val('');
                            $('#cost').attr('placeholder', '').val('');
                            $('#count').val(1);

                            $('#dynamicInputs').html('').append(`
                                <div class="form-group">
                                    <label for="dynamicInput1">SN 1:</label>
                                    <input type="text" class="form-control" id="dynamicInput1" name="serial_numbers[]" placeholder="SN 1" autocomplete="off">
                                </div>
                            `);

                            let sale_type = $('#sale_type').val();
                            $.ajax({
                                type: "GET",
                                url: '/admin/stocks/' + search_product,
                                success: function (response) {
                                    if (response.nagd) {
                                        let count = $('#count').val();
                                        if (count) {
                                            $('#cost').val(count * (sale_type == 1 ? response.nagd : response.birkart));
                                        }

                                        $('#model').html(response.model);
                                        $('#xususiyyetler').html(response.xususiyyetler);
                                        $('#cost').attr('placeholder', "Birinin qiyməti : " + (sale_type == 1 ? response.nagd : response.birkart)).attr('data-cost', sale_type == 1 ? response.nagd : response.birkart);
                                    }
                                }
                            });
                        }
                    });

                    $('#sale_type').change(function () {
                        let search_product = $('#search_product').val().trim();
                        if (search_product) {
                            $('#count').val('');
                            $('#cost').attr('placeholder', '').val('');
                            $('#model').html('');
                            $('#xususiyyetler').html('');
                            let sale_type = $('#sale_type').val();
                            $.ajax({
                                type: "GET",
                                url: '/admin/stocks/' + search_product,
                                success: function (response) {
                                    $('#model').html(response.model);
                                    $('#xususiyyetler').html(response.xususiyyetler);
                                    $('#cost').attr('placeholder', "Birinin qiyməti : " + (sale_type == 1 ? response.nagd : response.birkart)).attr('data-cost', sale_type == 1 ? response.nagd : response.birkart);
                                }
                            });
                        }
                    });

                    $(document).ready(function () {
                        $('#discount').on('input', function () {
                            let discount = $(this).val();
                            $('#discount_show').html(discount);
                        });

                        $('.product-adder').click(function () {
                            let customer_id = $('#customer_id').val();
                            let search_product = $('#search_product').val();
                            let count = $('#count').val();
                            let cost = $('#cost').val();
                            let receipt_no = $('#receipt_no').html();
                            let description = $('#description').val();
                            let sale_type = $('#sale_type').val();

                            let serialNumbers = [];
                            $('input[name="serial_numbers[]"]').each(function () {
                                serialNumbers.push($(this).val());
                            });

                            $.ajax({
                                type: 'POST',
                                data: {
                                    customer_id,
                                    search_product,
                                    count,
                                    cost,
                                    description,
                                    sale_type,
                                    receipt_no,
                                    serialNumbers
                                },
                                url: '{!! route('sale.store') !!}',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function (response) {
                                    if (response.update == 'false') {
                                        let output = `
                                        <div class="col2">
                                            <p class="text-start product-name" data-id="` + response.sale.id + `">` + response.sale.count + ` x ` + response.sale.get_stock.model + ` / ` + response.sale.get_stock.xususiyyetler + `</p>
                                            <p class="prix"><b class="product-price" data-id="` + response.sale.id + `">` + response.sale.sale_price + `</b></p>
                                        </div>
                                        <div class="hr-lg"></div>
                                        `;

                                        let totalPrice = parseFloat($('#totalPrice').html());

                                        totalPrice += parseFloat(response.sale.sale_price);

                                        $('#totalPrice').html(totalPrice);

                                        $('.product-list').append(output);
                                    } else {
                                        let totalPrice = parseFloat($('#totalPrice').html());
                                        let currentPrice = parseFloat($('.product-price[data-id="' + response.sale.id + '"]').html());

                                        $('.product-name[data-id="' + response.sale.id + '"]').html(`${response.sale.count} x ${response.sale.get_stock.model} / ${response.sale.get_stock.xususiyyetler}`)
                                        $('.product-price[data-id="' + response.sale.id + '"]').html(`${response.sale.sale_price}`);

                                        totalPrice = parseFloat(totalPrice - currentPrice) + parseFloat(response.sale.sale_price);

                                        $('#totalPrice').html(totalPrice);
                                    }

                                    $('#search_product').val('').trigger('change');
                                    $('#count').val('');
                                    $('#cost').val('');
                                    $('#description').val('');
                                    $('#model').html('');
                                    $('#xususiyyetler').html('');

                                    $('input[name="serial_numbers[]"]').each(function () {
                                        $(this).val('');
                                    });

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

                    $(document).on('input', '#count', function () {
                        let count = $(this).val();
                        let unit_cost = $('#cost').attr('data-cost');
                        if (unit_cost) {
                            $('#cost').val(unit_cost * count);
                        }
                    });

                    function printDiv(divId) {
                        let printContents = document.getElementById(divId).innerHTML;
                        let originalContents = document.body.innerHTML;

                        document.body.innerHTML = printContents;

                        window.print();

                        document.body.innerHTML = originalContents;
                        location.reload();
                    }

                    function confirmSale(myThis) {
                        Swal.fire({
                            title: 'Satışı bitirmək istədiyinizdə əminsiniz?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Təsdiqlə',
                            cancelButtonText: 'Ləğv et'
                        })
                            .then((confirmedSale) => {
                                if (confirmedSale.isConfirmed) {
                                    myThis.prop('disabled', true);
                                    let receipt_no = '{!! request('receipt_no') !!}';

                                    let totalPrice = parseFloat($('#totalPrice').html());
                                    let discount_amount = parseFloat($('#discount').val());
                                    if (isNaN(discount_amount)) {
                                        discount_amount = 0;
                                    }

                                    $.ajax({
                                        type: 'POST',
                                        data: {
                                            receipt_no,
                                            discount_amount,
                                        },
                                        url: '{!! route('sale.discount') !!}',
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                        },
                                        success: function (response) {
                                            if (response == 'true') {
                                                let diff = totalPrice - discount_amount;
                                                $('#totalPrice').html(diff);

                                                $.ajax({
                                                    type: "GET",
                                                    data: {
                                                        receipt_no
                                                    },
                                                    url: '{!! route('sale.edit', request('receipt_no')) !!}',
                                                    success: function (response) {
                                                        myThis.prop('disabled', false);
                                                        printDiv('printableArea');
                                                    },
                                                    error: function (myErrors) {
                                                        $.each(myErrors.responseJSON.errors, function (key, value) {
                                                            toastr.error(value, 'Xəta');
                                                        });
                                                        myThis.prop('disabled', false);
                                                    }
                                                });
                                            } else {
                                                myThis.prop('disabled', false);
                                                printDiv('printableArea');
                                            }

                                        },
                                        error: function (myErrors) {
                                            $.each(myErrors.responseJSON.errors, function (key, value) {
                                                toastr.error(value);
                                            })
                                        }
                                    });
                                }
                            });
                    }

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

                    $('#musteriCekiCapEt').click(function () {
                        $('.product-price').css('display', 'none');
                        printDiv('printableArea');
                    });

                    $(document).on('click', '#saveCustomerButton', async (e) => {
                        e.preventDefault();
                        const currentTarget = $(e.currentTarget)
                        currentTarget.prop('disabled', true);
                        const addForm = $('#customerForm');
                        addForm.find('small').html('');
                        const data = new FormData(addForm[0]);
                        data.append('method', 'ajax');

                        try {
                            const response = await $.ajax({
                                type: "POST",
                                url: "{{ route('customers.store') }}",
                                data: data,
                                cache: false,
                                processData: false,
                                contentType: false,
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            $('#customerCreateClose').click();
                            toastr.success(response.success);

                            addForm.find('#name, #last_name, #phone').val('');
                            $("#birthday").val('');
                            $("#customer_origin_id").val('').trigger('change');

                            const item = response.data

                            console.log(item);

                        } catch (error) {
                            $.each(error.responseJSON?.errors, function (key, value) {
                                $('#' + key + '-error').html('').html(value);
                            });
                        } finally {
                            currentTarget.prop('disabled', false);
                        }
                    });
                </script>
    @endif
@endsection
