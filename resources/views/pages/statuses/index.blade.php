@extends('layouts.app')

@section('title')
    Statuslar
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('back/css/problem.css') }}">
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
                            <ul class="list-group" id="statusList">
                                <li class="list-group-item active" aria-current="true">
                                    Statusların siyahısı ( Yeni, İş gedir, Təhvil verildi ... )
                                </li>
                                <li class="list-group-item">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="" id="createStatus">
                                        <button class="btn btn-success" type="button" id="createStatusBtn">
                                            <i class="fa fa-save"></i>
                                        </button>
                                    </div>
                                </li>
                                @foreach($statuses as $status)
                                    <li class="list-group-item statuses" data-id="{{ $status->id }}">
                                        <div class="custom-list">
                                            <div class="input-group">
                                                <input type="text" class="form-control status-name" placeholder="" value="{{ $status->name }}" data-id="{{ $status->id }}">
                                                <button class="btn btn-success statusUpdaterBtn" type="button" data-id="{{ $status->id }}">
                                                    <i class="fa fa-save"></i>
                                                </button>
                                            </div>
                                            <div class="ml-5px">
                                                <form action="{{ route('statuses.destroy',$status->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger show_confirm" type="submit" onclick="remover($(this), `Silmək istədiyinizdən əminsiniz?`, `Təsdiqlə`, `Ləğv et`);">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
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
    <script>
        $(document).ready(function() {
            $('#createStatusBtn').click(function () {
                let status = $('#createStatus').val();

                $.ajax({
                    type : 'POST',
                    url : '{!! route('statuses.store') !!}',
                    data: { status: status},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response){
                        let url     = '{!! route('statuses.destroy', ':id') !!}'.replace(':id', response.id);
                        $('#statusList').append(`
                            <li class="list-group-item statuses" data-id="${response.id}">
                                <div class="custom-list">
                                    <div class="input-group">
                                        <input type="text" class="form-control status-name" placeholder="" value="${response.name}" data-id="${response.id}">
                                        <button class="btn btn-success statusUpdaterBtn" type="button" data-id="${response.id}">
                                            <i class="fa fa-save"></i>
                                        </button>
                                    </div>
                                    <div class="ml-5px">
                                        <div class="ml-5px">
                                            <form action="${url}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger show_confirm" type="submit" onclick="remover($(this), 'Silmək istədiyinizdən əminsiniz?', 'Təsdiqlə', 'Ləğv et');">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        `);

                        $('#createStatus').val('');

                        toastr.success('Status yadda saxlanıldı');
                    },
                    error : function (myErrors) {
                        $.each(myErrors.responseJSON.errors,function (key, value) {
                            toastr.error(value);
                        })
                    }
                });
            });
        });

        $(document).on('click', '.statusUpdaterBtn', function () {
            let id      = $(this).attr('data-id');
            let status  = $('.status-name[data-id="'+id+'"]').val();
            let url     = '{!! route('statuses.update', ':id') !!}'.replace(':id', id);

            $.ajax({
                type : 'PUT',
                url : url,
                data: { status: status},
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response){
                    toastr.success('Status yadda saxlanıldı');
                },
                error : function (myErrors) {
                    $.each(myErrors.responseJSON.errors,function (key, value) {
                        toastr.error(value);
                    })
                }
            });
        });
    </script>
@endsection
