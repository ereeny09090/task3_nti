<?php
function findMax($arr) {
    $max = $arr[0];
    foreach ($arr as $num) {
        if ($num > $max) {
            $max = $num;
        }
    }
    return $max;
}

$tests = array(5, 4, 9, 3, 1, 7, 5, 8, 6);
echo "Max value: " . findMax($tests) . "\n"; // 9
