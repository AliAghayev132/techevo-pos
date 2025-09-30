@extends('layouts.app')

@section('title')
    Məhsullar
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@endsection

@section('content')
    <!-- Page wrapper start -->
    <div class="page-wrapper">

        @include('includes.header')

        <!-- Main container start -->
        <div class="main-container">

            @if(auth()->user()->role_id != 3)
                @include('includes.sidebar')
            @endif

            <!-- Content wrapper scroll start -->
            <div class="content-wrapper-scroll">
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Ad Soyad</th>
                                <th>Email</th>
                                <th>Bloklanıbmı?</th>
                                <th>Şifrə</th>
                                <th>Kənardan satışları</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($workers as $worker)
                                    <tr>
                                        <td>{{ $worker->name.' '.$worker->last_name }}</td>
                                        <td>{{ $worker->email }}</td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input workers" id="workerBlocker{{ $worker->id }}" type="checkbox" role="switch" data-id="{{ $worker->id }}" {{ $worker->is_blocked == 1 ? 'checked' : '' }}>
                                                <label class="form-check-label" for="workerBlocker{{ $worker->id }}"><span class="block-text" data-id="{{ $worker->id }}">{{ $worker->is_blocked == 1 ? 'Bəli' : 'Xeyr' }}</span></label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input type="text" class="form-control password" data-id="{{ $worker->id }}">
                                                <button class="btn btn-outline-secondary passwordBtn" type="button" data-id="{{ $worker->id }}">
                                                    <i class="fa fa-save"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            <a class="btn btn-primary" href="{{ route('workers.hesabatlari',$worker->id) }}"><i class="fa fa-eye"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @include('includes.footer')
            </div>
            <!-- Main container end -->

        </div>
        <!-- Page wrapper end -->
@endsection

@section('js')
<script>
    $(document).ready(function(){
        $('.workers').change(function () {
            let id = $(this).attr('data-id');
            let checked = $(this).prop('checked') ? 1 : 0;

            $.ajax({
                url: '{!! route('workers.blocker') !!}',
                type: 'POST',
                data: {
                    id: id,
                    checked: checked,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success : function () {
                    if(checked == 1){
                        toastr.success('İşçi blok edildi');
                        $('.block-text[data-id="'+id+'"]').html('Bəli');
                    }else{
                        toastr.success('İşçi blokdan çıxarıldı');
                        $('.block-text[data-id="'+id+'"]').html('Xeyr');
                    }
                },
                error : function (myErrors) {
                    $.each(myErrors.responseJSON.errors,function (key, value) {
                        toastr.error(value);
                    })
                }
            });
        });

        $('.passwordBtn').click(function () {
            let id = $(this).attr('data-id');
            let password = $('.password[data-id="'+id+'"]').val();

            $.ajax({
                url: '{!! route('workers.blocker') !!}',
                type: 'POST',
                data: {
                    action: 'passwordUpdate',
                    id: id,
                    password: password,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success : function () {
                    $('.password[data-id="'+id+'"]').val(null);
                    toastr.success('Şifrə uğurla dəyişdirildi');
                },
                error : function (myErrors) {
                    $.each(myErrors.responseJSON.errors,function (key, value) {
                        toastr.error(value);
                    })
                }
            });
        });
    });
</script>
@endsection
