<?php
	echo Menu::item([
		"id"=>"inventory",
		"name"=>"Inventory",		
		"icon"=>iconClass([
		
			"rspos"=>"fas fa-solid fa-cubes",
		
		]),
		"route"=>"#inventory",
		"links"=>[
			["route"=>"product/create",
			"text"=>"Create Product",
			"icon"=>iconClass([
			
				"rspos"=>"far fa-circle nav-icon",
			])],
			["route"=>"product",
			"text"=>"Manage Product",
			"icon"=>iconClass([
			
				"rspos"=>"far fa-circle nav-icon",
			])],
			["route"=>"productcategory/create",
			"text"=>"Create Category",
			"icon"=>iconClass([
				
				"rspos"=>"far fa-circle nav-icon",
			])],
			
			["route"=>"productcategory",
			"text"=>"Manage Category",
			"icon"=>iconClass([
				
				"rspos"=>"far fa-circle nav-icon",
			])],
		]
	]);
