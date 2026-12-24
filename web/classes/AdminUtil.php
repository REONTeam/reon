<?php
	require_once("TemplateUtil.php");
	require_once("DBUtil.php");
	require_once("SessionUtil.php");

	class AdminUtil {
		private static $instance;

		private final function __construct() {}

		public static function getInstance() {
			if (!isset(self::$instance)) {
				self::$instance = new AdminUtil();
			}
			return self::$instance;
		}

		public function checkAccess() {
			session_start();
			if (!SessionUtil::getInstance()->isSessionActive()) {
				echo TemplateUtil::render("/admin/index", ["access_ok" => false]);
				return false;
			}
			$db = DBUtil::getInstance()->getDB();
			$stmt = $db->prepare("select admin_access from sys_users where id=?");
			$stmt->bind_param("i", $_SESSION["user_id"]);
			$stmt->execute();
			if (!DBUtil::fancy_get_result($stmt)[0]["admin_access"]) {
				echo TemplateUtil::render("/admin/index", ["access_ok" => false]);
				return false;
			}
			return true;
		}
	}
?>
