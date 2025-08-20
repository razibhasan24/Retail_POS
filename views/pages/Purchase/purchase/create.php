<?php
Page::open();
Row::open();
Col::open();
Card::open(["title" => "Purchase Invoice","class-title"=>"text-light bg bg-success fs-5 fw-bolder d-flex justify-content-center align-items-center"]);

Doc::open(["name" => "purchase_invoice"]);

Card::close();
Col::close();
Row::close();
Page::close();
