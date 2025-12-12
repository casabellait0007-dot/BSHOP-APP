@include('admin.template.header')
  <body>
    <div class="wrapper">
      {{-- sidebar --}}
      @include('admin.template.sidebar')
      {{-- End sideber --}}      
      <div class="main-panel">
        <div class="main-header">
          <!-- Navbar Header -->
              @include('admin.template.navbar')
          <!-- End Navbar -->
        </div>
        <div class="container">
          <div class="page-inner">      

            {{-- @include('admin.dashboard') --}}
            @yield('content')
         
    @include('admin.template.footer')
    </body>
</html>