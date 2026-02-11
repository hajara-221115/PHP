<?php
$uploadDir = "uploads/";

/* DELETE FILE */
if(isset($_GET['delete'])){
    unlink($uploadDir . $_GET['delete']);
    header("Location: file_manager.php");
}

/* DOWNLOAD */
if(isset($_GET['download'])){
    $file = $uploadDir . $_GET['download'];
    if(file_exists($file)){
        header("Content-Disposition: attachment; filename=" . basename($file));
        readfile($file);
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Mini File Manager</title>
</head>
<body>

<h2>Mini File Manager</h2>

<!-- Upload -->
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <input type="submit" name="upload" value="Upload">
</form>

<?php
if(isset($_POST['upload'])){
    move_uploaded_file($_FILES['file']['tmp_name'], $uploadDir.$_FILES['file']['name']);
    echo "File Uploaded!";
}
?>

<h3>Uploaded Files</h3>

<table border="1">
<tr>
    <th>File Name</th>
    <th>Size</th>
    <th>Last Modified</th>
    <th>Actions</th>
</tr>

<?php
$files = scandir($uploadDir);
foreach($files as $file){
    if($file != "." && $file != ".."){
        echo "<tr>";
        echo "<td>$file</td>";
        echo "<td>".filesize($uploadDir.$file)." bytes</td>";
        echo "<td>".date("Y-m-d H:i:s", filemtime($uploadDir.$file))."</td>";
        echo "<td>
                <a href='?download=$file'>Download</a> |
                <a href='?delete=$file'>Delete</a>
              </td>";
        echo "</tr>";
    }
}
?>

</table>

</body>
</html>
