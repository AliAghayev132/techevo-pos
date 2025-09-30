@extends('layouts.app')

@section('title')
    Fakturalar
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
                        <div class="card-body">
                            <div class="create-invoice-wrapper">
                                <!-- Row start -->
                                <div class="row gx-3">
                                    <div class="col-sm-12 col-12">
                                        <!-- Row start -->
                                        <form
                                            action="{{ $qebul_eden ? route('mehsulu-adina-qebul-edenler.update',$qebul_eden->id) : route('mehsulu-adina-qebul-edenler.store') }}"
                                            method="post">
                                            @csrf
                                            @if($qebul_eden)
                                                @method('PUT')
                                            @endif
                                            <div class="row gx-3">
                                                <div class="col-sm-4 col-12">
                                                    <!-- Form group start -->
                                                    <div class="mb-3">
                                                        <label for="full_name" class="form-label">Tam ad</label>
                                                        <input type="text" id="full_name" name="full_name"
                                                               value="{{ old('full_name',$qebul_eden ? $qebul_eden->full_name : '') }}"
                                                               class="form-control" autocomplete="off">
                                                        @error('full_name')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <!-- Form group end -->
                                                </div>
                                                <div class="col-sm-4 col-12">
                                                    <!-- Form group start -->
                                                    <div class="mb-3">
                                                        <label for="fin" class="form-label">FİN</label>
                                                        <input type="text" name="fin"
                                                               class="form-control"
                                                               id="fin"
                                                               value="{{ old('fin',$qebul_eden ? $qebul_eden->fin : '') }}"
                                                               autocomplete="off"
                                                        >
                                                        @error('fin')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                    <!-- Form group end -->
                                                </div>
                                                <div class="col-sm-4 col-12">
                                                    <label for="dueDate" class="form-label">&nbsp;</label>
                                                    <div class="mb-3">
                                                        <button class="btn btn-primary"><i
                                                                class="fa fa-{{ $qebul_eden ? 'pencil' : 'plus' }}"></i>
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
                                                <th>Tam ad</th>
                                                <th>FİN</th>
                                                <th width="300"></th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($qebul_edenler as $qebul_eden)
                                                <tr>
                                                    <td>{{ $qebul_eden->full_name }}</td>
                                                    <td>{{ $qebul_eden->fin }}</td>
                                                    <td>
                                                        <div class="d-inline-flex gap-3">
                                                            <button class="btn btn-outline-success"
                                                                    onclick="location.href='{!! route('mehsulu-adina-qebul-edenler.index',['qebul_eden_id'=>$qebul_eden->id]) !!}'">
                                                                <i class="bi bi-pencil m-0"></i>
                                                            </button>
                                                            <form action="{{ route('mehsulu-adina-qebul-edenler.destroy',$qebul_eden->id) }}"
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
@endsection
