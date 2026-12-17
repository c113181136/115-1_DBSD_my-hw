<?php
$file = "Cabo.JPG";
$fileData = exif_read_data($file);
header("Content-Type: " . $fileData['MimeType']);
header("Content-Length: " . $fileData['FileSize']);
readfile($file);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch9-2-7a.php</title>
</head>
<body>
<?php 
$file = "Cabo.JPG";
$fileData = exif_read_data($file);
$fileEncode = base64_encode(file_get_contents($file));
echo '<img src="data:'.$fileData['MimeType'].';base64,'.$fileEncode.'"/>';
?>
</body>
</html>