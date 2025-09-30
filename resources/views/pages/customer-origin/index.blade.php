@extends('layouts.app')

@section('title')
    Mənbələr
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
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
                <div class="col-md-8 offset-md-2">
                    <!-- Card start -->
                    <div class="card">
                        <div class="card-body">
                            <div class="create-invoice-wrapper">
                                <!-- Row start -->
                                <div class="row gx-3">
                                    <div class="col-sm-12 col-12">
                                        <!-- Row start -->
                                        <form
                                            action="{{ $customer_origin ? route('customer-origins.update',['customer_origin' => $customer_origin->id ]) : route('customer-origins.store') }}"
                                            method="post">
                                            @csrf
                                            @if($customer_origin)
                                                @method('PUT')
                                            @endif
                                            <div class="row gx-3">
                                                <div class="col-md-6">
                                                    <!-- Form group start -->
                                                    <div class="mb-3">
                                                        <label for="name" class="form-label">Mənbə</label>
                                                        <input type="text" id="name" name="name"
                                                               value="{{ old('name',$customer_origin ? $customer_origin->name : '') }}"
                                                               class="form-control" autocomplete="off">
                                                        @error('name')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <!-- Form group end -->
                                                </div>
                                                <div class="col-sm-4 col-12">
                                                    <label for="dueDate" class="form-label">&nbsp;</label>
                                                    <div class="mb-3">
                                                        <button class="btn btn-primary"><i
                                                                class="fa fa-{{ $customer_origin ? 'pencil' : 'plus' }}"></i>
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
                                        <table class="table table-bordered">
                                            <thead>
                                            <tr>
                                                <th width="100%">Mənbə</th>
                                                <th></th>
                                            </tr>
                                            </thead>
                                            <tbody style="cursor:all-scroll;">
                                            @foreach($customer_origins as $origin)
                                                <tr data-id="{{ $origin->id }}">
                                                    <td>{{ $origin->name }}</td>
                                                    <td>
                                                        <div class="d-inline-flex gap-3">
                                                            <button class="btn btn-outline-success"
                                                                    onclick="location.href='{!! route('customer-origins.index',['customer_origin_id' => $origin->id]) !!}'">
                                                                <i class="bi bi-pencil m-0"></i>
                                                            </button>
                                                            <form action="{{ route('customer-origins.destroy',$origin->id) }}"
                                                                  method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-outline-danger" type="submit"
                                                                        onclick="remover($(this), `Silmək istədiyinizdən əminsiniz?`, `Təsdiqlə`, `Ləğv et`);">
                                                                    <i class="bi bi-trash m-0"></i>
                                                                </button>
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
                            <!-- Row end -->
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
    <script src="{{ asset('back/js/open-center-window.js') }}"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script>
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
    </script>

    <script>
        $(function() {
            $(".table tbody").sortable({
                placeholder: "ui-state-highlight",
                update: function(event, ui) {
                    let order_no = $(this).sortable('toArray', { attribute: 'data-id' });
                    $.ajax({
                        url: '{{ route("customer-origins.reorder") }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            order_no: order_no
                        },
                        success: function(response) {
                            toastr.success('Mənbəlar yenidən sıralandı');
                        }
                    });
                }
            }).disableSelection();
        });
    </script>
@endsection
