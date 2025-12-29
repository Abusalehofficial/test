<?php
function isMobile() {
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $mobileKeywords = ['Mobile', 'Android', 'iPhone', 'iPad', 'Windows Phone'];

    foreach ($mobileKeywords as $keyword) {
        if (stripos($userAgent, $keyword) !== false) {
            return true;
        }
    }

    return false;
}
function js_by_abu($response){
 echo json_encode($response);
exit();
    
}
function base($furl = '', $surl = '') {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    if($furl){
        
          $host = $furl.$host;
  
    }elseif($surl){
               $host = $host."/".$surl;
   
    }
    return $protocol . "://" . $host;
}

function load_file($file_path) {
     if (file_exists($file_path)) {
         require $file_path;
        return true;
    } else {
     
         return false;
    }
}

 function route($index) {
    global $route;
    if (isset($route[$index])) {
      
        return $route[$index];
    } else {
        return false;
    }
}