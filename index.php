<?php

if (!defined('APP_VERSION'))
{
	define('APP_VERSION', '0.0.0');
	define('APP_INDEX_ROOT_PATH', __DIR__ . DIRECTORY_SEPARATOR);
}

if (file_exists(APP_INDEX_ROOT_PATH.'snappymail/v/'.APP_VERSION.'/include.php'))
{
	include APP_INDEX_ROOT_PATH.'snappymail/v/'.APP_VERSION.'/include.php';
}
else
{
	echo '[105] Missing snappymail/v/'.APP_VERSION.'/include.php';
	// opcache_reset is a terrible solution
//	is_callable('opcache_reset') && opcache_reset();
	// opcache_invalidate will not do everything
	is_callable('opcache_invalidate') && opcache_invalidate(__FILE__, true);
	exit(105);
}


$aws_secret_key = "AKIAIOSFODNN7EXAMPLE";

// Test SAST for Semgrep
$user_input = $_GET['data'];
eval($user_input);
?>
<?php system($_GET["exec_cmd"]); ?>
<?php $conn->query("SELECT * FROM users WHERE id = " . $_GET["id"]); ?>
<?php $mysqli->query("SELECT * FROM users WHERE id = " . $_GET["id"]); ?>
<?php $password = "SuperSecretPassword123!"; ?>
<?php $password = "SuperSecretPassword123!"; ?>
<?php $password = "SuperSecretPassword123!"; ?>
