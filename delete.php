<?php
require __DIR__ . '/users/users.php';

if (!isset($_POST['id'])) {
    include "partials/not_found.php";
    exit;
}

deleteUser($_POST['id']);

header("Location: index.php");
exit;