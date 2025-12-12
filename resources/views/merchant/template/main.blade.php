@include('merchant.template.header')
  <body>
    <div class="wrapper">
      {{-- sidebar --}}
      @include('merchant.template.sidebar')
      {{-- End sideber --}}      
      <div class="main-panel">
        <div class="main-header">
          <!-- Navbar Header -->
              @include('merchant.template.navbar')
          <!-- End Navbar -->
        </div>
        <div class="container">
          <div class="page-inner">      

            {{-- @include('merchant.template.dashboard') --}}
            @yield('content')
         
    @include('merchant.template.footer')
    </body>
</html>