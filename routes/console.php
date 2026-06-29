<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-api', function (): void {
    $this->info('Order and Payment Management API');
});
