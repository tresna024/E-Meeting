<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/meeting-ui.php';

Route::redirect('/', '/meeting-ui/user/login');
