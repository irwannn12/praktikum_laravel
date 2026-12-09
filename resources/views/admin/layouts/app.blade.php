<!doctype html>
<html lang="en" class="light-theme">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard - Kuis Framework</title>

  <!-- CSS Template yang diarahkan ke folder public/admin/assets -->
  <link href="{{ asset('admin/assets/css/bootstrap.min.css') }}" rel="stylesheet" />
  <link href="{{ asset('admin/assets/css/bootstrap-extended.css') }}" rel="stylesheet" />
  <link href="{{ asset('admin/assets/css/style.css') }}" rel="stylesheet" />
  <link href="{{ asset('admin/assets/css/icons.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
  <link href="{{ asset('admin/assets/css/pace.min.css') }}" rel="stylesheet" />
  <link href="{{ asset('admin/assets/css/light-theme.css') }}" rel="stylesheet" />
  
  @stack('style')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<body>
  <div class="wrapper">
    
    <!-- Tempat di mana isi halaman yang berbeda-beda akan dirender -->
    <main class="page-content">
      @yield('content')
    </main>

  </div>

  <!-- JS Template -->
  <script src="{{ asset('admin/assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('admin/assets/js/jquery.min.js') }}"></script>
  <script src="{{ asset('admin/assets/js/app.js') }}"></script>

  @stack('script')
</body>
</html>