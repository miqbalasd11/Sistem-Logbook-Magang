<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Website Logbook Magang')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body{
            background:#f8f9fa;
        }

        .sidebar{
            min-height:100vh;
            background:#0d6efd;
        }

        .sidebar .nav-link{
            color:white;
            margin-bottom:5px;
            border-radius:6px;
        }

        .sidebar .nav-link:hover{
            background:rgba(255,255,255,.2);
        }

        .sidebar .nav-link.active{
            background:white;
            color:#0d6efd;
            font-weight:bold;
        }

        main{
            min-height:calc(100vh - 120px);
        }

        footer{
            background:white;
            border-top:1px solid #dee2e6;
        }
    </style>

    @stack('styles')
</head>

<body>

@include('partials.navbar')

<div class="container-fluid">

    <div class="row">

        <div class="col-md-2 p-0">

            @include('partials.sidebar')

        </div>

        <div class="col-md-10">

            <main class="p-4">

                @include('partials.flash-message')

                @yield('content')

            </main>

        </div>

    </div>

</div>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>