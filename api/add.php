<?php

use ZealPHP\App;

// $add = function () {
//     print("<h1>/add api call</h1>");
// };

$add = function () {
    $a = intval([$_GET['a']]);
    $b = intval([$_GET['b']]);

    print($a+$b);
};