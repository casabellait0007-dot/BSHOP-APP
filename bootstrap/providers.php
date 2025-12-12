<?php

return [
    App\Providers\AppServiceProvider::class,
    Spatie\Permission\PermissionServiceProvider::class,
    Milon\Barcode\BarcodeServiceProvider::class,

    // Add these if not exists
    Intervention\Image\ImageServiceProvider::class,
    Laravel\Socialite\SocialiteServiceProvider::class,
];
