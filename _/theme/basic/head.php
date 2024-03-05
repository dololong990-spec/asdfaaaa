<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가
?>
<?php
if(G5_IS_MOBILE == true){
    include("/var/www/toto/m/head.php");
} else {
    include("/var/www/toto/head.php");
} ?>