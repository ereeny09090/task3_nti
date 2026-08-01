<?php

function checkAge($age) {
    if ($age > 18) {
        echo "Login approved, your age is allowed.\n";
    } else {
        echo "Sorry, login not allowed because your age is under 18.\n";
    }
}

checkAge(20); 
