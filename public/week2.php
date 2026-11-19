<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/data.php';


foreach ($request as $r) {
    echo full_name($r['first'], $r['last'])
        . ' _ ' . status_label($r['status'])
        . '<br>';
}



var_dump(is_valid_cid('12121111234'));
//expects tru

var_dump(is_valid_cid('123213213'));
//expects false (10 digits)

print_r(count_by_status($request));