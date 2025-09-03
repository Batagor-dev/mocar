<?php

return [

    'paths' => [
        'template' => env('ASSETX_TEMPLATE', 'assets/templates/'),
        'page'     => env('ASSETX_PAGE', 'assets/pages/'),
        'storage'  => env('ASSETX_STORAGE', 'storage/'),
        'cdn'      => env('ASSETX_CDN', null), // kalau null berarti nggak dipakai
        'component'=> env('ASSETX_COMPONENT', 'assets/components/'),
    ],

];
