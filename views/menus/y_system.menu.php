<?php
	echo Menu::item([
		"id"=>"system",
		"name"=>"System",			
		"icon"=>iconClass([
		
			"rspos"=>"fas fa-solid fa-sun",
			
		]),
		"route"=>"#system",
		"links"=>[
			["route"=>"System/ChangeTheme",
			"text"=>"Change Theme",
			"icon"=>iconClass([
				
				"rspos"=>"far fa-circle nav-icon",
			])],
			["route"=>"Themes",
			"text"=>"Manage Themes",
			"icon"=>iconClass([
				
				"rspos"=>"far fa-circle nav-icon",
			])],
		]
	]);
