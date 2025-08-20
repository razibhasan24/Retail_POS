<?php
	echo Menu::item([
		"id"=>"Purchase",
		"name"=>"Purchase",
		"icon"=>iconClass([
			
			"rspos"=>"fas fa-solid fa-head-side-virus",
			
		]),
		"route"=>"#Purchase",
		"links"=>[
			["route"=>"purchase/create","text"=>"Create Purchase",
			"icon"=>iconClass([
				
			"rspos"=>"fas fa-question-circle",
		
			])],
			["route"=>"purchase","text"=>"Manage Purchase",
			"icon"=>iconClass([
				
				
				"rspos"=>"fas fa-question-circle",
				
			])],
		]
	]);
