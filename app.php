<?php

require 'vendor/autoload.php';

use ZealPHP\App;
use function ZealPHP\elog;

$app = App::init('0.0.0.0', 8080);

App::superglobals(false);

# Define routes here

$app->route('/hello/{name}', function ($name) {
    echo "Hello, $name!";
});

$app->route('/hello', function () {
    App::render('check');
});

// $app->route('/api/add/{a}/{b}', function ($a, $b) {
//     echo $a + $b;
// });

$app->run();
