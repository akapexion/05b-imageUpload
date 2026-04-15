<?php
$connection = mysqli_connect("localhost", "root", "", "file-upload");
if(isset($_POST['submit'])){
    $nameField = $_POST['myNameField'];

    $imageField = $_FILES['myImageField']['name'];
    $tmpImageField = $_FILES['myImageField']['tmp_name'];
    $destination = "./uploads/".$imageField;
    $extension = pathinfo($imageField, PATHINFO_EXTENSION);

    if($extension == "jpg" || $extension == "png" || $extension == "jpeg"){
        if(move_uploaded_file($tmpImageField, $destination)){
            $insert_query = "INSERT INTO images(name, image) VALUES('$nameField', '$imageField')";
            $result = mysqli_query($connection, $insert_query);
        }
    }
    else {
        echo "Kindly upload the correct format for image";
    }
}
else {
    echo "Check Your Form";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload</title>
</head>
<body>
    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="myNameField">

        <input type="file" name="myImageField">

        <button name="submit">Submit</button>
    </form>
</body>
</html>