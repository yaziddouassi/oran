<?php

return  [
    'storage_disk' => env('ORAN_STORAGE_DISK', 'public'),
    'storage_url' =>  env('ORAN_STORAGE_URL', 'http://127.0.0.1:8000/storage/'),
    'storage_folder' => env('ORAN_STORAGE_DEFAULT_FOLDER', 'files'),
    'company' =>'My Company',
    'panelList' => ['admin','client','customer'],
    'modelList' => ['User'],
];