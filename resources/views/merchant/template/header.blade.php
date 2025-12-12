<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>BShop</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="{{ asset('/vendorcsss/assets/img/images.jpg') }}"
      type="image/x-icon"
    />
    

    <!-- Fonts and icons -->
    <script src="{{ asset('vendorcsss/assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["{{ asset ('vendorcsss/assets/css/fonts.min.css') }}"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    {{-- Fontawsome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset ('vendorcsss/assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset ('vendorcsss/assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset ('vendorcsss/assets/css/kaiadmin.min.css') }}" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="{{ asset ('vendorcsss/assets/css/demo.css') }}" />
    <!-- ... other custom CSS files ... -->
    <link rel="stylesheet" href="{{ asset('/vendorcsss/assets/css/custom.css') }}">
  </head>