<?php
setcookie("user", "", [
    'expires' => time() - 3600,
    'path' => '/',
    'secure' => false,
    'httponly' => true
]);
?>