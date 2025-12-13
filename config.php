<?php
//Detect environment
$isProduction =false;
if(isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST']=== 'hackingworld.wuaze.com'){
    $isProduction = true;
}
if($isProduction){
    //Production (Infinityfree)
    define('DB_HOST', 'sql104.infinityfree.com');
    define('DB_NAME', 'if0_40629190_db_contact_app');
    define('DB_USER', 'if0_40629190');
    define('DB_PASS', 'iENwn8JXJgKLTW');
}else{
    //Local(WAMP)
    define('DB_HOST','localhost');
    define('DB_NAME','db_contacts');
    define('DB_USER','root');
    define('DB_PASS','');
}
?>