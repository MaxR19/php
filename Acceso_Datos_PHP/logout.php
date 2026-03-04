<?php

session_start();

// Borra datos de sesión
session_unset();
session_destroy();

// (Opcional) borrar cookie también:
setcookie('nombre', '', time() - 3600, '/');

header("Location: ejemplo_10.php");
exit();
