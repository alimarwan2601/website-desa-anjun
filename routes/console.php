<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('anjun:about', function () {
    $this->comment('Website Resmi Desa Anjun');
})->purpose('Display the Desa Anjun project information');
