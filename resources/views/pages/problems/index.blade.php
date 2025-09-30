@extends('layouts.app')

@section('title')
    Problemlər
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
                            <ul class="list-group" id="problemList">
                                <li class="list-group-item active" aria-current="true">
                                    Problemlərin siyahısı ( Format, Ekranın dəyişdirilməsi, ... )
                                </li>
                                <li class="list-group-item">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="" id="createProblem">
                                        <button class="btn btn-success" type="button" id="createProblemBtn">
                                            <i class="fa fa-save"></i>
                                        </button>
                                    </div>
                                </li>
                                @foreach($problems as $problem)
                                    <li class="list-group-item problems" data-id="{{ $problem->id }}">
                                        <div class="custom-list">
                                            <div class="input-group">
                                                <input type="text" class="form-control problem-name" placeholder="" value="{{ $problem->name }}" data-id="{{ $problem->id }}">
                                                <button class="btn btn-success problemUpdaterBtn" type="button" data-id="{{ $problem->id }}">
                                                    <i class="fa fa-save"></i>
                                                </button>
                                            </div>
                                            <div class="ml-5px">
                                                <form action="{{ route('problems.destroy',$problem->id) }}" method="POST">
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
            $('#createProblemBtn').click(function () {
                let problem = $('#createProblem').val();

                $.ajax({
                    type : 'POST',
                    url : '{!! route('problems.store') !!}',
                    data: { problem: problem},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response){
                        let url     = '{!! route('problems.destroy', ':id') !!}'.replace(':id', response.id);
                        $('#problemList').append(`
                            <li class="list-group-item problems" data-id="${response.id}">
                                <div class="custom-list">
                                    <div class="input-group">
                                        <input type="text" class="form-control problem-name" placeholder="" value="${response.name}" data-id="${response.id}">
                                        <button class="btn btn-success problemUpdaterBtn" type="button" data-id="${response.id}">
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

                        $('#createProblem').val('');

                        toastr.success('Problem yadda saxlanıldı');
                    },
                    error : function (myErrors) {
                        $.each(myErrors.responseJSON.errors,function (key, value) {
                            toastr.error(value);
                        })
                    }
                });
            });
        });

        $(document).on('click', '.problemUpdaterBtn', function () {
            let id      = $(this).attr('data-id');
            let problem = $('.problem-name[data-id="'+id+'"]').val();
            let url     = '{!! route('problems.update', ':id') !!}'.replace(':id', id);

            $.ajax({
                type : 'PUT',
                url : url,
                data: { problem: problem},
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response){
                    toastr.success('Problem yadda saxlanıldı');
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
