<?php


$tests = array(1, "tariq", 1.5, true, 7, 's', false);


echo "-- foreach --\n";
foreach ($tests as $value) {
    echo is_bool($value) ? "No\n" : "Yes\n";
}


echo "-- while --\n";
$i = 0;
while ($i < count($tests)) {
    echo is_bool($tests[$i]) ? "No\n" : "Yes\n";
    $i++;
}
