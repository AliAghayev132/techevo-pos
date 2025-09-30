@extends('layouts.app')

@section('title')
    Xərclərin siyahısı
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
                <div class="col-md-10 offset-md-1">
                    <!-- Card start -->
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('expenses.store') }}" method="post">
                                <div class="row">
                                    @csrf
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <select name="expense_type_id" id="expense_type_id" class="form-control">
                                                <option value="">Birini seçin</option>
                                                @foreach($expense_types as $expense_type)
                                                    <option
                                                            value="{{ $expense_type->id }}">{{ $expense_type->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('expense_type_id')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <input type="number" name="expense_amount" class="form-control"
                                                   placeholder="Xərcin miqdarı">
                                        </div>
                                        @error('expense_amount')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <input type="date" name="expense_date" class="form-control"
                                                   value="{{ date('Y-m-d') }}">
                                            <button class="btn btn-success" type="submit">
                                                <i class="fa fa-save"></i>
                                            </button>
                                        </div>
                                        @error('expense_date')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </form>

                            <hr>
                            <table class="table table-responsive">
                                <thead>
                                <tr>
                                    <form action="" method="get">
                                        <th>
                                            <select name="expense_type_id" id="expense_type_id" class="form-control">
                                                <option value="">Birini seçin</option>
                                                @foreach($expense_types as $expense_type)
                                                    <option
                                                            value="{{ $expense_type->id }}" {{ request('expense_type_id') == $expense_type->id ? 'selected' : '' }}>{{ $expense_type->name }}</option>
                                                @endforeach
                                            </select>
                                        </th>
                                        <th>
                                            <div class="input-group">
                                                <input type="date" name="expense_start_date" class="form-control"
                                                       value="{{ request('expense_start_date') }}">
                                            </div>
                                        </th>
                                        <th>
                                            <div class="input-group">
                                                <input type="date" name="expense_end_date" class="form-control"
                                                       value="{{ request('expense_end_date') }}">
                                                <button class="btn btn-success" type="submit">
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </div>
                                        </th>
                                    </form>
                                </tr>
                                <tr>
                                    <th colspan="100%">Ümumi : {{ $expenses_sum }} AZN</th>
                                </tr>
                                <tr>
                                    <th>Xərcin növü</th>
                                    <th>Xərcin miqdarı</th>
                                    <th>Tarix</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($expenses as $expense)
                                    <tr>
                                        <td>{{ $expense->getExpenseType->name }}</td>
                                        <td>{{ $expense->expense_amount }}</td>
                                        <td>{{ $expense->expense_date }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            {{ $expenses->links('vendor.pagination.bootstrap-4') }}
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

@endsection
