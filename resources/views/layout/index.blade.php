

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Event App')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    @include('layout.nav')

    <!-- Main Content -->
    <div class=" mt-4">
        @yield('content')
    </div>

    <!-- Footer -->
    @include('layout.footer')

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

   
    <script>
       
        if (document.querySelector('meta[name="csrf-token"]')) {
            window.Laravel = {
                csrfToken: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            };
        }
    </script>
</body>
</html>
