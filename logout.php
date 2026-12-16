<?php
require 'includes/init.php';
checkPost();
$_SESSION = [];
session_destroy();
redirect('login.php');
