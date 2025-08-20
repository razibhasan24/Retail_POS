<?php
	echo Menu::item([
		"id"=>"Company",
		"name"=>"Company",
		"icon"=>iconClass([
			
			"rspos"=>"fas fa-solid fa-head-side-virus",
		
		]),
		"route"=>"#Company",
		"links"=>[
			["route"=>"company/create","text"=>"Create Company",
			"icon"=>iconClass([
			"rspos"=>"fas fa-question-circle",
			
			])],
			["route"=>"company","text"=>"Manage Company",
			"icon"=>iconClass([
			
				"rspos"=>"fas fa-question-circle",
			
			])],
		]
	]);
