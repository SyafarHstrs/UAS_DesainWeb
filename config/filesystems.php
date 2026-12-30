<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Media Disk (konten CMS: gambar & lampiran)
    |--------------------------------------------------------------------------
    |
    | Disk yang dipakai untuk berkas media yang dikelola melalui CMS.
    | Pengembangan lokal memakai "public"; produksi diarahkan ke disk
    | "supabase" (Supabase Storage, kompatibel S3) melalui MEDIA_DISK.
    |
    */

    // Default SELALU supabase agar lokal & Vercel berbagi penyimpanan yang sama;
    // jatuh ke disk lokal membuat file hilang di container Vercel & URL rusak.
    'media_disk' => env('MEDIA_DISK', 'supabase'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

        'supabase' => [
            'driver' => 's3',
            'key' => env('SUPABASE_STORAGE_ACCESS_KEY', env('AWS_ACCESS_KEY_ID')),
            'secret' => env('SUPABASE_STORAGE_SECRET_KEY', env('AWS_SECRET_ACCESS_KEY')),
            'region' => env('SUPABASE_STORAGE_REGION', env('AWS_DEFAULT_REGION', 'us-east-1')),
            'bucket' => env('SUPABASE_STORAGE_BUCKET', env('AWS_BUCKET')),
            // URL publik diturunkan dari endpoint bila SUPABASE_STORAGE_URL kosong (mis. di Vercel),
            // agar url() tidak membentuk URL endpoint S3 mentah yang tidak dapat diakses browser.
            'url' => env('SUPABASE_STORAGE_URL', env('AWS_URL')) ?: (fn () => ($e = env('SUPABASE_STORAGE_ENDPOINT', env('AWS_ENDPOINT'))) && ($b = env('SUPABASE_STORAGE_BUCKET', env('AWS_BUCKET')))
                ? rtrim(preg_replace('#/s3$#', '', rtrim($e, '/')), '/').'/object/public/'.$b
                : null)(),
            'endpoint' => env('SUPABASE_STORAGE_ENDPOINT', env('AWS_ENDPOINT')),
            'use_path_style_endpoint' => env('SUPABASE_STORAGE_USE_PATH_STYLE_ENDPOINT', env('AWS_USE_PATH_STYLE_ENDPOINT', false)),
            // throw=true: kegagalan storage harus meledak menjadi error yang jelas, bukan diam-diam tidak tersimpan.
            'throw' => true,
            'report' => true,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
