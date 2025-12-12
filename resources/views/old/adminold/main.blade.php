@include('admin.header')
  <body>
    <div class="wrapper">
      {{-- sidebar --}}
      @include('admin.sidebar')
      {{-- End sideber --}}      
      <div class="main-panel">
        <div class="main-header">
          <!-- Navbar Header -->
              @include('admin.navbar')
          <!-- End Navbar -->
        </div>
        <div class="container">
          <div class="page-inner">      

            {{-- @include('admin.dashboard') --}}
            @yield('content')
         
    @include('admin.footer')
    </body>
</html>