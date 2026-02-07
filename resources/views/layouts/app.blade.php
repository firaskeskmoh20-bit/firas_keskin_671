<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-light bg-light px-3">
        <span class="navbar-brand">Products Module</span>

        <div>
            <a href="{{ route('change.lang', 'en') }}" class="btn btn-sm btn-outline-primary">English</a>
            <a href="{{ route('change.lang', 'ar') }}" class="btn btn-sm btn-outline-success">العربية</a>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

</body>
</html>
