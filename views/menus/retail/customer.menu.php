<?php
	echo Menu::item([
		"id"=>"Customer",
		"name"=>"Customer",
		"icon"=>iconClass([

			"rspos"=>"fas fa-solid fa-users",
	
		]),
		"route"=>"#Customer",
		"links"=>[
			["route"=>"customer/create","text"=>"Create Customer",
			"icon"=>iconClass([
				
			"rspos"=>"fas fa-question-circle",
		
			])],
			["route"=>"customer","text"=>"Manage Customer",
			"icon"=>iconClass([
			
				"rspos"=>"fas fa-question-circle",
				
			])],
		]
	]);
