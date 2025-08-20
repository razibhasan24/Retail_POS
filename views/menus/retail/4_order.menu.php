<?php
echo Menu::item([
	"id" => "order",
	"name" => "Order & Sales",
	"icon" => iconClass([

		"rspos" => "fas fa-solid fa-truck",

	]),
	"route" => "#order",
	"links" => [
		[
			"route" => "order/create",
			"text" => "Create Order",
			"icon" => iconClass([
				"rspos" => "far fa-circle nav-icon",

			])
		],
		[
			"route" => "order",
			"text" => "Manage order",
			"icon" => iconClass([

				"rspos" => "far fa-circle nav-icon",

			])
		],
	]
]);
