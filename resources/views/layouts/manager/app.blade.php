<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Hospital Management System">
  <meta name="author" content="Harris Technologies Ltd">
  <title>@yield('title')</title>
  <!-- Favicon -->
  <link rel="icon" href="{{ asset('./img/brand/favicon.png') }}" type="image/png">
  <!-- Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
  <!-- Icons -->
  <link rel="stylesheet" href="{{ asset('./vendor/nucleo/css/nucleo.css') }}" type="text/css">
  <link rel="stylesheet" href="{{ asset('./vendor/@fortawesome/fontawesome-free/css/all.min.css') }}" type="text/css">
  <!-- Argon CSS -->
  <link rel="stylesheet" href="{{ asset('./css/argon.css?v=1.1.0') }}" type="text/css">
      <!-- Jquery -->
  <link rel="stylesheet" href="{{ asset('./css/component-chosen.min.css') }}">
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" integrity="sha384-cs/chFZiN24E4KMATLdqdvsezGxaGsi4hLGOzlXwp5UZB1LY//20VyM2taTB4QvJ" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.6/chosen.jquery.min.js"></script>
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="{{ asset('./js/sweetalert.js') }}"></script>
    <!-- Page plugins -->
  <link rel="stylesheet" href="{{ asset('./vendor/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('./vendor/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('./vendor/datatables.net-select-bs4/css/select.bootstrap4.min.css') }}">
    <!-- forms plugins  -->
  <link rel="stylesheet" href="{{ asset('./vendor/select2/dist/css/select2.min.css') }}">
  <link rel="stylesheet" href="{{ asset('./vendor/quill/dist/quill.core.css') }}">
      <!-- CodeMirror -->
  <link rel="stylesheet" href="{{ asset('./js/codemirror/codemirror.css') }}">
  <link rel="stylesheet" href="{{ asset('./js/codemirror/theme/monokai.css') }}">

</head>
<body>
  <!-- Sidenav -->
  <nav class="sidenav navbar navbar-vertical fixed-left navbar-expand-xs navbar-light bg-white" id="sidenav-main">
    <div class="scrollbar-inner">
      <!-- Brand -->
      <div class="sidenav-header d-flex align-items-center">
        <a class="navbar-brand" href="/dashboard">
          <img src="{{ asset('./img/brand/blue.png') }}" class="navbar-brand-img" alt="...">
        </a>
        <div class="ml-auto">
          <!-- Sidenav toggler -->
          <div class="sidenav-toggler d-none d-xl-block" data-action="sidenav-unpin" data-target="#sidenav-main">
            <div class="sidenav-toggler-inner">
              <i class="sidenav-toggler-line"></i>
              <i class="sidenav-toggler-line"></i>
              <i class="sidenav-toggler-line"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="navbar-inner">
        <!-- Collapse -->
        <div class="collapse navbar-collapse" id="sidenav-collapse-main">
          <!-- Nav items -->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link active" href="/dashboard">
                <i class="ni ni-shop text-primary"></i>
                <span class="nav-link-text">Dashboard</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="/employees">
                <i class="fas fa-user-md text-primary"></i>
                <span class="nav-link-text">Employees</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="/customers">
                <i class="fas fa-user-md text-primary"></i>
                <span class="nav-link-text">Customers</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#navbar-components" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-components">
                <i class="fas fa-box-open text-primary"></i>
                <span class="nav-link-text text-dark">Stock</span>
              </a>
              <div class="collapse" id="navbar-components">
                <ul class="nav nav-sm flex-column">
                  <li class="nav-item">
                     <a href="/stock" class="nav-link">
                      <i class="fas fa-dolly-flatbed text-primary"></i>
                      <span class="nav-link-text">Stock</span>
                   </a>
                  </li>
                  <li class="nav-item">
                      <a href="/stock/create" class="nav-link">
                        <i class="fas fa-chart-line text-primary"></i>
                        <span class="nav-link-text">Add Stock</span>
                      </a>
                  </li>
                  <li class="nav-item">
                    <a href="/stock-update" class="nav-link">
                      <i class="fas fa-chart-line text-primary"></i>
                      <span class="nav-link-text">Update Stock</span>
                    </a>
                </li>
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="/cashin">
                <i class="fas fa-cart-arrow-down text-primary"></i>
                <span class="nav-link-text">Sales</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#navbar-examples" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-examples">
                <i class="fas fa-chart-bar text-primary"></i>
                <span class="nav-link-text text-dark">Reports</span>
              </a>
              <div class="collapse" id="navbar-examples">
                <ul class="nav nav-sm flex-column">
                  <li class="nav-item">
                    <a href="/dailysinglereports" class="nav-link">
                      <i class="fas fa-chart-bar text-primary"></i>
                      <span class="nav-link-text">Daily Single Product</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="/dailyallreports" class="nav-link">
                      <i class="fas fa-chart-bar text-primary"></i>
                      <span class="nav-link-text">Daily All Products</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="/monthlysinglereports" class="nav-link">
                      <i class="fas fa-chart-bar text-primary"></i>
                      <span class="nav-link-text">Monthly Single Product</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="/monthlyallreports" class="nav-link">
                      <i class="fas fa-chart-bar text-primary"></i>
                      <span class="nav-link-text">Monthly All Products</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
             <li class="nav-item">
              <a class="nav-link active" href="/prices">
                <i class="fas fa-money-bill-wave text-primary"></i>
                <span class="nav-link-text">Prices</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="/sales">
                <i class="fas fa-prescription-bottle-alt text-primary"></i>
                <span class="nav-link-text text-dark">Fill customer order</span>
              </a>
            </li>
        </div>
      </div>
    </div>
  </nav>
  <!-- Main content -->
  <div class="main-content" id="panel">
    <!-- Topnav -->
    <nav class="navbar navbar-top navbar-expand navbar-dark bg-primary border-bottom">
      <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <!-- Search form -->
          <form class="navbar-search navbar-search-light form-inline mr-sm-3" id="navbar-search-main">
              <h6 class="h2 text-white d-inline-block mb-0">@yield('indicator')</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="#"><i style="font-size: 20px;" class="fas fa-h-square"></i></a></li>
                  <li class="breadcrumb-item"><a href="#">SIMS</a></li>
                  <li class="breadcrumb-item active" aria-current="page">@yield('navigation')</li>
                </ol>
              </nav>
          </form>
          <!-- Navbar links -->
          <ul class="navbar-nav align-items-center ml-md-auto">
            <li class="nav-item d-xl-none">
              <!-- Sidenav toggler -->
              <div class="pr-3 sidenav-toggler sidenav-toggler-dark" data-action="sidenav-pin" data-target="#sidenav-main">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                </div>
              </div>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="ni ni-bell-55"></i>
              </a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="ni ni-ungroup"></i>
              </a>
            </li>
          </ul>
          <ul class="navbar-nav align-items-center ml-auto ml-md-0">
            <li class="nav-item dropdown">
              <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="media align-items-center">
                  <span class="avatar avatar-sm rounded-circle">
                    <img alt="Image placeholder" src="{{ asset('./img/theme/team-4.jpg') }}">
                  </span>
                  <div class="media-body ml-2 d-none d-lg-block">
                    <span class="mb-0 text-sm  font-weight-bold">
                      @if(auth()->user()->manager_id > 0)
                      {{ auth()->user()->manager->firstname }} {{ auth()->user()->manager->lastname }}
                      @endif
                    </span>
                  </div>
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-header noti-title">
                  <h6 class="text-overflow m-0">Welcome!</h6>
                </div>
                <a href="#!" class="dropdown-item">
                  <i class="ni ni-single-02"></i>
                  <span>My profile</span>
                </a>
                <a href="#!" class="dropdown-item">
                  <i class="ni ni-settings-gear-65"></i>
                  <span>Settings</span>
                </a>
                <a href="#!" class="dropdown-item">
                  <i class="ni ni-calendar-grid-58"></i>
                  <span>Activity</span>
                </a>
                <a href="#!" class="dropdown-item">
                  <i class="ni ni-support-16"></i>
                  <span>Support</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="/logout" class="dropdown-item">
                  <i class="ni ni-user-run"></i>
                  <span>Logout</span>
                </a>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- Header -->
    <!-- Page content -->
    <div class="container-fluid mt--6">
      <div class="row justify-content-center mt-7">
        @yield('content')
      </div>
      <!-- Footer -->
      <footer id="footer" class="footer pt-0 ml-2" style="width: 90%;">
        <div class="row align-items-center justify-content-lg-between">
          <div class="col-lg-6">
            <div class="copyright text-center  text-lg-left  text-muted">
              &copy; Copyright 2020 - {{ date('Y') }} <a href="#" class="font-weight-bold ml-1">
                Store Inventory Management System</a>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </div>
  <!-- Argon Scripts -->
  <script src="{{ asset('./vendor/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('./vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('./vendor/js-cookie/js.cookie.js') }}"></script>
  <script src="{{ asset('./vendor/jquery.scrollbar/jquery.scrollbar.min.js') }}"></script>
  <script src="{{ asset('./vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js') }}"></script>
  <!-- Optional JS -->
  <script src="{{ asset('./vendor/datatables.net/js/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('./vendor/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('./vendor/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
  <script src="{{ asset('./vendor/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('./vendor/datatables.net-buttons/js/buttons.html5.min.js') }}"></script>
  <script src="{{ asset('./vendor/datatables.net-buttons/js/buttons.flash.min.js') }}"></script>
  <script src="{{ asset('./vendor/datatables.net-buttons/js/buttons.print.min.js') }}"></script>
  <script src="{{ asset('./vendor/datatables.net-select/js/dataTables.select.min.js') }}"></script>
    <!-- forms JS -->
  <script src="{{ asset('./vendor/select2/dist/js/select2.min.js') }}"></script>
  <script src="{{ asset('./vendor/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
  <script src="{{ asset('./vendor/nouislider/distribute/nouislider.min.js') }}"></script>
  <script src="{{ asset('./vendor/quill/dist/quill.min.js') }}"></script>
  <script src="{{ asset('./vendor/dropzone/dist/min/dropzone.min.js') }}"></script>
  <script src="{{ asset('./vendor/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js') }}"></script>
  <!-- Core -->
  <script src="{{ asset('./vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('./vendor/js-cookie/js.cookie.js') }}"></script>
  <script src="{{ asset('./vendor/jquery.scrollbar/jquery.scrollbar.min.js') }}"></script>
  <script src="{{ asset('./vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js') }}"></script>
  <!-- Argon JS -->
  <script src="{{ asset('./js/argon.js?v=1.1.0') }}"></script>
  <script src="{{ asset('./js/summernote/summernote-bs4.min.js') }}"></script>
  <!-- CodeMirror -->
  <script src="{{ asset('./js/codemirror/codemirror.js') }}"></script>
  <script src="{{ asset('./js/codemirror/mode/css/css.js') }}"></script>
  <script src="{{ asset('./js/codemirror/mode/xml/xml.js') }}"></script>
  <script src="{{ asset('./js/codemirror/mode/htmlmixed/htmlmixed.js') }}"></script>
  <script>
    $(document).ready(function () {
      setInterval(function () {
        var docHeight = $(window).height();
        var footerHeight = $('#footer').height();
        var footerTop = $('#footer').position().top + footerHeight;
        var marginTop = (docHeight - footerTop - 30);

        if (footerTop < docHeight)
          $('#footer').css('margin-top', marginTop + 'px'); // padding of 30 on footer
        else
          $('#footer').css('margin-top', '0px');
        // console.log("docheight: " + docHeight + "\n" + "footerheight: " + footerHeight + "\n" + "footertop: " + footerTop + "\n" + "new docheight: " + $(window).height() + "\n" + "margintop: " + marginTop);
      }, 250);
    });
  </script>
</body>

</html>
