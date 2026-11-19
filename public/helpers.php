//all the functions will be written here


<?php
declare(strict_types=1);

function full_name(string $first, string $last): string
{
    return ucwords(strtolower(trim($first). ' ' . trim($last)));
}


function is_valid_cid(string $cid): bool
{
    $cid = trim($cid);
    return strlen($cid) === 11 && ctype_digit($cid);
}


function count_by_status(array $requests): array
{
    $counts = [];
    foreach ($requests as $r) {
        $counts[$r['status']] ?? 0;
        $counts[$r['sstatus']]++;
    }
    return $counts;
}


?>