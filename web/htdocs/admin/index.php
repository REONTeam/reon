<?php
	require_once("../../classes/AdminUtil.php");
	
	if (AdminUtil::getInstance()->checkAccess()) {
		echo TemplateUtil::render("/admin/index", []);
	} else {
		echo TemplateUtil::render("/admin/access-denied", []);
	}
?>
