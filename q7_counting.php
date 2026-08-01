<?php
function countKeyword($films, $keyword) {
    $count = 0;
    foreach ($films as $film) {
        if ($film === $keyword) {
            $count++;
        }
    }
    return $count;
}

$films = array("avatar", "Prestige", "avatar", "Prestige");
echo "Repeat count: " . countKeyword($films, "avatar") . "\n"; // 2
