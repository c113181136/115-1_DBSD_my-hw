<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch9-2-4.php</title>
</head>
<body>
<?php
$file = 'mybooks.txt';  

if (file_exists($file)) {
   $fp = fopen($file, "r"); 
   
   $contents = fread($fp, filesize($file));
   print "檔案內容: <br/>";
   echo nl2br($contents);
   fclose($fp);  
} else 
   print "檔案 $file 不存在<br/>";
?>
</body>
</html>