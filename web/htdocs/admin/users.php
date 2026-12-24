<?php
	require_once("../../classes/AdminUtil.php");
	require_once("../../classes/UserUtil.php");
	
	if (AdminUtil::getInstance()->checkAccess()) {
		$db = DBUtil::getInstance()->getDB();
		$status = 0;
		if ($_POST["action"] === "edit_user") {
			$admin_access = array_key_exists("adminAccess", $_POST) ? 1 : 0;
			$stmt = $db->prepare("update sys_users set dion_ppp_id=?, dion_email_local=?, log_in_password=?, admin_access=? where id=?");
			$stmt->bind_param("sssii", $_POST["dionPppId"], $_POST["dionEmail"], $_POST["dionPassword"], $admin_access, $_POST["accountId"]);
			if ($stmt->execute()) {
				$status = 1;
				$stmt = $db->prepare("select email from sys_users where id=?");
				$stmt->bind_param("i", $_POST["accountId"]);
				$stmt->execute();
				$email = DBUtil::fancy_get_result($stmt)[0]["email"];
				UserUtil::getInstance()->sendEditUserEmail($_POST["editReason"], $email);
			} else {
				$status = 2;
			}
		} else if ($_POST["action"] === "close_user") {
			$db->beginTransaction();
			try {
				$stmt = $db->prepare("delete from sys_users where id=?");
				$stmt->bind_param("sssii", $_POST["dionPppId"], $_POST["dionEmail"], $_POST["dionPassword"], $admin_access, $_POST["accountId"]);
				if ($stmt->execute()) {
					// TODO: delete all personal info!
					$status = 1;
					$stmt = $db->prepare("select email from sys_users where id=?");
					$stmt->bind_param("i", $_POST["accountId"]);
					$stmt->execute();
					$email = DBUtil::fancy_get_result($stmt)[0]["email"];
					UserUtil::getInstance()->sendCloseUserEmail($_POST["editReason"], $email);
				} else {
					$status = 2;
				}
				$db->commit();
			} catch (mysqli_sql_exception $e) {
				$db->rollback();
				$status = 2;
			}
		}
		$stmt = $db->prepare("select * from sys_users");
		$stmt->execute();
		$users = DBUtil::fancy_get_result($stmt);
		$config = ConfigUtil::getInstance()->getConfig();
		$email_domain = $config["email_domain_dion"];
		echo TemplateUtil::render("/admin/users", ["users" => $users, "email_domain" => $email_domain, "status" => $status]);
	} else {
		echo TemplateUtil::render("/admin/access-denied", []);
	}
?>
