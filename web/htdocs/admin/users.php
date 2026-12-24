<?php
	require_once("../../classes/AdminUtil.php");
	
	if (AdminUtil::getInstance()->checkAccess()) {
		$db = DBUtil::getInstance()->getDB();
		$stmt = $db->prepare("select * from sys_users");
		$stmt->execute();
		$users = DBUtil::fancy_get_result($stmt);
		echo TemplateUtil::render("/admin/users", ["users" => $users]);
	}
?>
