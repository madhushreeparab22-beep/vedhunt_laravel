<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Vedhunt Infotech</title>
        @include('frontend.layout.head')
    </head>
    <body>

        <!-- ===== HEADER WRAPPER ===== -->
        @include('frontend.layout.header')

        @yield('content')
        @include('frontend.layout.footer')
    </body>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</html>