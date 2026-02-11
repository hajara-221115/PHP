<?php

$filename = "sample.txt";

/* ---------- WRITE ---------- */
$file = fopen($filename, "w");
fwrite($file, "Hello PHP File Handling!\n");
fclose($file);

/* ---------- READ ---------- */
$file = fopen($filename, "r");
$content = fread($file, filesize($filename));
fclose($file);

echo "<h3>File Content:</h3>";
echo nl2br($content);

/* ---------- FILE INFO ---------- */

echo "<h3>File Information:</h3>";
echo "Exists: " . (file_exists($filename) ? "Yes" : "No") . "<br>";
echo "Size: " . filesize($filename) . " bytes<br>";
echo "Type: " . filetype($filename) . "<br>";
echo "Last Access: " . date("Y-m-d H:i:s", fileatime($filename)) . "<br>";
echo "Last Modified: " . date("Y-m-d H:i:s", filemtime($filename)) . "<br>";
echo "Created: " . date("Y-m-d H:i:s", filectime($filename)) . "<br>";
echo "Permissions: " . substr(sprintf('%o', fileperms($filename)), -4) . "<br>";
echo "Inode: " . fileinode($filename) . "<br>";

/* ---------- COPY ---------- */
copy($filename, "copy_sample.txt");

/* ---------- RENAME ---------- */
rename("copy_sample.txt", "renamed_sample.txt");

/* ---------- DIRECTORY ---------- */
echo "<h3>Files in Current Directory:</h3>";
$files = scandir(".");
foreach($files as $file){
    echo $file . "<br>";
}

/* ---------- MAKE & REMOVE DIRECTORY ---------- */
mkdir("test_folder");
rmdir("test_folder");

/* ---------- DELETE FILE ---------- */
unlink("renamed_sample.txt");

?>
