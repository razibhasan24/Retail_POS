<?php   
   //Remote
   
    // define("SERVER","localhost");
    // define("USER","razib");
    // define("DATABASE","wdpf63_razib");
    // define("PASSWORD","5686@;;");

   //Local
   
    define("SERVER","localhost");
    define("USER","root");
    define("DATABASE","test");
    define("PASSWORD","");

    $db=new mysqli(SERVER,USER,PASSWORD,DATABASE);
    $tx="core_";
    

?>