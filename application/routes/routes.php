<?php
return [
    "GET /" => [\App\Controllers\IndexController::class, "index"],
    "GET /reg" => [\App\Controllers\AuthenticationController::class, "regFrom"],
    "POST /reg" => [\App\Controllers\AuthenticationController::class, "register"],
    "GET /login" => [\App\Controllers\AuthenticationController::class, "loginFrom"],
    "POST /login" => [\App\Controllers\AuthenticationController::class, "login"],
    "POST /logout" => [\App\Controllers\AuthenticationController::class, "logout"],
    "GET /change-pass" => [\App\Controllers\AuthenticationController::class, "changePasswordForm"],
    "POST /change-pass" => [\App\Controllers\AuthenticationController::class, "changePassword"],
    "POST /inc" => [\App\Controllers\CounterController::class, "inc"],
];
