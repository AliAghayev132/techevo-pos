@extends('layouts.app')

@section('title')
    Müştərilər
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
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

        #customer-origin-div > .select2-container--bootstrap-5.select2-container--focus .select2-selection, .select2-container--bootstrap-5.select2-container--open .select2-selection {
            box-shadow: none !important;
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
                <div class="col-md-10 offset-md-1">
                    <!-- Card start -->
                    <div class="card">
                        <div class="card-body">
                            <div class="create-invoice-wrapper">
                                <!-- Row start -->
                                <div class="row gx-3">
                                    <div class="col-sm-12 col-12">
                                        <!-- Row start -->
                                        <form
                                            action="{{ $customer ? route('customers.update',$customer->id) : route('customers.store') }}"
                                            method="post">
                                            @csrf
                                            @if($customer)
                                                @method('PUT')
                                            @endif
                                            <div class="row">
                                                <div class="row gx-3 col-11 " style="margin-left: auto;">
                                                    <div class="col-md-6">
                                                        <!-- Form group start -->
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Müştəri adı</label>
                                                            <input type="text" id="name" name="name"
                                                                   value="{{ old('name',$customer ? $customer->name : '') }}"
                                                                   class="form-control" autocomplete="off">
                                                            @error('name')
                                                            <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <!-- Form group end -->
                                                    </div>
                                                    <div class="col-md-6">
                                                        <!-- Form group start -->
                                                        <div class="mb-3">
                                                            <label for="last_name" class="form-label">Müştəri
                                                                soyadı</label>
                                                            <input type="text" id="last_name" name="last_name"
                                                                   value="{{ old('last_name',$customer ? $customer->last_name : '') }}"
                                                                   class="form-control" autocomplete="off">
                                                            @error('last_name')
                                                            <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <!-- Form group end -->
                                                    </div>
                                                    <div class="col-md-4">
                                                        <!-- Form group start -->
                                                        <div class="mb-3">
                                                            <label for="phone" class="form-label">Telefon</label>
                                                            <input type="tel" id="phone" name="phone" maxlength="12"
                                                                   placeholder="55-555-55-55"
                                                                   value="{{ old('phone',$customer ? $customer->phone : '') }}"
                                                                   class="form-control" autocomplete="off">
                                                            @error('phone')
                                                            <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <!-- Form group end -->
                                                    </div>
                                                    <div class="col-md-4">
                                                        <!-- Form group start -->
                                                        <div class="mb-3">
                                                            <label for="birthday" class="form-label">Doğum günü</label>
                                                            <input type="date" id="birthday" name="birthday"
                                                                   value="{{ old('birthday',$customer ? \Carbon\Carbon::parse($customer->birthday)->format('Y-m-d') : '') }}"
                                                                   class="form-control" autocomplete="off">
                                                            @error('birthday')
                                                            <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <!-- Form group end -->
                                                    </div>
                                                    <div class="col-md-4">
                                                        <!-- Form group start -->
                                                        <div class="mb-3" id="customer-origin-div">
                                                            <label for="customer_origin_id"
                                                                   class="form-label">Mənbə</label>
                                                            <select name="customer_origin_id" id="customer_origin_id"
                                                                    class="form-control">
                                                                <option value="">Birini seçin</option>
                                                            </select>
                                                            @error('customer_origin_id')
                                                            <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <!-- Form group end -->
                                                    </div>
                                                </div>
                                                <div class="col-sm-auto col-auto"
                                                     style="margin-top: auto;margin-right: auto;">
                                                    <label for="dueDate" class="form-label">&nbsp;</label>
                                                    <div class="mb-3">
                                                        <button class="btn btn-primary">
                                                            <i class="fa fa-{{ $customer ? 'pencil' : 'plus' }}"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <!-- Row end -->
                                    </div>
                                </div>
                                <!-- Row end -->
                            </div>

                            <!-- Row start -->
                            <div class="row gx-3">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="customers-table">
                                            <thead>
                                            <tr>
                                                <th>Müştəri Adı</th>
                                                <th>Müştəri Soyadı</th>
                                                <th>Telefon</th>
                                                <th>Doğum günü</th>
                                                <th>Mənbə</th>
                                                <th width="140px"></th>
                                            </tr>
                                            </thead>
                                            <tbody style="cursor:all-scroll;" id="customer-tbody">
                                            @foreach($customers as $cus)
                                                <tr data-id="{{ $cus->id }}">
                                                    <td>{{ $cus->name }}</td>
                                                    <td>{{ $cus->last_name }}</td>
                                                    <td>{{ $cus->phone }}</td>
                                                    <td>{{ $cus->birthday ? \Carbon\Carbon::parse($cus->birthday)->format('d-m-Y') : '' }}</td>
                                                    <td>{{ optional($cus->getCustomerOrigins)->name }}</td>
                                                    <td class="text-center">
                                                        <div class="d-inline-flex gap-3">
                                                            <button class="btn btn-outline-success"
                                                                    onclick="location.href=addParameterToURL('customer_id',{{ $cus->id }})">
                                                                <i class="bi bi-pencil m-0"></i>
                                                            </button>
                                                            <form action="{{ route('customers.destroy',$cus->id) }}"
                                                                  method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-outline-danger" type="submit"
                                                                        onclick="remover($(this), `Silmək istədiyinizdən əminsiniz?`, `Təsdiqlə`, `Ləğv et`);">
                                                                    <i class="bi bi-trash m-0"></i>
                                                                </button>
                                                            </form>
                                                            <button class="btn btn-outline-success recep-info"
                                                                    data-id="{{ $cus->id }}">
                                                                <i class="fa-solid fa-receipt m-0"></i>
                                                            </button>
                                                            <button class="btn btn-outline-success ticket-info"
                                                                    data-id="{{ $cus->id }}">
                                                                <i class="bi bi-ticket-detailed-fill m-0"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>

                                        {{ $customers->links('vendor.pagination.bootstrap-5') }}
                                        <button type="button" class="d-none"
                                                id="receipts-info-modal" data-bs-toggle="modal"
                                                data-bs-target="#receiptsInfoModalCenteredScrollable">
                                        </button>
                                        <button type="button" class="d-none"
                                                id="tickets-info-modal" data-bs-toggle="modal"
                                                data-bs-target="#ticketsInfoModalCenteredScrollable">
                                        </button>

                                    </div>
                                </div>
                            </div>
                            <!-- Row end -->
                        </div>
                    </div>
                </div>

                @include('includes.modals.receipts_info')
                @include('includes.modals.tickets_info')
                <!-- Card end -->
            </div>
        </div>
        <!-- Content wrapper scroll end -->

        @include('includes.footer')
    </div>
    <!-- Main container end -->


    <!-- Page wrapper end -->
@endsection



@section('js')
    <script src="{{ asset('back/js/open-center-window.js') }}"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"
            integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/i18n/az.min.js"
            integrity="sha512-5h/4MstAOhpL8LHF6e7tTEv31xdr5wY7JL9w7nqOI2zs/tL1ofuRfX+g+RwJ7l/3xc5cIAeLMLne6m+QYX67hg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/i18n/en.min.js"
            integrity="sha512-IS4cS3xCf0ASMwMgYwIo/fiAz3UCorMca4XSHGAEIvd/Qzy0SBez7HtLrKrjzGdKjAwPBS0B7yEi3zxVIcCXKA=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function () {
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

            const currentSelectIdFunc = (select2_id, name, id) => {
                let option = new Option(name, id, true, true);
                $(`#select2_id`).append(option).trigger('change');
                $(`#${select2_id}`).append(option).trigger('change');

                setTimeout(function () {
                    $(`#select2-${select2_id}-container`).html(name);
                }, 300);
            }
            let customer = {{ json_encode($customer->id ?? null) }};

            if (customer !== null) {
                currentSelectIdFunc('customer_origin_id', '{{ $customer->getCustomerOrigins->name ?? '' }}', '{{ $customer->getCustomerOrigins->id ?? '' }}')
            }

            $('#phone').on('input', function (e) {
                let x = $(this).val().replace(/\D/g, '').match(/(\d{0,2})(\d{0,3})(\d{0,2})(\d{0,2})/);
                $(this).val(!x[2] ? x[1] : x[1] + '-' + x[2] + (x[3] ? '-' + x[3] : '') + (x[4] ? '-' + x[4] : ''));
            });
        })

        function remover(myThis, title, confirmButtonText, cancelButtonText) {
            let form = myThis.closest("form");
            event.preventDefault();
            Swal.fire({
                title: title,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: confirmButtonText,
                cancelButtonText: cancelButtonText
            })
                .then((willDelete) => {
                    if (willDelete.isConfirmed) {
                        form.submit();
                    }
                });
        }

        $(document).on('click', '.recep-info', async (e) => {
            e.preventDefault();
            let customerId = $(e.currentTarget).attr('data-id');
            const receiptsInfoTableTbody = $("#receipts-info-table-tbody")
            receiptsInfoTableTbody.html('');
            $("#receipts-no-div").addClass('d-none');
            let i = 1;
            $("#receipts-info-modal").click();

            try {
                const response = await $.ajax({
                    type: "GET",
                    url: "{!! route('receipts') !!}",
                    data: {
                        'customer_id': customerId
                    },
                });

                let receipts = response;

                if (receipts.length === 0) {
                    $("#receipts-no-div").removeClass('d-none');
                }

               let customerName = $(`#customer-tbody tr[data-id=${customerId}] td:nth-child(1)`).html();
               let customerLastName =  $(`#customer-tbody tr[data-id=${customerId}] td:nth-child(2)`).html();

                $("#customer-modal-title").html(customerName + ' ' + customerLastName);

                $.each(receipts, function (key, value) {
                    let url = '{!! route('sale.index',['receipt_no'=> 'receiptNo','follow'=>true]) !!}';
                    url = url.replace('receiptNo',value.receipt_no)
                    receiptsInfoTableTbody.append(`
                            <tr>
                              <td class="text-center align-middle">${i++}</td>
                              <td class="text-center align-middle">
                                  ${value.full_name ?? ''}
                              </td>
                              <td class="text-center align-middle">
                                  ${value.created_at ?? ''}
                              </td>
                               <td class="text-center">
                                     <a href="javascript:void(0)" class="btn btn-primary stock-editor m-1"
                                        onclick="openCenteredWindow('${url}','',1000,1000)">
                                         <i class="fa fa-eye"></i>
                                     </a>
                               </td>
                            </tr>
                          `);
                });

            } catch (response) {
                let errors = response?.responseJSON?.error;
                toastr.error(errors, 'Xəta Verdi');
            }
        })

        $(document).on('click', '.ticket-info', async (e) => {
            e.preventDefault();
            let customerId = $(e.currentTarget).attr('data-id');
            const ticketsInfoTableTbody = $("#tickets-info-table-tbody")
            ticketsInfoTableTbody.html('');
            $("#tickets-no-div").addClass('d-none');
            let i = 1;
            $("#tickets-info-modal").click();

            try {
                const response = await $.ajax({
                    type: "GET",
                    url: "{!! route('tickets.index') !!}",
                    data: {
                        'customer_id': customerId
                    },
                });

                let tickets = response;

                if (tickets.length === 0) {
                    $("#tickets-no-div").removeClass('d-none');
                }

                console.log(tickets);

                let customerName = $(`#customer-tbody tr[data-id=${customerId}] td:nth-child(1)`).html();
                let customerLastName =  $(`#customer-tbody tr[data-id=${customerId}] td:nth-child(2)`).html();

                $("#customer-modal-title2").html(customerName + ' ' + customerLastName);

                $.each(tickets, function (key, value) {
                    let problemName = '';
                    $.each(value.get_works, function (index, work) {
                        console.log(work)
                        problemName += `${work.get_problem.name}`;

                        problemName += (index < value.get_works.length - 1 ? ' | ' : '')
                    });

                    ticketsInfoTableTbody.append(`
                            <tr>
                              <td class="text-center align-middle">${i++}</td>
                              <td class="text-center align-middle">
                                  ${value.get_worker ? value.get_worker.name + ' ' + value.get_worker.last_name : ''}
                              </td>
                              <td class="tel text-center align-middle">
                                    <a href="tel:+{{ config('app.tel_prefix') }}${value.get_customer.phone}">+{{ config('app.tel_prefix') }}${value.get_customer.phone}</a>
                              </td>
                              <td class="tel text-center align-middle">
                                  ${problemName}
                              </td>
                              <td class="tel text-center align-middle">
                                    <span class="badge shade-red">${value.get_status.name}</span>
                              </td>
                              <td class="tel text-center align-middle">
                                    ${value.cost ? value.cost : ''}
                              </td>
                             <td class="tel text-center align-middle">
                                    ${value.maya ? value.maya : ''}
                              </td>
                             <td class="text-center align-middle">
                                <span class="badge shade-green">${value.created_formatted_date ?? ''}</span>
                             </td>
                            </tr>
                          `);
                });

            }
            catch (response) {
                let errors = response?.responseJSON?.error;
                toastr.error(errors, 'Xəta Verdi');
            }
        })
    </script>

    <script>
        $(function () {
            $("#customers-table tbody").sortable({
                placeholder: "ui-state-highlight",
                update: function (event, ui) {
                    let order_no = $(this).sortable('toArray', {attribute: 'data-id'});
                    $.ajax({
                        url: '{{ route("customers.reorder") }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            order_no: order_no
                        },
                        success: function (response) {
                            toastr.success('Müştərilər yenidən sıralandı');
                        }
                    });
                }
            }).disableSelection();
        });
    </script>
@endsection
