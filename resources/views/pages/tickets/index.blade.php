@extends('layouts.app')

@section('title')
    Ticketlər
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('back/css/problem.css') }}">
    <link rel="stylesheet" href="{{ asset('back/css/ticket-form-off-canvas.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"
          integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-5-theme/1.3.0/select2-bootstrap-5-theme.min.css"
          integrity="sha512-z/90a5SWiu4MWVelb5+ny7sAayYUfMmdXKEAbpj27PfdkamNdyI3hcjxPxkOPbrXoKIm7r9V2mElt5f1OtVhqA=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <style>
        .select2-container--bootstrap-5.select2-container--focus .select2-selection, .select2-container--bootstrap-5.select2-container--open .select2-selection {
            box-shadow: none !important;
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
                        <button type="button" class="btn btn-info"
                                onclick="$('#ticket_id').val('');$('#addTicketFormButtonShower').click();">
                            <i class="bi bi-plus-square"></i>
                        </button>

                        @include('includes.add-ticket-form')
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered m-0">
                                    <thead>
                                    <tr>
                                        <th>İşçi</th>
                                        <th>Müştəri</th>
                                        <th>Mənbə</th>
                                        <th>Tel</th>
                                        <th>Problem</th>
                                        <th>Status</th>
                                        <th>Qiymət</th>
                                        <th>Maya</th>
                                        <th>Tarix</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody id="ticketsList">
                                    @foreach($tickets as $ticket)
                                        <tr>
                                            <td class="worker-full-name"
                                                data-id="{{ $ticket->id }}">{{ $ticket->getWorker->name.' '.$ticket->getWorker->last_name }}</td>
                                            <td class="customer-full-name"
                                                data-id="{{ $ticket->id }}">{{ $ticket->getCustomer->name.' '.$ticket->getCustomer->last_name }}</td>
                                            <td class="customer-origin-name"
                                                data-id="{{ $ticket->id }}">{{ $ticket->getCustomerOrigin->name ?? '- - -' }}</td>
                                            <td class="tel" data-id="{{ $ticket->id }}"><a
                                                    href="tel:+{{ config('app.tel_prefix').$ticket->getCustomer->phone }}">+{{ config('app.tel_prefix').$ticket->getCustomer->phone }}</a>
                                            </td>
                                            <td class="problem-name" data-id="{{ $ticket->id }}">
                                                @foreach($ticket->getWorks as $work)
                                                    {{ $work->getProblem->name }}
                                                    @if(!$loop->last)
                                                        |
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td><span class="badge status-name"
                                                      data-id="{{ $ticket->id }}"
                                                      style="background-color:
                                                      @if($ticket->status_id == 1)
                                                        green
                                                      @elseif($ticket->status_id == 2)
                                                        red
                                                      @elseif($ticket->status_id == 3 || $ticket->status_id == 4)
                                                        yellow
                                                      @else
                                                        blue
                                                      @endif
                                                      
                                                      "
                                                      >{{ $ticket->getStatus->name }}</span>
                                            </td>
                                            <td class="cost" data-id="{{ $ticket->id }}">{{ $ticket->cost }}</td>
                                            <td class="maya" data-id="{{ $ticket->id }}">{{ $ticket->maya }}</td>
                                            <td><span class="badge shade-green ticket-created_at"
                                                      data-id="{{ $ticket->id }}">{{ $ticket->created_at }}</span></td>
                                            <td>
                                                <button class="btn btn-primary ticket" data-id="{{ $ticket->id }}"><i
                                                        class="fa fa-pen"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>

                            </div>
                        </div>
                        <div class="d-flex justify-content-end mb-3">
                            {!! $tickets->links('pagination::bootstrap-4') !!}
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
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
        CKEDITOR.replace('description', {
            language: '{{ app()->getLocale() }}',
            filebrowserImageBrowseUrl: $('#rootUrl').val() + '/laravel-filemanager?type=Images',
            filebrowserImageUploadUrl: $('#rootUrl').val() + '/laravel-filemanager/upload?type=Images&_token={!! csrf_token() !!}',
            filebrowserBrowseUrl: $('#rootUrl').val() + '/laravel-filemanager?type=Files',
            filebrowserUploadUrl: $('#rootUrl').val() + '/laravel-filemanager/upload?type=Files&_token={!! csrf_token() !!}',
            toolbarGroups: [
                {name: 'basicstyles', groups: ['basicstyles', 'cleanup']},
                {name: 'paragraph', groups: ['list', 'indent', 'blocks', 'align', 'bidi']},
                {name: 'insert'},
                {name: 'forms'},
                {name: 'styles'},
                {name: 'colors'},
                {name: 'tools'}
            ],
        });

        $(document).ready(function () {
            $("#customer_origin_id").select2({
                dropdownParent: $('#staticBackdrop'),
                language: "az",
                allowClear: true,
                width: '100%',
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

            $("#problem_id").select2({
                dropdownParent: $('#staticBackdrop'),
                language: "az",
                width: '100%',
                placeholder: 'Birini seçin',
                theme: "bootstrap-5",
                closeOnSelect: false,
                allowClear: true,
            });

            const currentSelectIdFunc = (select2_id, name, id) => {
                let option = new Option(name, id, true, true);
                $(`#select2_id`).append(option).trigger('change');
                $(`#${select2_id}`).append(option).trigger('change');

                setTimeout(function () {
                    $(`#select2-${select2_id}-container`).html(name);
                }, 300);
            }

            $('#phoneSearch').click(function () {
                let phone = $('#phone').val().trim();
                if (!phone)
                    return false;

                let url = '{!! route('customers.show', ':id') !!}'.replace(':id', 'id');

                $.ajax({
                    type: "GET",
                    url: url,
                    data: {phone: phone},
                    success: function (response) {
                        $('#name').val(response.name);
                        $('#last_name').val(response.last_name);
                        $('#birthday').val(response.birthday);

                        if (response.get_customer_origins != null) {
                            currentSelectIdFunc('customer_origin_id', response.get_customer_origins.name, response.get_customer_origins.name);
                        }
                    }
                });
            });

            $('#saveTicket').click(function () {
                $(this).prop('disabled', true);
                let ticket_id = $('#ticket_id').val();
                let ticketForm = document.getElementById("ticketForm");
                let data = new FormData(ticketForm);
                data.append('description', CKEDITOR.instances['description'].getData());
                $.ajax({
                    url: '{!! route('tickets.store') !!}',
                    data: data,
                    cache: false,
                    processData: false,
                    contentType: false,
                    type: 'POST',
                    success: function (response) {
                        let ticket = response.ticket;
                        if (ticket_id == '') {
                            let problemName = '';
                            $.each(ticket.get_works, function (index, work) {
                                problemName += `${work.get_problem.name}`;

                                problemName += (index < ticket.get_works.length - 1 ? ' | ' : '')
                            });

                            $('#ticketsList').prepend(`
                            <tr>
                                <td class="worker-full-name" data-id="${ticket.id}">${ticket.get_worker.name} ${ticket.get_worker.last_name}</td>
                                <td class="customer-full-name" data-id="${ticket.id}">${ticket.get_customer.name} ${ticket.get_customer.last_name}</td>
                                <td class="customer-origin-name" data-id="${ticket.id}">${ticket.get_customer_origin !== null ? ticket.get_customer_origin.name : '- - -'}</td>
                                <td class="tel" data-id="${ticket.id}"><a href="tel:+{{ config('app.tel_prefix') }}${ticket.get_customer.phone}">+{{ config('app.tel_prefix') }}${ticket.get_customer.phone}</a></td>
                                <td class="problem-name" data-id="${ticket.id}">${problemName}</td>
                                <td><span class="badge shade-red status-name" data-id="${ticket.id}">${ticket.get_status.name}</span></td>
                                <td class="cost" data-id="${ticket.id}">${ticket.cost}</td>
                                <td class="maya" data-id="${ticket.id}">${ticket.maya}</td>
                                <td><span class="badge shade-green ticket-created_at" data-id="${ticket.id}">${isoToDmyHis(ticket.created_at)}</span></td>
                                <td>
                                    <button class="btn btn-primary ticket" data-id="${ticket.id}"><i class="fa fa-pen"></i></button>
                                </td>
                            </tr>
                        `);
                        } else {
                            $('#ticket_id').val('');
                            $('.worker-full-name[data-id="' + ticket.id + '"]').html(`${ticket.get_worker.name} ${ticket.get_worker.last_name}`);
                            $('.customer-full-name[data-id="' + ticket.id + '"]').html(`${ticket.get_customer.name} ${ticket.get_customer.last_name}`);
                            $('.customer-origin-name[data-id="' + ticket.id + '"]').html(`${ticket.get_customer_origin !== null ? ticket.get_customer_origin.name : '- - -'}`);
                            $('.tel[data-id="' + ticket.id + '"]').html(`<a href="tel:+{{ config('app.tel_prefix') }}${ticket.get_customer.phone}">+{{ config('app.tel_prefix') }}${ticket.get_customer.phone}</a>`);

                            let problemName = '';
                            $.each(ticket.get_works, function (index, work) {
                                problemName += `${work.get_problem.name}`;

                                problemName += (index < ticket.get_works.length - 1 ? ' | ' : '')
                            });
                            $('.problem-name[data-id="' + ticket.id + '"]').html(problemName);


                            $('.cost[data-id="' + ticket.id + '"]').html(`${ticket.cost}`);
                            $('.maya[data-id="' + ticket.id + '"]').html(`${ticket.maya}`);
                            $('.status-name[data-id="' + ticket.id + '"]').html(`${ticket.get_status.name}`);
                        }
                        $('.btn-close').click();

                        $('#ticketForm')[0].reset();
                        CKEDITOR.instances['description'].setData('');
                        $('#saveTicket').prop('disabled', false);
                        toastr.success('Ticket yadda saxlanıldı');
                    },
                    error: function (myErrors) {
                        $.each(myErrors.responseJSON.errors, function (key, error) {
                            toastr.error(error);
                        });
                        $('#saveTicket').prop('disabled', false);
                    }
                });
            });

            $(document).on('click', '.ticket', function () {
                let ticket_id = $(this).attr('data-id');
                $('#ticket_id').val(ticket_id);

                let url = '{!! route('tickets.show', ':id') !!}'.replace(':id', ticket_id);

                $.ajax({
                    type: "GET",
                    url: url,
                    success: function (ticket) {
                        $('#phone').val(ticket.get_customer.phone);
                        $('#name').val(ticket.get_customer.name);
                        $('#last_name').val(ticket.get_customer.last_name);
                        $('#birthday').val(ticket.get_customer.birthday);

                        if (ticket.get_customer_origin != null) {
                            currentSelectIdFunc('customer_origin_id', ticket.get_customer_origin.name, ticket.get_customer_origin.id);
                        }

                        const problemIds = ticket.get_works.map(work => work.problem_id);

                        $('#problem_id').val(problemIds).trigger('change');

                        $('#status_id option[value=' + ticket.status_id + ']').removeAttr('selected').attr('selected', 'selected');
                        $('#cost').val(ticket.cost);
                        $('#maya').val(ticket.maya);
                        CKEDITOR.instances['description'].setData(ticket.description);
                    }
                });

                $('#addTicketFormButtonShower').click();
            });

            function isoToDmyHis(isoString) {
                const date = new Date(isoString);

                const d = String(date.getDate()).padStart(2, '0');
                const m = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero based
                const y = date.getFullYear();

                const H = String(date.getHours()).padStart(2, '0');
                const i = String(date.getMinutes()).padStart(2, '0');
                const s = String(date.getSeconds()).padStart(2, '0');

                return `${y}-${m}-${d} ${H}:${i}:${s}`;
            }

        });
    </script>
@endsection
