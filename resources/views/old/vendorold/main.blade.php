@include('vendor.header')
  <body>
    <div class="wrapper">
      {{-- sidebar --}}
      @include('vendor.sidebar')
      {{-- End sideber --}}      
      <div class="main-panel">
        <div class="main-header">
          <!-- Navbar Header -->
              @include('vendor.navbar')
          <!-- End Navbar -->
        </div>
        <div class="container">
          <div class="page-inner">      

            {{-- @include('vendor.dashboard') --}}
            @yield('content')
         
    @include('vendor.footer')
    </body>
</html>