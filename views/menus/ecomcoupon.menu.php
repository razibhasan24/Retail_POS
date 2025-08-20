<?php
	echo Menu::item([
		"id"=>"EcomCoupon",
		"name"=>"Ecomcoupon",
		"icon"=>iconClass([
		
			"rspos"=>"fas fa-question-circle",
			
		]),
		"route"=>"#EcomCoupon",
		"links"=>[
			["route"=>"ecomcoupon/create","text"=>"Create Ecomcoupon",
			"icon"=>iconClass([
				
			"rspos"=>"fas fa-question-circle",
			
			])],
			["route"=>"ecomcoupon","text"=>"Manage Ecomcoupon",
			"icon"=>iconClass([
				
				"rspos"=>"fas fa-question-circle",
			
			])],
		]
	]);
