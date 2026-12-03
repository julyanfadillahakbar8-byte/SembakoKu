<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'SembakoKu')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/global.css') }}?v={{ file_exists(public_path('css/global.css')) ? filemtime(public_path('css/global.css')) : '1.0' }}">
  @yield('styles')
</head>
<body>
  @unless(request()->is('login') || request()->is('register') || request()->is('admin-*'))
    @include('partials.navbar')
  @endunless
  
  @yield('content')
  
  @unless(request()->is('login') || request()->is('register') || request()->is('admin-*'))
    @include('partials.footer')
  @endunless
  
  <div class="toast" id="toast"></div>
  <script src="{{ asset('js/api.js') }}?v={{ file_exists(public_path('js/api.js')) ? filemtime(public_path('js/api.js')) : '1.0' }}"></script>
  <script src="{{ asset('js/global.js') }}?v={{ file_exists(public_path('js/global.js')) ? filemtime(public_path('js/global.js')) : '1.0' }}"></script>
  @yield('scripts')
</body>
</html>
