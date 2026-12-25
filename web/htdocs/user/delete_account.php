<?php
	require_once("../../classes/TemplateUtil.php");
	require_once("../../classes/DBUtil.php");
	require_once("../../classes/SessionUtil.php");
	require_once("../../classes/UserUtil.php");
	session_start();

	if (SessionUtil::getInstance()->isSessionActive()) {
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			UserUtil::getInstance()->deleteUser("", $_SESSION["user_id"]);
			SessionUtil::getInstance()->destroySession();
			echo TemplateUtil::render("/user/delete_account_done", []);
		} else {
			echo TemplateUtil::render("/user/delete_account", []);
		}
	} else {
		header("Location: /index.php");
	}
