@extends('layouts.app')

@section('title')
    Kateqoriyalar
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
                                            action="{{ $status ? route('catdirilma-statuslari.update',$status->id) : route('catdirilma-statuslari.store') }}"
                                            method="post">
                                            @csrf
                                            @if($status)
                                                @method('PUT')
                                            @endif
                                            <div class="row gx-3">
                                                <div class="col-md-6">
                                                    <!-- Form group start -->
                                                    <div class="mb-3">
                                                        <label for="name" class="form-label">Çatdırılma statusu</label>
                                                        <input type="text" id="name" name="name"
                                                               value="{{ old('name',$status ? $status->name : '') }}"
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
                                                                class="fa fa-{{ $status ? 'pencil' : 'plus' }}"></i>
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
                                                <th>Çatdırılma statusu</th>
                                                <th width="300"></th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($statuses as $stat)
                                                <tr>
                                                    <td class="{{ $stat->system_other == 0 ? 'bg-primary' : '' }}">{{ $stat->name }}</td>
                                                    <td class="{{ $stat->system_other == 0 ? 'bg-primary' : '' }}">
                                                        @if($stat->system_other == 1)
                                                            <div class="d-inline-flex gap-3">
                                                                <button class="btn btn-outline-success"
                                                                        onclick="location.href='{!! route('catdirilma-statuslari.index',['status_id'=>$stat->id]) !!}'">
                                                                    <i class="bi bi-pencil m-0"></i>
                                                                </button>
                                                                <form action="{{ route('catdirilma-statuslari.destroy',$stat->id) }}"
                                                                      method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button class="btn btn-outline-danger" type="submit"
                                                                            onclick="remover($(this), `Silmək istədiyinizdən əminsiniz?`, `Təsdiqlə`, `Ləğv et`);">
                                                                        <i class="bi bi-trash m-0"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        @endif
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
