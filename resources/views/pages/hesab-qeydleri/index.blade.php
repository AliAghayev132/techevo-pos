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
                            <!-- Row start -->
                            <div class="row gx-3">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                            <tr>
                                                <th colspan="100%">
                                                    <span class="float-end">{{ $result->input_amounts - $result->output_amounts }} AZN balans</span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Əməliyyat adı</th>
                                                <th>Pul</th>
                                                <th>Təsvir</th>
                                                <th>Tarix</th>
                                            </tr>
                                            <tr>
                                                <form action="{{ route('kassa-hesabatlar.store') }}" method="post">
                                                    @csrf
                                                    <th>
                                                        <div class="row">
                                                            <div
                                                                class="col-md-{{ old('kassa_emeliyyatlari_id') == 6 ? 6 : 12 }}">
                                                                <select name="kassa_emeliyyatlari_id"
                                                                        id="kassa_emeliyyatlari_id" class="form-control"
                                                                        onchange="
                                                                        if($(this).val() == 6){
                                                                                $(this).closest('div').attr('class','col-md-6');
                                                                                $('.workersBlock').attr('class','col-md-6 workersBlock');
                                                                                $('.satis-qiymeti').css('display','block');
                                                                                $('#amount').attr('placeholder','Maya qiyməti');
                                                                        }else{
                                                                            $(this).closest('div').attr('class','col-md-12');
                                                                            $('.workersBlock').attr('class','col-md-6 workersBlock d-none');
                                                                            $('.satis-qiymeti').css('display','none');
                                                                            $('#amount').attr('placeholder','');
                                                                        }">
                                                                    <option value="">Birini seçin</option>
                                                                    @foreach($kassa_emeliyyatlaris as $kassa_emeliyyat)
                                                                        <option
                                                                            value="{{ $kassa_emeliyyat->id }}" {{ old('kassa_emeliyyatlari_id') == $kassa_emeliyyat->id ? 'selected' : '' }}>{{ $kassa_emeliyyat->emeliyyat_adi }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('kassa_emeliyyatlari_id')
                                                                <small class="text-danger">{{ $message }}</small>
                                                                @enderror
                                                            </div>
                                                            <div
                                                                class="col-md-6 workersBlock {{ old('kassa_emeliyyatlari_id') == 6 ? '' : 'd-none' }}">
                                                                <select name="user_id" id="user_id"
                                                                        class="form-control">
                                                                    <option value="">Birini seçin</option>
                                                                    @foreach($workers as $worker)
                                                                        <option
                                                                            value="{{ $worker->id }}" {{ old('user_id') == $worker->id ? 'selected' : '' }}>{{ $worker->name.' '.$worker->last_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('user_id')
                                                                <small class="text-danger">{{ $message }}</small>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="row">
                                                            <div class="form-group">
                                                                <input type="text" class="form-control" name="amount" value="{{ old('amount') }}" id="amount" placeholder="{{ old('kassa_emeliyyatlari_id') == 6 ? 'Maya qiyməti' : '' }}">
                                                                @error('amount')
                                                                <small class="text-danger">{{ $message }}</small>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="row mt-1 satis-qiymeti" style="display: {{ old('kassa_emeliyyatlari_id') == 6 ? '' : 'none' }}">
                                                            <div class="form-group">
                                                                <input type="text" class="form-control" name="satis_qiymeti" value="{{ old('satis_qiymeti') }}" placeholder="Satış qiyməti">
                                                                @error('satis_qiymeti')
                                                                <small class="text-danger">{{ $message }}</small>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <textarea name="description" id="" cols="30" rows="3"
                                                                  class="form-control">{{ old('description') }}</textarea>
                                                        @error('description')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </th>
                                                    <th>
                                                        <button class="btn btn-primary w-100" style="height: 80px"><i
                                                                class="fa fa-save"></i></button>
                                                    </th>
                                                </form>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($notes as $note)
                                                <tr>
                                                    <td>{{ $note->getOperation->emeliyyat_adi }}</td>
                                                    <td>{{ $note->getOperation->input_output == '1' ? '+' : '-'  }}{{ $note->amount }}</td>
                                                    <td>{!! $note->description !!}</td>
                                                    {{--                                                    <td>{{ \Carbon\Carbon::parse($note->create_at)->format('d-m-Y H:i') }}</td>--}}
                                                    <td>{{ $note->created_at }}</td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                        {{ $notes->links('vendor.pagination.bootstrap-4') }}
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
@endsection
