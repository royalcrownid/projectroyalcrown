<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$imageKit = new ImageKit\ImageKit('pub', 'priv', 'https://ik.imagekit.io/test');
$auth = $imageKit->getAuthenticationParameters();
var_dump($auth);
