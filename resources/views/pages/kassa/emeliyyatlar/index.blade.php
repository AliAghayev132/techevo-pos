@extends('layouts.app')

@section('title')
    Kassa əməliyyatları
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>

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
                                    Kassa əməliyyatları ( Kənardan komputer alış-satışı, ... )
                                </li>
                                <li class="list-group-item">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="input_output" checked="">
                                        <label class="form-check-label" for="input_output">Giriş</label>
                                    </div>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="" id="createProblem" autocomplete="off">
                                        <button class="btn btn-success" type="button" id="createProblemBtn">
                                            <i class="fa fa-save"></i>
                                        </button>
                                    </div>
                                </li>
                                @foreach($kassas as $kassa)
                                    <li class="list-group-item problems" data-id="{{ $kassa->id }}">
                                        @if($kassa->system_other == 1)
                                            @if($kassa->id != 6)
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" data-id="{{ $kassa->id }}" type="checkbox" role="switch" id="input_output_{{ $kassa->id }}" {{ $kassa->input_output == '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label" data-id="{{ $kassa->id }}" for="input_output_{{ $kassa->id }}">{{ $kassa->input_output == '1' ? 'Giriş' : 'Çıxış' }}</label>
                                                </div>
                                            @endif
                                        @endif
                                        <div class="custom-list">
                                            <div class="input-group">
                                                <input type="text" class="form-control problem-name" placeholder=""
                                                       @if($kassa->system_other == 0 || $kassa->id == 6)
                                                           disabled
                                                       @endif
                                                       value="{{ $kassa->emeliyyat_adi }}" data-id="{{ $kassa->id }}">
                                                @if($kassa->system_other == 1)
                                                    @if($kassa->id != 6)
                                                    <button class="btn btn-success problemUpdaterBtn" type="button"
                                                            data-id="{{ $kassa->id }}">
                                                        <i class="fa fa-save"></i>
                                                    </button>
                                                    @endif
                                                @endif
                                            </div>
                                            @if($kassa->system_other == 1)
                                                @if($kassa->id != 6)
                                                    <div class="ml-5px">
                                                        <form action="{{ route('kassa-emeliyatlari.destroy',$kassa->id) }}"
                                                              method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-danger show_confirm" type="submit"
                                                                    onclick="remover($(this), `Silmək istədiyinizdən əminsiniz?`, `Təsdiqlə`, `Ləğv et`);">
                                                                <i class="fa fa-times"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            @endif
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
        $(document).ready(function () {
            $('#createProblemBtn').click(function () {
                let emeliyyat_adi = $('#createProblem').val();
                let input_output  = $('#input_output').is(':checked') ? '1' : '2';

                $.ajax({
                    type: 'POST',
                    url: '{!! route('kassa-emeliyatlari.store') !!}',
                    data: {
                        emeliyyat_adi: emeliyyat_adi,
                        input_output: input_output
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        let url = '{!! route('kassa-emeliyatlari.destroy', ':id') !!}'.replace(':id', response.id);
                        $('#problemList').append(`
                            <li class="list-group-item problems" data-id="${response.id}">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="input_output_${response.id}" `+(response.input_output == '1' ? 'checked' : '')+`>
                                    <label class="form-check-label" for="input_output_${response.id}">`+(response.input_output == '1' ? 'Giriş' : 'Çıxış')+`</label>
                                </div>
                                <div class="custom-list">
                                    <div class="input-group">
                                        <input type="text" class="form-control problem-name" placeholder="" value="${response.emeliyyat_adi}" data-id="${response.id}">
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
                    error: function (myErrors) {
                        $.each(myErrors.responseJSON.errors, function (key, value) {
                            toastr.error(value);
                        })
                    }
                });
            });
        });

        $(document).on('click', '.problemUpdaterBtn', function () {
            let id = $(this).attr('data-id');
            let emeliyyat_adi = $('.problem-name[data-id="' + id + '"]').val();
            let input_output  = $('.form-check-input[data-id="'+id+'"]').is(':checked') ? '1' : '2';
            let url = '{!! route('kassa-emeliyatlari.update', ':id') !!}'.replace(':id', id);

            $.ajax({
                type : 'PUT',
                url : url,
                data: {
                    emeliyyat_adi: emeliyyat_adi,
                    input_output: input_output
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response){
                    toastr.success('Kassa əməliyyatı yadda saxlanıldı');
                },
                error : function (myErrors) {
                    $.each(myErrors.responseJSON.errors,function (key, value) {
                        toastr.error(value);
                    })
                }
            });
        });

        $(document).ready(function() {
            $('#input_output').change(function() {
                if ($(this).is(':checked')) {
                    $('label[for="input_output"]').text('Giriş');
                } else {
                    $('label[for="input_output"]').text('Çıxış');
                }
            });

            $('.form-check-input').change(function() {
                let dataId = $(this).data('id');
                let label = $('label[data-id="' + dataId + '"]');

                if ($(this).is(':checked')) {
                    label.text('Giriş');
                } else {
                    label.text('Çıxış');
                }
            });
        });
    </script>
@endsection
