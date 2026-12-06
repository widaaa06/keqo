<?php

use Illuminate\Contracts\Console\Kernel;

require 'vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

// Get the config
$libreofficeConfig = config('services.libreoffice');
echo "LibreOffice config:\n";
print_r($libreofficeConfig);
