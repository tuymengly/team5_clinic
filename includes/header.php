<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team5 Clinic</title>
    <link rel="stylesheet" href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/assets/css/auth.css">
    <link rel="stylesheet" href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/assets/css/style.css">
</head>
<body>