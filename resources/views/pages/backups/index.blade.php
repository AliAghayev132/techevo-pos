@extends('layouts.app')

@section('title')
    Stoklar
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('back/assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: auto;
            overflow: hidden;
        }

        h1 {
            text-align: center;
            margin: 20px 0;
        }

        .file-explorer {
            border: 1px solid #ccc;
            background: #fff;
            border-radius: 5px;
            padding: 10px;
        }

        .backup-list {
            list-style: none;
            padding: 0;
        }

        .item {
            margin: 5px 0;
        }

        .directory-name, .file-name {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .directory-name strong, .file-name a {
            margin-left: 10px;
        }

        .directory-name .toggle {
            display: inline-block;
            width: 15px;
        }

        .nested {
            list-style: none;
            padding-left: 20px;
            display: none;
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
                <div class="col-md-12">
                    <!-- Card start -->
                    <div class="card">
                        @include('includes.edit-ticket-form')
                        <div class="card-body">
                            <div class="container">
                                <div class="row" style="display: flex;align-items: center;">
                                    <div class="col-md-6" style="display: flex;align-items: flex-start;">
                                        <h1>Nüsxələr</h1>
                                    </div>
                                    <div class="col-md-6" style="display: flex;align-items: flex-start;justify-content: flex-end;">
                                        <form action="{{ route('backup.store') }}" method="post">
                                            @csrf
                                            <button class="btn btn-primary">Nüsxə al <i class="bi bi-cloud-arrow-down-fill"></i></button>
                                        </form>
                                    </div>
                                </div>
                                <div class="file-explorer">
                                    <ul class="backup-list">
                                        @foreach ($backupFiles as $item)
                                            @include('pages.backups.item', ['item' => $item])
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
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
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var toggles = document.querySelectorAll('.directory-name');

        toggles.forEach(function(toggle) {
            toggle.addEventListener('click', function() {
                var nested = this.nextElementSibling;
                if (nested.style.display === "none" || nested.style.display === "") {
                    nested.style.display = "block";
                    this.querySelector('.toggle').textContent = "▼";
                } else {
                    nested.style.display = "none";
                    this.querySelector('.toggle').textContent = "▶";
                }
            });
        });
    });
</script>
@endsection
