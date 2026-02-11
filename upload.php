<!DOCTYPE html>
<html>
<head>
    <title>File Upload</title>
</head>
<body>

<h2>Upload File</h2>

<form method="POST" enctype="multipart/form-data">
    Select file:
    <input type="file" name="myfile" required>
    <input type="submit" name="upload" value="Upload">
</form>

<?php

if(isset($_POST['upload'])){

    $targetDir = "uploads/";
    $fileName = basename($_FILES["myfile"]["name"]);
    $targetFile = $targetDir . $fileName;

    if(move_uploaded_file($_FILES["myfile"]["tmp_name"], $targetFile)){
        echo "<p style='color:green;'>File Uploaded Successfully!</p>";
        echo "<a href='download.php?file=$fileName'>Download File</a>";
    } else {
        echo "Error uploading file.";
    }
}

?>

</body>
</html>
