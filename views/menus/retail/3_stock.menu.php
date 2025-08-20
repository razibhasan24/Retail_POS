<?php
	Menu::item([
		"id"=>"stock",
		"name"=>"Stock",		
		"icon"=>iconClass([
			"adminlte"=>"nav-icon fa fa-wrench",
		    "staradmin"=>"mdi mdi-grid-large menu-icon",
			"rspos"=>"fas fa-solid fa-warehouse",
			"deskapp"=>"nav-icon fa fa-wrench"
		]),
		"route"=>"#stock",
		"links"=>[
			["route"=>"stock/create",
			"text"=>"Create Stock",
			"icon"=>iconClass([
	
				"rspos"=>"far fa-circle nav-icon",

			])],
            ["route"=>"stock",
			"text"=>"Manage Stock",
			"icon"=>iconClass([

				"rspos"=>"far fa-circle nav-icon",

			])],
            ["route"=>"stock/balance",
			"text"=>"Stock Balance",
			"icon"=>iconClass([

				"rspos"=>"far fa-circle nav-icon",
				
			])]
			
		]
	]);
