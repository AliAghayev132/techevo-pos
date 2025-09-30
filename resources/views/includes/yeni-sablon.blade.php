@extends('layouts.app')

@section('css')
    <style>
        div#offcanvasRight, div#offcanvasLeft {
            width: 100%;
        }

        .col1-custom-color {
            background-color: #5c88d3 !important;
            text-align: center;
        }

        .col2-custom-color {
            background-color: #FFF3CD !important;
            text-align: center;
        }

        .col3-custom-color {
            background-color: #EDC6C6 !important;
            text-align: left;
        }

        .col4-custom-color {
            background-color: #e18181 !important;
            text-align: right;
        }

        .col5-custom-color {
            background-color: #5c88d3 !important;
            text-align: right;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
@endsection

@section('content')
    <!-- Right Offcanvas -->
    <div class="offcanvas offcanvas-start show" data-bs-backdrop="static" tabindex="-1" id="offcanvasLeft"
         aria-labelledby="offcanvasLeft">
        <div class="offcanvas-body">
            <div class="p-2 text-center">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="VENOM" name="stand_name"
                                           autocomplete="off"
                                           value="{{ Route::currentRouteName() == 'bundle.create' ? '' : $bundle->name}}"
                                           id="stand_name">
                                    <button class="btn btn-primary" id="bundleNameSaver" type="button"
                                            onclick="$('#stand_name_preview').html($('#stand_name').val().trim());">
                                        <i class="fa fa-save"></i>
                                    </button>
                                </div>
                                @if(Route::currentRouteName() != 'bundle.create')
                                    <ul class="d-none">
                                        @foreach($ortaMayaResults as $stock_id=>$maya)
                                            <li class="orta-maya" data-id="{{ $stock_id }}">{{ $maya }}</li>
                                        @endforeach
                                    </ul>
                                    @php
                                        $pcBuilder = '';
                                        $totalOrtaMaya = 0;
                                    @endphp
                                    @foreach($categories as $category)
                                        @php
                                            $part = '';
                                        @endphp
                                        @foreach($bundle->getParts as $partItem)
                                            @if($partItem->getStock->getCategory->id == $category->id)
                                                @php
                                                    $part = $partItem;
                                                    $totalOrtaMaya += $part->quantity * ($ortaMayaResults[$part->getStock->id] ?? $part->cost);
                                                    $pcBuilder .= '
                                                    <tr class="stand-rows"
                                                        data-order="'.$part->getStock->getCategory->order_no .'"
                                                        data-category-id="'.$part->getStock->getCategory->id .'">
                                                        <td class="col1-custom-color"
                                                            data-category-id="'. $part->getStock->getCategory->id .'"
                                                            data-stock-id="'. $part->getStock->id .'">'. $part->quantity .'</td>
                                                        <td class="col2-custom-color"
                                                            data-category-id="'. $part->getStock->getCategory->id .'"
                                                            data-stock-id="'. $part->getStock->id .'">'. $part->getStock->getCategory->name .'</td>
                                                        <td class="col3-custom-color"
                                                            data-category-id="'. $part->getStock->getCategory->id .'"
                                                            data-stock-id="'. $part->getStock->id .'">'. $part->getStock->model.' - '.$part->getStock->xususiyyetler .'</td>
                                                        <td class="col4-custom-color removeItem"
                                                            data-category-id="'. $part->getStock->getCategory->id .'"
                                                            data-stock-id="'. $part->getStock->id .'">'. $part->cost .'</td>
                                                        <td class="col5-custom-color removeItem"
                                                            data-category-id="'. $part->getStock->getCategory->id .'"
                                                            data-stock-id="'. $part->getStock->id .'">'. ($part->quantity * ($ortaMayaResults[$part->getStock->id] ?? $part->cost)) .'</td>
                                                    </tr>
                                                    ';
                                                @endphp
                                                @break;
                                            @endif
                                        @endforeach

                                        <div class="row align-items-center mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label float-start">&nbsp;</label>
                                                <input type="number" min="0" name="stand_stock_quantity"
                                                       class="form-control stand_stock_quantity"
                                                       data-category-id="{{ $category->id }}"
                                                       value="{{ $part ? $part->quantity : 1 }}"
                                                       placeholder="Miqdar">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label float-start categories"
                                                       data-category-id="{{ $category->id }}"
                                                       data-order="{{ $category->order_no }}">{{ $category->name }}</label>
                                                <select class="form-select stand-select"
                                                        data-category-id="{{ $category->id }}">
                                                    <option value="">Birini seçin</option>
                                                    @foreach($category->getStocks as $stock)
                                                        <option value="{{ $stock->id }}"
                                                                data-cost="{{ $stock->nagd }}"
                                                                data-say="{{ $stock->say }}"
                                                            {{ $part ? ($stock->id == $part->getStock->id ? 'selected' : '') : '' }}
                                                        >{{ $stock->model.' - '.$stock->xususiyyetler }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label float-start">&nbsp;</label>
                                                <input type="number" min="0" name="stand_stock_cost"
                                                       class="form-control stand_stock_cost" placeholder="Qiymət"
                                                       value="{{ $part ? $part->cost : '' }}"
                                                       data-category-id="{{ $category->id }}">
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    @if(Route::currentRouteName() != 'bundle.create')
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <button class="float-end btn btn-primary" id="captureBtn"><i class="fa fa-copy"></i>
                                    </button>
                                    <table class="table" id="myTable">
                                        <thead>
                                        <tr>
                                            <th class="col1-custom-color" colspan="100%"
                                                id="stand_name_preview">{{ $bundle->name }}</th>
                                        </tr>
                                        <tr>
                                            <th class="col1-custom-color">Miqdar</th>
                                            <th class="col2-custom-color">Kateqoriya</th>
                                            <th class="col3-custom-color">Detal</th>
                                            <th class="col4-custom-color removeItem">Qiymət</th>
                                            <th class="col5-custom-color removeItem">Orta maya</th>
                                        </tr>
                                        </thead>
                                        <tbody id="pcBuilder">
                                        {!! $pcBuilder !!}
                                        </tbody>
                                        <tfoot>
                                        <tr>
                                            <td class="col1-custom-color" colspan="3" style="text-align: right"><b>Qiymət: </b><b
                                                    id="totalPrice"></b> <b>AZN</b></td>
                                            <td class="col1-custom-color removeItem"></td>
                                            <td class="col1-custom-color removeItem" style="text-align: right"><b
                                                    id="totalMaya">{{ $totalOrtaMaya }}</b> AZN
                                            </td>
                                        </tr>
                                        </tfoot>
                                    </table>
                                    <button class="float-end btn btn-primary" id="kreditBlockCaptureBtn"><i
                                            class="fa fa-copy"></i></button>
                                    <div class="row" id="kreditBlock">
                                        <div class="col-md-12 mb-1">
                                            <label for=""
                                                   style="text-align: left;display: block;font-size: 24px;font-weight: bold">Ümumi
                                                qiymət</label>
                                            <input type="text" class="form-control" id="testTotal">
                                        </div>
                                        <div class="col-md-12 mb-1">
                                            <label for=""
                                                   style="text-align: left;display: block;font-size: 24px;font-weight: bold">İlkin
                                                ödəniş</label>
                                            <input type="text" class="form-control" value="0" id="ilkin_odenis">
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-responsive table-stripped table-bordered">
                                                <thead>
                                                <tr>
                                                    <th colspan="100%">Qeyri-rəsmi</th>
                                                </tr>
                                                <tr>
                                                    <th>Aylar</th>
                                                    <th>Ayda</th>
                                                    <th>Ümumi</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td>3 ay</td>
                                                    <td id="qr-3-a"></td>
                                                    <td id="qr-3-u"></td>
                                                </tr>
                                                <tr>
                                                    <td>6 ay</td>
                                                    <td id="qr-6-a"></td>
                                                    <td id="qr-6-u"></td>
                                                </tr>
                                                <tr>
                                                    <td>9 ay</td>
                                                    <td id="qr-9-a"></td>
                                                    <td id="qr-9-u"></td>
                                                </tr>
                                                <tr>
                                                    <td>12 ay</td>
                                                    <td id="qr-12-a"></td>
                                                    <td id="qr-12-u"></td>
                                                </tr>
                                                <tr>
                                                    <td>15 ay</td>
                                                    <td id="qr-15-a"></td>
                                                    <td id="qr-15-u"></td>
                                                </tr>
                                                <tr>
                                                    <td>18 ay</td>
                                                    <td id="qr-18-a"></td>
                                                    <td id="qr-18-u"></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-responsive table-stripped table-bordered">
                                                <thead>
                                                <tr>
                                                    <th colspan="100%">Rəsmi</th>
                                                </tr>
                                                <tr>
                                                    <th>Aylar</th>
                                                    <th>Ayda</th>
                                                    <th>Ümumi</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td>3 ay</td>
                                                    <td id="r-3-a"></td>
                                                    <td id="r-3-u"></td>
                                                </tr>
                                                <tr>
                                                    <td>6 ay</td>
                                                    <td id="r-6-a"></td>
                                                    <td id="r-6-u"></td>
                                                </tr>
                                                <tr>
                                                    <td>9 ay</td>
                                                    <td id="r-9-a"></td>
                                                    <td id="r-9-u"></td>
                                                </tr>
                                                <tr>
                                                    <td>12 ay</td>
                                                    <td id="r-12-a"></td>
                                                    <td id="r-12-u"></td>
                                                </tr>
                                                <tr>
                                                    <td>15 ay</td>
                                                    <td id="r-15-a"></td>
                                                    <td id="r-15-u"></td>
                                                </tr>
                                                <tr>
                                                    <td>18 ay</td>
                                                    <td id="r-18-a"></td>
                                                    <td id="r-18-u"></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            function saveBundleData(name_save = false) {
                let data = {
                    _token: '{{ csrf_token() }}'
                };

                if (name_save) {
                    data.name = $('#stand_name').val().trim();
                } else {
                    let bundle_stocks = [];
                    $('tbody#pcBuilder tr.stand-rows').each(function () {
                        let quantity = $(this).find('.col1-custom-color').text();
                        let bundle_stock_id = $(this).find('.col3-custom-color').attr('data-stock-id');
                        let cost = $(this).find('.col4-custom-color').text();

                        bundle_stocks.push({
                            quantity: quantity,
                            bundle_stock_id: bundle_stock_id,
                            cost: cost
                        });
                    });

                    data.bundle_stocks = bundle_stocks;
                }

                @if(Route::currentRouteName() == 'bundle.edit')
                    data._method = 'PUT';
                @endif

                // AJAX request to save the bundle data
                $.ajax({
                    url: '{{ Route::currentRouteName() == 'bundle.create' ? route("bundle.store") : route("bundle.update",$bundle->id) }}',
                    type: 'POST',
                    data: data,
                    success: function (response) {
                        toastr.success('Yadda saxlanıldı');
                        @if(Route::currentRouteName() == 'bundle.create')
                        if (name_save) {
                            window.location.href = '{!! route('bundle.edit', ':id') !!}'.replace(':id', response.id);
                        }
                        @endif
                        document.getElementById('totalPrice').textContent = sumNumbers();
                        document.getElementById('totalMaya').textContent = sumMaya();
                    },
                    error: function (myErrors) {
                        $.each(myErrors.responseJSON.errors, function (key, value) {
                            toastr.error(value);
                        })
                    }
                });
            }


            $('.stand-select').change(function () {
                let category_id = $(this).attr('data-category-id');
                let cost = parseFloat($(this).find('option:selected').attr('data-cost'));
                let stand_stock_quantity = parseFloat($('.stand_stock_quantity[data-category-id="' + category_id + '"]').val());
                if (stand_stock_quantity && cost) {
                    $('.stand_stock_cost[data-category-id="' + category_id + '"]').val(cost * stand_stock_quantity);
                } else {
                    $('.stand_stock_cost[data-category-id="' + category_id + '"]').val('');
                }

                stockAdder(category_id);
                kreditHesabla();
            });

            $('.stand_stock_quantity').on('input', function () {
                let category_id = $(this).attr('data-category-id');
                let stand_stock_quantity = parseFloat($(this).val());
                let cost = parseFloat($('.stand-select[data-category-id="' + category_id + '"]').find('option:selected').attr('data-cost'));

                if (stand_stock_quantity && cost) {
                    $('.stand_stock_cost[data-category-id="' + category_id + '"]').val(cost * stand_stock_quantity);
                } else {
                    $('.stand_stock_cost[data-category-id="' + category_id + '"]').val('');
                }

                stockAdder(category_id);
                kreditHesabla();
            });

            $('.stand_stock_cost').on('input', function () {
                let category_id = $(this).attr('data-category-id');
                stockAdder(category_id);
                kreditHesabla();
            });

            function stockAdder(category_id) {
                let category_text = $('.categories[data-category-id="' + category_id + '"]').html();
                let stand_stock_quantity = $('.stand_stock_quantity[data-category-id="' + category_id + '"]').val();
                let stand_stock_cost = $('.stand_stock_cost[data-category-id="' + category_id + '"]').val();
                let stand_stock_text = $('.stand-select[data-category-id="' + category_id + '"]').find('option:selected').text();
                let stand_stock_id = $('.stand-select[data-category-id="' + category_id + '"]').val();
                let orta_maya = $('.orta-maya[data-id="' + stand_stock_id + '"]').html();

                if (typeof orta_maya === 'undefined') {
                    orta_maya = stand_stock_cost / stand_stock_quantity;
                }

                console.log(orta_maya);

                if (!stand_stock_quantity || stand_stock_quantity == 0 || stand_stock_quantity == '') {
                    if ($('.stand-rows[data-category-id="' + category_id + '"]').length > 0) {
                        $('.stand-rows[data-category-id="' + category_id + '"]').remove();
                        saveBundleData();
                    }
                    return;
                }

                if (!stand_stock_id || stand_stock_id == 0) {
                    if ($('.stand-rows[data-category-id="' + category_id + '"]').length > 0) {
                        $('.stand-rows[data-category-id="' + category_id + '"]').remove();
                        saveBundleData();
                    }
                    return;
                }

                if (!stand_stock_cost || stand_stock_cost == 0) {
                    $('.stand-rows[data-category-id="' + category_id + '"]').remove();
                    saveBundleData();
                    return;
                }

                if ($('.stand-rows[data-category-id="' + category_id + '"]').length == 0) {
                    let order_no = parseInt($('.categories[data-category-id="' + category_id + '"]').attr('data-order'));
                    let inserted = false;

                    $('tbody#pcBuilder tr.stand-rows').each(function () {
                        let current_order = parseInt($(this).attr('data-order'));
                        if (order_no < current_order) {
                            // Insert the new row before the current row
                            $(this).before(`
                                <tr class="stand-rows" data-category-id="` + category_id + `" data-order="` + order_no + `">
                                    <td class="col1-custom-color" data-category-id="` + category_id + `" data-stock-id="` + stand_stock_id + `">` + parseFloat(stand_stock_quantity).toFixed(2) + `</td>
                                    <td class="col2-custom-color" data-category-id="` + category_id + `" data-stock-id="` + stand_stock_id + `">` + category_text + `</td>
                                    <td class="col3-custom-color" data-category-id="` + category_id + `" data-stock-id="` + stand_stock_id + `">` + stand_stock_text + `</td>
                                    <td class="col4-custom-color removeItem" data-category-id="` + category_id + `" data-stock-id="` + stand_stock_id + `">` + parseFloat(stand_stock_cost).toFixed(2) + `</td>
                                    <td class="col5-custom-color removeItem" data-category-id="` + category_id + `" data-stock-id="` + stand_stock_id + `">` + (parseFloat(stand_stock_quantity).toFixed(2) * parseFloat(orta_maya).toFixed(2)) + `</td>
                                </tr>
                            `);
                            inserted = true;
                            return false; // Break the loop
                        }
                    });

                    if (!inserted) {
                        // If the new row was not inserted, it means it should be added at the end
                        $('tbody#pcBuilder').append(`
                            <tr class="stand-rows" data-category-id="` + category_id + `" data-order="` + order_no + `">
                                <td class="col1-custom-color" data-category-id="` + category_id + `" data-stock-id="` + stand_stock_id + `">` + parseFloat(stand_stock_quantity).toFixed(2) + `</td>
                                <td class="col2-custom-color" data-category-id="` + category_id + `" data-stock-id="` + stand_stock_id + `">` + category_text + `</td>
                                <td class="col3-custom-color" data-category-id="` + category_id + `" data-stock-id="` + stand_stock_id + `">` + stand_stock_text + `</td>
                                <td class="col4-custom-color removeItem" data-category-id="` + category_id + `" data-stock-id="` + stand_stock_id + `">` + parseFloat(stand_stock_cost).toFixed(2) + `</td>
                                <td class="col5-custom-color removeItem" data-category-id="` + category_id + `" data-stock-id="` + stand_stock_id + `">` + (parseFloat(stand_stock_quantity).toFixed(2) * parseFloat(orta_maya).toFixed(2)) + `</td>
                            </tr>
                        `);
                    }
                } else {
                    $('.col1-custom-color[data-category-id="' + category_id + '"]').html(stand_stock_quantity).attr('data-stock-id', stand_stock_id);
                    $('.col2-custom-color[data-category-id="' + category_id + '"]').html(category_text).attr('data-stock-id', stand_stock_id);
                    $('.col3-custom-color[data-category-id="' + category_id + '"]').html(stand_stock_text).attr('data-stock-id', stand_stock_id);
                    $('.col4-custom-color[data-category-id="' + category_id + '"]').html(stand_stock_cost).attr('data-stock-id', stand_stock_id);
                    $('.col5-custom-color[data-category-id="' + category_id + '"]').html((parseFloat(stand_stock_quantity).toFixed(2) * parseFloat(orta_maya).toFixed(2))).attr('data-stock-id', stand_stock_id);
                }

                saveBundleData();
            }

            $('#bundleNameSaver').click(function () {
                saveBundleData(true);
            });

            function sumNumbers() {
                const elements = document.querySelectorAll('.col4-custom-color');
                let sum = 0;
                elements.forEach(element => {
                    const number = parseFloat(element.textContent);
                    if (!isNaN(number)) {
                        sum += number;
                    }
                });
                return sum.toFixed(2);
            }

            function sumMaya() {
                const elements = document.querySelectorAll('.col5-custom-color');
                let sum = 0;
                elements.forEach(element => {
                    const number = parseFloat(element.textContent);
                    if (!isNaN(number)) {
                        sum += number;
                    }
                });
                return sum.toFixed(2);
            }

            document.getElementById('totalPrice').textContent = sumNumbers();
            document.getElementById('totalMaya').textContent = sumMaya();

            kreditHesabla();
        });

        $('#ilkin_odenis').on('input', function () {
            kreditHesabla();
        });

        $('#testTotal').on('input', function () {
            let nagd = parseFloat($(this).val());
            let ilkin_odenis = parseFloat($('#ilkin_odenis').val());
            let ferq = nagd - ilkin_odenis;

            const faizs = {
                3: {
                    qr: 16.1,
                    r: 13.7
                },
                6: {
                    qr: 22.6,
                    r: 18.6
                },
                9: {
                    qr: 28.5,
                    r: 24
                },
                12: {
                    qr: 36.6,
                    r: 28.5
                },
                15: {
                    qr: 42,
                    r: 33.9
                },
                18: {
                    qr: 49.9,
                    r: 42
                }
            };

            $.each(faizs, function (ay, type) {

                $('#qr-' + ay + '-a').html(Math.round(((ferq + ferq * type.qr / 100) / ay)));
                $('#qr-' + ay + '-u').html(Math.round(((ferq + ferq * type.qr / 100 + ilkin_odenis))));

                $('#r-' + ay + '-a').html(Math.round(((ferq + ferq * type.r / 100) / ay)));
                $('#r-' + ay + '-u').html(Math.round(((ferq + ferq * type.r / 100 + ilkin_odenis))));
                console.log(type)

            });
        })

        function kreditHesabla() {
            setTimeout(function () {
                let nagd = parseFloat($('#totalPrice').html());
                $('#testTotal').val(nagd);
                let ilkin_odenis = parseFloat($('#ilkin_odenis').val());
                let ferq = nagd - ilkin_odenis;

                const faizs = {
                    3: {
                        qr: 16.1,
                        r: 13.7
                    },
                    6: {
                        qr: 22.6,
                        r: 18.6
                    },
                    9: {
                        qr: 28.5,
                        r: 24
                    },
                    12: {
                        qr: 36.6,
                        r: 28.5
                    },
                    15: {
                        qr: 42,
                        r: 33.9
                    },
                    18: {
                        qr: 49.9,
                        r: 42
                    }
                };

                $.each(faizs, function (ay, type) {

                    $('#qr-' + ay + '-a').html(Math.round(((ferq + ferq * type.qr / 100) / ay)));
                    $('#qr-' + ay + '-u').html(Math.round(((ferq + ferq * type.qr / 100 + ilkin_odenis))));

                    $('#r-' + ay + '-a').html(Math.round(((ferq + ferq * type.r / 100) / ay)));
                    $('#r-' + ay + '-u').html(Math.round(((ferq + ferq * type.r / 100 + ilkin_odenis))));
                    console.log(type)

                });
            }, 1000);
        }
    </script>

    <script>
        document.getElementById('captureBtn').addEventListener('click', () => {
            $('.removeItem').hide();
            const table = document.getElementById('myTable');

            html2canvas(table).then(canvas => {
                canvas.toBlob(blob => {
                    navigator.clipboard.write([
                        new ClipboardItem({
                            [blob.type]: blob
                        })
                    ]).then(() => {
                        toastr.success('Cədvəlin görünüşü buferə yapışdırıldı');
                        $('.removeItem').show();
                    }).catch(err => {
                        toastr.error('Cədvəlin görünüşü buferə yapışdırıla bilmədi');
                        console.error('Could not copy image to clipboard', err);
                    });
                });
            });
        });

        document.getElementById('kreditBlockCaptureBtn').addEventListener('click', () => {
            const kreditBlock = document.getElementById('kreditBlock');

            html2canvas(kreditBlock).then(canvas => {
                canvas.toBlob(blob => {
                    navigator.clipboard.write([
                        new ClipboardItem({
                            [blob.type]: blob
                        })
                    ]).then(() => {
                        toastr.success('Kredit kalkulatorunun görünüşü buferə yapışdırıldı');
                    }).catch(err => {
                        toastr.error('Kredit kalkulatorunun görünüşü buferə yapışdırıla bilmədi');
                        console.error('Could not copy image to clipboard', err);
                    });
                });
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const options = document.querySelectorAll('.form-select.stand-select option');

            options.forEach(option => {
                if (option.getAttribute('data-say') === '0') {
                    option.style.backgroundColor = 'red';
                    option.style.color = 'white';
                } else {
                    option.style.backgroundColor = 'green';
                    option.style.color = 'white';
                }
            });
        });
    </script>
@endsection
