@extends('layouts.app')

@section('title')
    Əsas səhifə
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('back/css/noter.css?v=1') }}"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function removeNote(myThis, title, confirmButtonText, cancelButtonText) {
            let id =  myThis.attr('data-id');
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
                        $.ajax({
                            url: '{!! route('note.store') !!}',
                            type: 'POST',
                            data: {
                                id: id,
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                action: 'delete'
                            },
                            success: function (response) {
                                $('.note-container[data-id="'+id+'"]').remove();
                                toastr.success(response.message);
                            },
                            error: function (myErrors) {
                                $.each(myErrors.responseJSON.errors, function (key, value) {
                                    toastr.error(value, 'Xəta');
                                })
                            }
                        });
                    }
                });
        }
    </script>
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
                <!-- Content wrapper start -->
                <div class="content-wrapper">
                    <!-- Row start -->
                    <div class="row gx-3">
                        <div class="col-xxl-12 col-sm-12 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <!-- Row start -->
                                    <div class="row g-5">
                                        <div class="col-sm-6 col-12 v-separator">
                                            <div class="card-title">Başla</div>
                                            <div class="d-flex justify-content-between">
                                                <div class="mt-auto">
                                                    <input type="date" name="start"
                                                           value="{{ request('start') ? \Carbon\Carbon::parse(request('start'))->format('Y-m-d') : '' }}">
                                                </div>
                                                <div id="sparkline1"></div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-12">
                                            <div class="card-title">Son</div>
                                            <div class="d-flex justify-content-between">
                                                <div class="mt-auto">
                                                    <input type="date" name="end"
                                                           value="{{ request('end') ? \Carbon\Carbon::parse(request('end'))->format('Y-m-d') : '' }}">
                                                </div>
                                                <div id="sparkline1"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="card">
                                                <table class="table table-bordered">

                                                    <tr>
                                                        <td></td>
                                                        <td>Tarix</td>
                                                        <!--<td>Ümumi-->
                                                        <!--    maya(AZN)-->
                                                        <!--</td>-->
                                                        <td style="background-color: #9a4b54;color: #FFFFFF">
                                                            Satış(AZN)
                                                        </td>
                                                        <td style="background-color: #8a2be2;color: #FFFFFF">Satılmış
                                                            malların maya dəyəri
                                                        </td>
                                                        <td style="background-color: #2b34e2;color: #FFFFFF">Endirim(AZN)</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Son</td>
                                                        <td>{{ request('start') ? \Carbon\Carbon::parse(request('end'))->format('d-m-Y') : date('d-m-Y') }}</td>
                                                        <!--<td>{{ $mayaEnd ? $mayaEnd : 0  }}</td>-->
                                                        <td style="background-color: #9a4b54;color: #FFFFFF">{{ $saleEnd ? $saleEnd : 0 }}</td>
                                                        <td style="background-color: #8a2be2;color: #FFFFFF">{{ $t2_saled_cost }}</td>
                                                        <td rowspan="3" style="background-color: #2b34e2;color: #FFFFFF">{{ $discount }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Başlanğıc</td>
                                                        <td>{{ request('start') ? \Carbon\Carbon::parse(request('start'))->format('d-m-Y') : 'Başlanğıc' }}</td>
                                                        <!--<td>{{ $mayaStart ? $mayaStart : 0  }}</td>-->
                                                        <td style="background-color: #9a4b54;color: #FFFFFF">{{ $saleStart ? $saleStart : 0 }}</td>
                                                        <td style="background-color: #8a2be2;color: #FFFFFF">{{ $t1_saled_cost }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Fərq</td>
                                                        <td></td>
                                                        <!--<td>{{ $mayaEnd - $mayaStart }}</td>-->
                                                        <td style="background-color: #9a4b54;color: #FFFFFF">{{ $saleEnd - $saleStart }}</td>
                                                        <td style="background-color: #8a2be2;color: #FFFFFF">{{ $t2_saled_cost -$t1_saled_cost }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td colspan="3"><b>Qazanc</b>
                                                            : {{ $saleEnd - $saleStart - ($t2_saled_cost - $t1_saled_cost) - $discount  }}
                                                            AZN
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Row end -->
                                </div>
                            </div>
                            <!-- Row start -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="card d-flex justify-content-between flex-row p-3">
                                            <div class="me-2">
                                                <p>Satış işçilər üzrə</p>
                                                <div id="sparkline4">
                                                    <b for="">Daxili satış</b>
                                                    <ul class="">
{{--                                                        @dd($results)--}}
                                                        @foreach ($results as $result)
                                                            <li class="list-group-item">{{ $result->full_name .' '.$result->total_amount. ' AZN satış etdi' }}</li>
                                                        @endforeach
                                                    </ul>
                                                    <hr>
                                                    <b for="">Kənardan satış</b>
                                                    <ul>
                                                        @foreach ($kenar_results as $kenar_result)
                                                            <li class="list-group-item">{{ $kenar_result->full_name .' '.$kenar_result->total_satis. ' AZN satış / '.$kenar_result->kenar_profit.' AZN mənfəət' }}</li>
                                                        @endforeach
                                                    </ul>
                                                    <hr>
                                                    <b for="">Xidmətlərdən gələn gəlir</b>
                                                    <p>{{ $income }} AZN</p>
                                                    <hr>
                                                    <b for="">Laptopdan gələn gəlir</b>
                                                    <p>{{ $laptop_qazanc }}({{ $laptop_qazanc - $laptop_discount }}) AZN</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="card d-flex justify-content-between flex-row p-3">
                                            <div class="me-2">
                                                <p>Xərclər</p>
                                                <h3>{{ $expenses_sum }} AZN</h3>
                                            </div>
                                            <div id="sparkline3"></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="card d-flex justify-content-between flex-row p-3">
                                            <div class="me-2">
                                                <p>Qalan məhsulun maya dəyəri</p>
                                                <h3>{{ $totalMaya - $totalSatilmisMalinMayaDeyeri }} AZN</h3>
                                            </div>
                                            <div id="sparkline4"></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="card d-flex justify-content-between flex-row p-3">
                                            <div class="me-2">
                                                <p>Kassa</p>
                                                <h3>{{ $kassa->input_amounts - $kassa->output_amounts }} AZN</h3>
                                            </div>
                                            <div id="sparkline4"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    @include('includes.noter')
                                </div>
                            </div>
                            <!-- Row end -->
                        </div>


                    </div>
                    <!-- Row end -->

                </div>
                <!-- Content wrapper end -->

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
            $('#note-text').on('keypress', function (event) {
                if (event.which == 13) {
                    event.preventDefault();

                    let noteText = $(this).val().trim();

                    if (!noteText) {
                        return false;
                    }

                    $.ajax({
                        url: '{!! route('note.store') !!}',
                        type: 'POST',
                        data: {
                            note: noteText,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            $('#note-text').val(null);
                            $('#notes').prepend(`
                            <div class="col-md-12 note-container" data-id="${response.note.id}">
                                <div>${formatDate(response.note.created_at)}</div>
                                <div class="note-text" data-id="${response.note.id}">${response.note.note}</div>
                                <div class="note-buttons">
                                    <button  class="btn btn-primary editNote" type="button" data-bs-toggle="offcanvas" data-id="${response.note.id}"
                                        data-bs-target="#offcanvasStart" aria-controls="offcanvasStart"><i class="fa fa-pen"></i></button>
                                    <button class="btn btn-danger deleteNote" data-id="${response.note.id}" onclick="removeNote($(this), 'Silmək istədiyinizdən əminsiniz?', 'Təsdiqlə', 'Ləğv et');"><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                            `);
                        },
                        error: function (myErrors) {
                            $.each(myErrors.responseJSON.errors, function (key, value) {
                                toastr.error(value, 'Xəta');
                            })
                        }
                    });
                }
            });


            let limit = 4;
            let start = 0;
            let action = 'inactive';

            function load_data(limit, start) {
                $('#load_data_message').css("display", "block");
                $.ajax({
                    url: "{!! route('note.index') !!}",
                    method: "GET",
                    data: {limit: limit, start: start},
                    cache: false,

                    success: function (data) {
                        $('#load_data_message').css("display", "none");
                        let output = '';

                        if (data == '') {
                            action = 'active';
                        } else {
                            $.each(data, function (key, value) {
                                output += `
                                <div class="col-md-12 note-container" data-id="${value.id}">
                                    <div>${formatDate(value.created_at)}</div>
                                    <div class="note-text" data-id="${value.id}">${value.note}</div>
                                    <div class="note-buttons">
                                        <button  class="btn btn-primary editNote" type="button" data-bs-toggle="offcanvas" data-id="${value.id}"
											data-bs-target="#offcanvasStart" aria-controls="offcanvasStart"><i class="fa fa-pen"></i></button>
                                        <button class="btn btn-danger deleteNote" data-id="${value.id}" onclick="removeNote($(this), 'Silmək istədiyinizdən əminsiniz?', 'Təsdiqlə', 'Ləğv et');"><i class="fa fa-times"></i></button>
                                    </div>
                                </div>
                                `;
                            })
                            $('#notes').append(output);
                            action = "inactive";
                        }
                    }
                });
            }

            if (action == 'inactive') {
                action = 'active';
                load_data(limit, start);
            }

            $('#notes').scroll(function () {
                if ($(window).scrollTop() + $(window).height() > $("#notes").height() && action == 'inactive') {
                    action = 'active';
                    start = start + limit;
                    setTimeout(function () {
                        load_data(limit, start);
                    }, 1000);
                }
            });

            function formatDate(date) {
                var date = new Date(date);
                let day = ('0' + date.getDate()).slice(-2); // Gün
                let month = ('0' + (date.getMonth() + 1)).slice(-2); // Ay
                let year = date.getFullYear(); // İl
                let hours = ('0' + date.getHours()).slice(-2); // Saat
                let minutes = ('0' + date.getMinutes()).slice(-2); // Dəqiqə

                // Formatlanmış tarix və vaxt
                return day + '-' + month + '-' + year + ' ' + hours + ':' + minutes;
            }
        });

        $(document).on('click', '.editNote', function () {
            let id = $(this).attr('data-id');
            let note = $('.note-text[data-id="' + id + '"]').html();
            $('#noteEditor').val(note);
            $('#noteUpdater').attr('data-id', id);
        });

        $('#noteUpdater').click(function () {
            let id = $(this).attr('data-id');
            let note = $('#noteEditor').val();
            $.ajax({
                url: '{!! route('note.store') !!}',
                type: 'POST',
                data: {
                    id: id,
                    note: note,
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    action: 'update'
                },
                success: function (response) {
                    $('#noteCanvasCloser').click();
                    $('#noteEditor').val(null);
                    $('.note-text[data-id="' + id + '"]').html(note);
                    toastr.success(response.message);
                },
                error: function (myErrors) {
                    $.each(myErrors.responseJSON.errors, function (key, value) {
                        toastr.error(value, 'Xəta');
                    })
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Input elementləri seçirik
            var startDateInput = $('input[name="start"]');
            var endDateInput = $('input[name="end"]');

            // Input dəyişikliklərini yaxınlaşdırırıq
            startDateInput.change(function() {
                updateURL(); // URL-i yenilə
            });

            endDateInput.change(function() {
                updateURL(); // URL-i yenilə
            });

            // URL-i yeniləmək üçün funksiya
            function updateURL() {
                var startDateValue = startDateInput.val();
                var endDateValue = endDateInput.val();

                // Yeni URL-i yaradırıq
                var newURL = window.location.href.split('?')[0]; // Mövcud URL-dən query stringi ayırırıq
                var params = [];

                if (startDateValue) {
                    params.push('start=' + encodeURIComponent(startDateValue));
                }
                if (endDateValue) {
                    params.push('end=' + encodeURIComponent(endDateValue));
                }

                if (params.length > 0) {
                    newURL += '?' + params.join('&');
                }

                // Yeni URL-i tətbiq edirik
                window.history.replaceState({}, '', newURL);
                window.location.reload();
            }
        });
    </script>
@endsection
