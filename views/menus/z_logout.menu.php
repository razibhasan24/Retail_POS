<?php
	echo Menu::item([
    "id"=>"logout",
		"name"=>"Logout",	
		"icon"=>iconClass([

			"rspos"=>"fas fa-solid fa-eye-slash",
		
		]),
		"route"=>"$base_url/logout.php"
	]);
