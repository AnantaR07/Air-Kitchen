<?php
echo file_exists("trigger.txt") ? file_get_contents("trigger.txt") : "0";
?>