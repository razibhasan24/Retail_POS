<?php
	echo Menu::item([
		"id"=>"Account",
		"name"=>"Account",
		"icon"=>iconClass([
			
			"rspos"=>"fas fa-solid fa-cash-register",
		
		]),
		"route"=>"#Account",
		"links"=>[
			["route"=>"moneyreceipt/create","text"=>"Create MR",
			"icon"=>iconClass([
		
			"rspos"=>"fas fa-question-circle",
		
			])],
			["route"=>"moneyreceipt","text"=>"Manage MR",
			"icon"=>iconClass([
				
				"rspos"=>"fas fa-question-circle",
			
			])],["route"=>"invoice/create","text"=>"Create Invoice",
			"icon"=>iconClass([
		
			"rspos"=>"fas fa-question-circle",
			
			])],
			["route"=>"invoice","text"=>"Manage Invoice",
			"icon"=>iconClass([
				
				"rspos"=>"fas fa-question-circle",
				
			])],
		]
	]);
