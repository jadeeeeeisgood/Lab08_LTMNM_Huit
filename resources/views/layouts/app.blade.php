<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Product App')</title>

    <!-- Styles -->
    {{-- Bootstrap 4 CDN (no integrity to avoid blocking when hash mismatches) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    {{-- Project CSS (load after Bootstrap so it can override where necessary) --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        /* Safe default base font in case Tailwind/App CSS isn't built */
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        /* Thin dark top strip and small breadcrumb box */
        .top-strip {
            background: #0b1220;
            color: #fff;
            padding: 6px 0;
            font-size: 13px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .top-strip .crumb-box {
            background: #0b1220;
            padding: 4px 8px;
            border-radius: 2px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            color: #fff;
        }

        .top-strip a {
            color: #fff;
            text-decoration: none;
        }

        /* Fallback styles for table and pagination when Bootstrap isn't available */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
            color: #212529;
        }

        .table th,
        .table td {
            padding: .45rem .75rem;
            border: 1px solid #dee2e6;
            vertical-align: top;
        }

        .table thead th {
            background: #f8f9fa;
            font-weight: 700;
            text-align: left;
        }

        .table-striped tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        .card {
            border: 1px solid #e3e6ea;
            border-radius: .25rem;
        }

        .card-header {
            background: #fff;
            font-size: 1.5rem;
            font-weight: 700;
            padding: .75rem 1.25rem;
        }

        .card-body {
            padding: 1.25rem;
        }

        .pagination {
            list-style: none;
            padding: 0;
            display: flex;
            gap: .25rem;
            margin-top: .5rem;
        }

        .pagination .page-item {
            display: inline;
        }

        .pagination .page-link {
            display: inline-block;
            padding: .35rem .65rem;
            border: 1px solid #dee2e6;
            border-radius: .25rem;
            color: #007bff;
            text-decoration: none;
        }

        .pagination .active .page-link {
            background: #007bff;
            color: #fff;
            border-color: #007bff;
        }

        .text-muted {
            color: #6c757d;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="top-strip">
        <div class="container">
            <div class="crumb-box d-inline-block">
                <a href="{{ url('/') }}">Trang chủ</a>
                <span class="mx-2" style="opacity:.7;">/</span>
                <a href="{{ route('products.index') }}">Products</a>
            </div>
        </div>
    </div>

    <main class="py-4">
        <div class="container mt-4">
            <div class="card">
                <div class="card-header bg-white">
                    @hasSection('card-header')
                        @yield('card-header')
                    @endif
                </div>
                <div class="card-body">
                    {{-- Flash messages --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(isset($errors) && $errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Nội dung chính của từng view --}}
                    @yield('content')
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-3">
        <div class="container">
            &copy; {{ date('Y') }} ProductApp
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    {{-- Bootstrap JS dependencies --}}
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    @stack('scripts')
</body>

</html>