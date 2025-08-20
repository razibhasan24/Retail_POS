<?php
    	echo Menu::item([
		"id"=>"dashboard",
		"name"=>"Dashboard",		
		"icon"=>iconClass([

			"rspos"=>"fas fa-solid fa-landmark",
			
		]),
		"route"=>"#dashboard",
		"links"=>[
			["route"=>"Home",
			"text"=>"Home",
			"icon"=>iconClass([

				"rspos"=>"fas fa-solid fa-landmark",
			])],
			["route"=>"Home/summary",
			"text"=>"Summary",
			"icon"=>iconClass([
			
				"rspos"=>"far fa-circle nav-icon",
			])],
		
        ]
	]);


	
