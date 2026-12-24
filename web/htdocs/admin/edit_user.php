<?php
	require_once("../../classes/AdminUtil.php");
	
	if (AdminUtil::getInstance()->checkAccess()) {
		if (array_key_exists("id", $_GET)) {
			$db = DBUtil::getInstance()->getDB();
			$stmt = $db->prepare("select * from sys_users where id=?");
			$stmt->bind_param("i", $_GET["id"]);
			$stmt->execute();
			$user = DBUtil::fancy_get_result($stmt)[0];
			$config = ConfigUtil::getInstance()->getConfig();
			$email_domain = $config["email_domain_dion"];
			echo TemplateUtil::render("/admin/edit_user", ["user" => $user, "email_domain" => $email_domain]);
		} else {
			header("Location: /admin/users.php?lang=".$_GET["lang"]);
		}
	} else {
		echo TemplateUtil::render("/admin/access-denied", []);
	}
?>
