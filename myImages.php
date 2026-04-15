<?php
$connection = mysqli_connect("localhost", "root", "", "file-upload");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All of my Images</title>
</head>
<body>

    <table>
        <tr>
            <th>name</th>
            <th>Images</th>
        </tr>
        
        <?php
        $select_query = "SELECT * FROM images";
        $result = mysqli_query($connection, $select_query);

        while($show = mysqli_fetch_array($result)){
        ?>
        <tr>
            <td> <?php echo $show['name']?>  </td>
            <td>   <img src="./uploads/<?php echo $show['image']?>"></td>
        </tr>
        <?php
        }
        ?>
    </table>


</body>
</html>