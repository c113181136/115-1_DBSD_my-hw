<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch9-2-5.php</title>
</head>
<body>
<?php 
$file = 'mybooks.txt';  
if (file_exists($file)) {
   $lines = file($file);  
   foreach ($lines as $line_num => $line) {
      echo "$line_num : " . $line . "<br/>";
   }
} else 
   print "檔案 $file 不存在<br/>";
?>
</body>
</html>