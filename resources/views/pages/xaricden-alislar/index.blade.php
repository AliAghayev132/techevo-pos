@extends('layouts.app')

@section('title')
    Xaricdən alışlar
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"/>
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

    <script>
        function addParameterToURL(param, value) {
            let url = new URL(window.location.href);
            url.searchParams.set(param, value);
            return url.toString();
        }
    </script>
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
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="card-body">
                            <form action="
                            @if(request('alis_id'))
                                {{ route('alislar.update',request('alis_id')) }}
                            @else
                                {{ route('alislar.store') }}
                            @endif
                            " method="post" id="alisForm">
                                @csrf
                                @if(request('alis_id'))
                                    @method('PUT')
                                    <input type="hidden" name="selected_invoice_id" id="selected_invoice_id" value="{{ old('selected_invoice_id',$alis->invoice_id) }}">
                                @endif

                                <div class="row">
                                    <div class="col-md-3">
                                        <select name="stok_id" id="stok_id"
                                                class="form-control mousetrap ui-autocomplete-input">
                                            <option value="">Stok seçin</option>
                                            @foreach($stocks as $stock)
                                                <option
                                                    value="{{ $stock->id }}">{{ $stock->model.' - '.$stock->mehsulun_kodu }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select name="catdirilma_statusus_id" id="catdirilma_statusus_id"
                                                class="form-control mousetrap ui-autocomplete-input">
                                            <option value="">Çatdırılma statusu</option>
                                            @foreach($statuses as $status)
                                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" class="form-control" min="0" name="birinin_qiymeti"
                                               id="birinin_qiymeti" placeholder="1 ədədinin qiyməti"
                                               value="{{ request('alis_id') ? $alis->birinin_qiymeti : '' }}"
                                               step=".01">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" class="form-control" min="0" name="count" id="count"
                                               placeholder="Miqdar" value="{{ request('alis_id') ? $alis->count : '' }}"
                                               step=".01">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-3">
                                        <label for="catdirilma_saytinda_beyan_olunma">Məhsulu qəbul edən</label>
                                        <select name="mehsulu_adina_qebul_eden_id" id="mehsulu_adina_qebul_eden_id"
                                                class="form-control mousetrap ui-autocomplete-input">
                                            <option value="">Məhsulu qəbul edən</option>
                                            @foreach($mehsuluAdinaQebulEdenler as $mehsuluAdinaQebulEden)
                                                <option
                                                    value="{{ $mehsuluAdinaQebulEden->id }}"
                                                    @if(request('alis_id'))
                                                        {{ $mehsuluAdinaQebulEden->id == old('mehsulu_adina_qebul_eden_id',$alis->mehsulu_adina_qebul_eden_id) ? 'selected' : '' }}
                                                    @else
                                                        {{ $mehsuluAdinaQebulEden->id == old('mehsulu_adina_qebul_eden_id') ? 'selected' : '' }}
                                                    @endif

                                                >{{ $mehsuluAdinaQebulEden->full_name.' - '.$mehsuluAdinaQebulEden->fin }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="catdirilma_saytinda_beyan_olunma">Sifariş tarixi</label>
                                        <input type="date" id="sifaris_verilme_tarixi" name="sifaris_verilme_tarixi"
                                               value="{{ request('alis_id') ? $alis->sifaris_verilme_tarixi : \Carbon\Carbon::now()->format('Y-m-d') }}"
                                               class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="catdirilma_saytinda_beyan_olunma">Ç.S bəyan</label>
                                        <select name="catdirilma_saytinda_beyan_olunma"
                                                id="catdirilma_saytinda_beyan_olunma" class="form-control">
                                            <option
                                                value="0" {{ request('alis_id') ? ($alis->catdirilma_saytinda_beyan_olunma == 0 ? 'selected' : '') : '' }}>
                                                Olunmayıb
                                            </option>
                                            <option
                                                value="1" {{ request('alis_id') ? ($alis->catdirilma_saytinda_beyan_olunma == 1 ? 'selected' : '') : '' }}>
                                                Olunub
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="gomruk_saytinda_beyan_olunma">Çatdırlma qiyməti</label>
                                        <input type="number" min="0" name="catdirilma_qiymeti" class="form-control" id="catdirilma_qiymeti"
                                               placeholder="Çatdırılma qiyməti"
                                               value="{{ request('alis_id') ? $alis->catdirilma_qiymeti : '' }}"
                                               step=".01">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-3">
                                        <label for="gomruk_saytinda_beyan_olunma">G.S bəyan</label>
                                        <select name="gomruk_saytinda_beyan_olunma" id="gomruk_saytinda_beyan_olunma"
                                                class="form-control">
                                            <option
                                                value="0" {{ request('alis_id') ? ($alis->gomruk_saytinda_beyan_olunma == 0 ? 'selected' : '') : '' }}>
                                                Olunmayıb
                                            </option>
                                            <option
                                                value="1" {{ request('alis_id') ? ($alis->gomruk_saytinda_beyan_olunma == 1 ? 'selected' : '') : '' }}>
                                                Olunub
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="gomruk_saytinda_beyan_olunma">Gömrük rusumu</label>
                                        <input type="number" min="0" name="gomruk_rusumu" class="form-control" id="gomruk_rusumu"
                                               placeholder="Gömrük rusumu"
                                               value="{{ request('alis_id') ? $alis->gomruk_rusumu : '' }}" step=".01">
                                    </div>
                                    <div class="col-md-3">
{{--                                        @php--}}
{{--                                            $maya = 0;--}}
{{--                                            if(request('alis_id')){--}}
{{--                                                $maya = round(($alis->birinin_qiymeti * $alis->count + $alis->catdirilma_qiymeti + $alis->gomruk_rusumu) / $alis->count,2);--}}
{{--                                            }--}}
{{--                                        @endphp--}}
{{--                                        <label for="mayaDeyeri">Maya dəyəri</label>--}}
{{--                                        <span class="form-control" id="mayaDeyeri">{{ $maya }}</span>--}}
                                    </div>
                                    @if(!(request('alis_id') && $alis->deleted == 1))
                                    <div class="col-md-3">
                                        <br>
                                        <button style="display: none" type="button" class="btn btn-primary" data-bs-toggle="modal" id="invoiceShowerBtn"
                                                data-bs-target="#showInvoices">
                                            Faktura seçin
                                        </button>
                                        <button class="btn btn-primary"><i class="fa fa-save"></i></button>
                                    </div>
                                    @endif
                                </div>
                            </form>
                            <table class="table table-striped table-hover mt-3">
                                <thead>
                                <tr>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th>1 ədədinin qiyməti</th>
                                    <th>Miqdar</th>
                                    <th>Kimin adına gəlib</th>
                                    <th>Tarix</th>
                                    <th title="Çatdırılma sayıtında bəyan olunubmu">Ç.S bəyan</th>
                                    <th>Çatdırılma qiyməti</th>
                                    <th title="Gömrük saytında bəyan olunmu">G.S bəyan</th>
                                    <th title="Gömrük saytında bəyan olunmu">Gömrük rusumu</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody id="alises">
                                @foreach($alises as $alise)
                                    <tr>
                                        <td class="stok"
                                            data-id="{{ $alise->id }}">{{ $alise->getStock->model.' - '.$alise->getStock->xususiyyetler }}</td>
                                        <td class="status" data-id="{{ $alise->id }}" style="display:flex;"><span style="color: #fff;padding:10px;background-color: {{ $alise->getStatus->name == 'Yolda' ? 'red' : 'green' }}">{{ $alise->getStatus->name }}</span></td>
                                        <td class="birinin_qiymeti"
                                            data-id="{{ $alise->id }}">{{ $alise->birinin_qiymeti }}</td>
                                        <td class="count" data-id="{{ $alise->id }}">{{ $alise->count }}</td>
                                        <td class="full_name"
                                            data-id="{{ $alise->id }}">{{ $alise->getQebulEden->full_name.' - '.$alise->getQebulEden->fin }}</td>
                                        <td class="tarix"
                                            data-id="{{ $alise->id }}">{{ \Carbon\Carbon::parse($alise->sifaris_verilme_tarixi)->format('d-m-Y') }}</td>
                                        <td class="catdirilma_saytinda_beyan_olunma"
                                            data-id="{{ $alise->id }}">{{ $alise->catdirilma_saytinda_beyan_olunma == 0 ? 'Olunmayıb' : 'Olunub' }}</td>
                                        <td class="catdirilma_qiymeti"
                                            data-id="{{ $alise->id }}">{{ $alise->catdirilma_qiymeti }}</td>
                                        <td class="gomruk_saytinda_beyan_olunma"
                                            data-id="{{ $alise->id }}">{{ $alise->gomruk_saytinda_beyan_olunma == 0 ? 'Olunmayıb' : 'Olunub' }}</td>
                                        <td class="gomruk_rusumu"
                                            data-id="{{ $alise->id }}">{{ $alise->gomruk_rusumu }}</td>
                                        <td>
                                            <div class="d-inline-flex gap-3">
                                                <button class="btn btn-outline-success"
                                                        onclick="location.href=addParameterToURL('alis_id',{{ $alise->id }})">
                                                    <i class="bi bi-pencil m-0"></i>
                                                </button>
                                                <button data-href="{{ route('alislar.destroy',$alise->id) }}" class="btn btn-outline-danger" type="submit"
                                                        onclick="remover($(this), 'Silmək istədiyinizdən əminsiniz?', 'Təsdiqlə', 'Ləğv et');">
                                                    <i class="bi bi-trash m-0"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            {{ $alises->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    </div>
                </div>
                <!-- Card end -->
            </div>
        </div>
        <!-- Content wrapper scroll end -->
        @if(request('alis_id'))
            @include('includes.modals.invoices')
        @endif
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
            @if(request('alis_id'))
                $('#stok_id').select2({
                    theme: 'bootstrap-5'
                }).val({{ $alis->stok_id }}).trigger('change');

                $('#catdirilma_statusus_id').select2({
                    theme: 'bootstrap-5'
                }).val({{ $alis->catdirilma_statusus_id }}).trigger('change');

                $("#catdirilma_statusus_id").change(function(){
                    let catdirilma_statusus_id = $(this).val();

                    if(catdirilma_statusus_id == 1){
                        $('#invoiceShowerBtn').show();
                        $('#invoiceShowerBtn').click();
                    }else{
                        $('#invoiceShowerBtn').hide();
                    }
                });

                $('#invoice_id').select2({
                    theme: 'bootstrap-5',
                    dropdownParent: $("#showInvoices")
                });

                $('#invoiceSaver').click(function(){
                    let invoice_id = $('#invoice_id').val();
                    $('#selected_invoice_id').val(invoice_id);
                    $('#closeInvoiceModalBtn').click();
                });

                $('#mehsulu_adina_qebul_eden_id').select2({
                    theme: 'bootstrap-5'
                }).val({{ $alis->mehsulu_adina_qebul_eden_id }}).trigger('change');
            @else
                $('#stok_id').select2({
                    theme: 'bootstrap-5'
                });

                $('#catdirilma_statusus_id').select2({
                    theme: 'bootstrap-5'
                });

                $('#mehsulu_adina_qebul_eden_id').select2({
                    theme: 'bootstrap-5'
                });
            @endif

            $('form').on('submit', function (e) {
                e.preventDefault();

                $.ajax({
                    url: $('#alisForm').attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function (response) {
                        @if(request('alis_id'))
                        $('.stok[data-id="' + response.id + '"]').html(response.get_stock.model + ' - ' + response.get_stock.xususiyyetler);
                        $('.status[data-id="' + response.id + '"]').html(response.get_status.name);
                        $('.birinin_qiymeti[data-id="' + response.id + '"]').html(response.birinin_qiymeti);
                        $('.count[data-id="' + response.id + '"]').html(response.count);
                        $('.full_name[data-id="' + response.id + '"]').html(response.get_qebul_eden.full_name + ' - ' + response.get_qebul_eden.fin);
                        $('.tarix[data-id="' + response.id + '"]').html(convertDate(response.sifaris_verilme_tarixi));
                        $('.catdirilma_saytinda_beyan_olunma[data-id="' + response.id + '"]').html(response.catdirilma_saytinda_beyan_olunma == 0 ? 'Olunmayıb' : 'Olunub');
                        $('.catdirilma_qiymeti[data-id="' + response.id + '"]').html(response.catdirilma_qiymeti);
                        $('.gomruk_saytinda_beyan_olunma[data-id="' + response.id + '"]').html(response.gomruk_saytinda_beyan_olunma == 0 ? 'Olunmayıb' : 'Olunub');
                        $('.gomruk_rusumu[data-id="' + response.id + '"]').html(response.gomruk_rusumu);
                        @else
                        $('#alises').prepend(`
                        <tr>
                            <td class="stok" data-id="` + response.id + `">${response.get_stock.model + ' - ' + response.get_stock.xususiyyetler}</td>
                            <td class="status" data-id="` + response.id + `">${response.get_status.name}</td>
                            <td class="birinin_qiymeti" data-id="` + response.id + `">${response.birinin_qiymeti}</td>
                            <td class="count" data-id="` + response.id + `">${response.count}</td>
                            <td class="full_name" data-id="` + response.id + `">${response.get_qebul_eden.full_name + ' - ' + response.get_qebul_eden.fin}</td>
                            <td class="tarix" data-id="` + response.id + `">${convertDate(response.sifaris_verilme_tarixi)}</td>
                            <td class="catdirilma_saytinda_beyan_olunma" data-id="` + response.id + `">${response.catdirilma_saytinda_beyan_olunma == 0 ? 'Olunmayıb' : 'Olunub'}</td>
                            <td class="catdirilma_qiymeti" data-id="` + response.id + `">${response.catdirilma_qiymeti}</td>
                            <td class="gomruk_saytinda_beyan_olunma" data-id="` + response.id + `">${response.gomruk_saytinda_beyan_olunma == 0 ? 'Olunmayıb' : 'Olunub'}</td>
                            <td class="gomruk_rusumu" data-id="` + response.id + `">${response.gomruk_rusumu}</td>
                            <td>
                                <div class="d-inline-flex gap-3">
                                    <button class="btn btn-outline-success" onclick="location.href=addParameterToURL('alis_id',${response.id})">
                                        <i class="bi bi-pencil m-0"></i>
                                    </button>
                                    <form action="/admin/xaricden-gelen-mehsullar/alislar/${response.id}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger" type="submit" onclick="remover($(this), 'Silmək istədiyinizdən əminsiniz?', 'Təsdiqlə', 'Ləğv et');">
                                            <i class="bi bi-trash m-0"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        `);

                        $('#alisForm')[0].reset();
                        @endif

                        toastr.success('Yadda saxlanıldı');
                    },
                    error: function (myErrors) {
                        $.each(myErrors.responseJSON.errors, function (key, value) {
                            toastr.error(value, 'Xəta');
                        })
                    }
                });
            });
        });

        function convertDate(dateString) {
            // Parse the date string
            let dateParts = dateString.split('-');
            let year = dateParts[0];
            let month = dateParts[1];
            let day = dateParts[2];

            // Return the new format
            return day + '-' + month + '-' + year;
        }

        function remover(myThis, title, confirmButtonText, cancelButtonText) {

            let form = myThis.closest("form");
            event.preventDefault(); // Preventing the default form submission

            Swal.fire({
                title: title,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: confirmButtonText,
                cancelButtonText: cancelButtonText
            }).then((willDelete) => {
                if (willDelete.isConfirmed) {
                    let url = myThis.attr('data-href');
                    // alert(url);
                    // form.submit(); // Submitting the form if confirmed

                    window.location.href = url;
                }
            });
        }

        function maya() {
            let birinin_qiymeti = parseFloat($('#birinin_qiymeti').val()) || 0;
            let count = parseFloat($('#count').val()) || 1;
            let catdirilma_qiymeti = parseFloat($('#catdirilma_qiymeti').val()) || 0;
            let gomruk_rusumu = parseFloat($('#gomruk_rusumu').val()) || 0;

            let result = (birinin_qiymeti * count + catdirilma_qiymeti + gomruk_rusumu) / (count || 1);

            return result.toFixed(2);
        }

        $("#birinin_qiymeti, #count, #catdirilma_qiymeti, #gomruk_rusumu").on("input", function () {
            let result = maya();
            $('#mayaDeyeri').text(result);
        });
    </script>
@endsection
