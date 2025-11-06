<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('titleHead')</title>
  <script>
    const theme = localStorage.getItem("theme") || "light";
    document.documentElement.setAttribute("data-bs-theme", theme);
  </script>
  <link rel="shortcut icon" type="image/png" href="{{asset('theme/assets/images/logos/seodashlogo.png')}}" />
  <link rel="stylesheet" href="{{asset('theme/src/node_modules/simplebar/dist/simplebar.min.css')}}">
  <link rel="stylesheet" href="{{asset('theme/src/assets/css/styles.min.css')}}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="{{asset('assets/css/styles.min.css')}}" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    @include('partials.sidebar')
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      @include('partials.header')
      <!--  Header End -->
      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">@yield('title')</h5>
            <p class="mb-0">@yield('content') </p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="{{asset('theme/src/assets/libs/jquery/dist/jquery.min.js')}}"></script>
  <script src="{{asset('theme/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('theme/src/assets/libs/simplebar/dist/simplebar.js')}}"></script>
  <script src="{{asset('theme/src/assets/js/sidebarmenu.js')}}"></script>
  <script src="{{asset('theme/src/assets/js/app.min.js')}}"></script>
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
  <script src="{{asset('assets/js/theme-toggle.js')}}"></script>
</body>

</html>