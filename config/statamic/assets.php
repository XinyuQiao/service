<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Image Manipulation Driver
    |--------------------------------------------------------------------------
    |
    | The driver that will be used for image manipulation. You may choose
    | between gd and imagick, however, certain features may not be
    | available depending on which driver you choose.
    |
    */

    'image_manipulation' => [

        'driver' => env('IMAGE_MANIPULATION_DRIVER', 'gd'),

        /*
        |--------------------------------------------------------------------------
        | Additional Image Manipulation Libraries
        |--------------------------------------------------------------------------
        |
        | Third party image manipulation libraries can be added here and will
        | be automatically resolved when referenced by their key name.
        |
        */

        'libraries' => [
            //
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Auto-Crop Assets
    |--------------------------------------------------------------------------
    |
    | Enabling this feature will make Statamic automatically crop images at
    | upload time. It will crop to the closest ratio rather than letterbox
    | the image. The focal point set in the asset editor will be respected.
    |
    */

    'auto_crop' => false,

    /*
    |--------------------------------------------------------------------------
    | Cache Metadata
    |--------------------------------------------------------------------------
    |
    | Asset metadata (filesize, dimensions, etc) will get cached to improve
    | performance, so that it will not need to be constantly re-evaluated.
    | You may disable the cache completely, but it's not recommended.
    |
    */

    'cache_meta' => true,

    /*
    |--------------------------------------------------------------------------
    | File Previews
    |--------------------------------------------------------------------------
    |
    | If you have documents (like PDFs) that would benefit from image previews,
    | you may enable this feature. We use Spatie\PdfToImage under the
    | hood, so you'll need Imagick and Ghostscript installed.
    |
    */

    'file_previews' => [

        'enabled' => false,

        /*
        |--------------------------------------------------------------------------
        | Preview Quality
        |--------------------------------------------------------------------------
        |
        | The quality of the preview image. The higher the number, the better
        | the quality, but larger the filesize. Generally, 90 is sufficient.
        |
        */

        'quality' => 90,

    ],

];