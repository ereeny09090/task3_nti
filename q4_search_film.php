<?php
function searchFilm($films, $keyword) {
    foreach ($films as $film) {
        if ($film === $keyword) {
            return "yes";
        }
    }
    return "no";
}

$films = array("Fast", "Predestination", "Persuit", "Prestige");
$keyword = "avatar";

echo searchFilm($films, $keyword) . "\n";
