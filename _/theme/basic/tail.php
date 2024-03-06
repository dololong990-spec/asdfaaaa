<?php
if(G5_IS_MOBILE == true){
    include("/var/www/toto/m/side_menu.php");
    include("/var/www/toto/m/tail.php");
} else {
    include("/var/www/toto/tail.php");
} ?>