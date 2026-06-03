<?php

use Illuminate\Support\Facades\Artisan;
Artisan::command('service:name', function () {
    $this->info(config('app.service_name'));
})->purpose('Menampilkan nama service aktif.');
