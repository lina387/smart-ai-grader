<?php
$myfile = fopen("model.txt", "r") or die("Error: Unable to open file!");
echo fread($myfile, filesize("model.txt"));
fclose($myfile);
?>