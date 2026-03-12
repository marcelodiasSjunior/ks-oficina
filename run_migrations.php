<?php

require '/var/www/vendor/autoload.php';

$app = require_once '/var/www/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
exit($kernel->call('migrate --force'));
