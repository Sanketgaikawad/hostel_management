<?php
session_start();

// Session destroy (logout)
session_unset();
session_destroy();

// Redirect to home or login page
header("Location: index.html");
exit();
?>