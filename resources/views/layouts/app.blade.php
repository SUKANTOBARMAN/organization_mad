<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Movement Against Dowry')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- CSS files -->

    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}" >
    @stack('styles')
</head>

<body>
    <!-- Document Wrapper ------->
    <div >
      <header>
             @include('partials.header')
      </header>

      @yield('content')

      <footer>
        @include('partials.footer')
      </footer>
    </div>

    <!-- JS goes here -->
    <script>
        function toggleMenu() {
            document.getElementById('navbar').classList.toggle('active');
        }
    </script>
</body>
</html>