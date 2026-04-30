<?php

// Load class files (important → require_once)
require_once "utils/User.php";
require_once "utils/Validator.php";

// Load helpers (optional → include_once)
include_once "utils/helpers.php";

/*
require_once:
Stops execution if file missing (important files)

include_once:
Shows warning but continues (optional files)
*/

// Use namespace classes
use Utils\User;
use Utils\Validator as UserValidator;

// Create validator object
$validator = new UserValidator();

// ✅ Load users data ONLY ONCE
$users = require "data/users.php";

// Loop through users
foreach ($users as $u) {

    // Create User object using constructor
    $user = new User($u["username"], $u["email"], $u["password"]);

    $user->displayUser();

    echo "Username: " . $validator->validateUsername($u["username"]) . "<br>";
    echo "Email: " . $validator->validateEmail($u["email"]) . "<br>";
    echo "Password: " . $validator->validatePassword($u["password"]) . "<br>";

    printLine();
}