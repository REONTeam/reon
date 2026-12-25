<?php
	require_once("../../classes/AdminUtil.php");
	
	if (AdminUtil::getInstance()->checkAccess()) {
		if (array_key_exists("id", $_GET)) {
			$db = DBUtil::getInstance()->getDB();
			$stmt = $db->prepare("select * from sys_users where id=?");
			$stmt->bind_param("i", $_GET["id"]);
			$stmt->execute();
			$user = DBUtil::fancy_get_result($stmt)[0];
			echo TemplateUtil::render("/admin/close_user", ["user" => $user]);
		} else {
			header("Location: /admin/users.php?lang=".$_GET["lang"]);
		}
	} else {
		echo TemplateUtil::render("/admin/access-denied", []);
	}
?>
