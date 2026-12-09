<?php
session_start();

session_destroy();

header("location: /myshop/login.php");
exit;
