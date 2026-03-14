<?php

use ZealPHP\App;
use ZealPHP\G;

// $add = function () {
//     print("<h1>/add api call</h1>");
// };

$add = function () {

    $g = G::instance();

    // $a = intval([$_GET['a']]);
    // $b = intval([$_GET['b']]);
    $a = intval($g->get['a']);
    $b = intval($g->get['b']);

    print($a + $b);
};
