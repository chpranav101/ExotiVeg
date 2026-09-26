<?php

session_start();

/*
|--------------------------------------------------------------------------
| Remove only user login information
|--------------------------------------------------------------------------
| Keep the cart session so products remain in the cart after logout.
*/

unset($_SESSION["user_id"]);
unset($_SESSION["user_name"]);
unset($_SESSION["user_email"]);
unset($_SESSION["user_phone"]);
unset($_SESSION["user_role"]);

/*
|--------------------------------------------------------------------------
| Redirect to login page
|--------------------------------------------------------------------------
*/

header("Location: login.php");
exit;

?>