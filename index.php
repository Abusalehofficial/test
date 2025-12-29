<?php
require ("app/int.php");
error_reporting(0);
date_default_timezone_set('Asia/Kolkata');

$maintenance = 3;




if ($maintenance == 1) {
    include('files/maintance.php');
    exit();
}

 $first_route  = explode('?',$_SERVER["REQUEST_URI"]);
$gets         = explode('&',$first_route[1]);
  foreach ($gets as $get) {
    $get = explode('=',$get);
    $_GET[$get[0]]  = $get[1];
  }
$routes       = array_filter( explode('/',$first_route[0]) );
 
    foreach ($routes as $index => $value):
      $route[$index-1] = $value;
    endforeach;
  

   if(route(0)){
        if (file_exists('files/'.route(0).'.php')){
       
      load_file('files/'.route(0).'.php');
      
        }else{
                  load_file('404.php');

        }
exit();  
 } 
 
 
 



 load_file('theme.php');


   

 

?>
 