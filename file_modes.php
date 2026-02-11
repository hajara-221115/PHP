<?php

echo "<h3>File Modes Demonstration</h3>";

/* r mode */
$file = fopen("sample.txt", "r");
echo "Opened in r mode (Read only)<br>";
fclose($file);

/* w mode */
$file = fopen("sample.txt", "w");
fwrite($file, "Data overwritten\n");
fclose($file);
echo "Opened in w mode (Old data erased)<br>";

/* a mode */
$file = fopen("sample.txt", "a");
fwrite($file, "Appended data\n");
fclose($file);
echo "Opened in a mode (Data appended)<br>";

/* x mode */
$file = fopen("newfile.txt", "x");
fwrite($file, "New file created\n");
fclose($file);
echo "Opened in x mode (Create new file)<br>";

/* r+ mode */
$file = fopen("sample.txt", "r+");
fwrite($file, "Modified using r+ mode\n");
fclose($file);
echo "Opened in r+ mode (Read & Write)<br>";

?>
