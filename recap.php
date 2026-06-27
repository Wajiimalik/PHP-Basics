<?php

if(isset($_POST["btn_save"]))
{
    $name = $_POST["emp_name"];
    $sal = $_POST["salary"];

    echo "Name: $name, Salary: $sal";
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emp.s</title>
</head>
<body>

    <form action="recap.php" method="post"> 
        <label for="">Emp Name</label>
        <input type="text" name="emp_name">
        <br><br>

        <label for="">Salary</label>
        <input type="number" name="salary">
        <br><br>

        <input type="submit" value="Save" name="btn_save">
    </form>
    
</body>
</html>