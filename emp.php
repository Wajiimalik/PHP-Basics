<?php

$errorSal = null;
$errorName = null;

if(isset($_POST["btn_save"]))
{
    $name = $_POST["emp_name"];
    $sal = $_POST["salary"];

    if($sal <= 0)
    {
        $error = true;
        $errorSal = "Invalid Salary!";
    }
    if(strlen($name) < 5)
    {
        $error = true;
        $errorName = "Length must br greater than 4!";
    }

    if(!isset($error))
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

    <form action="emp.php" method="post"> 
        <label for="">Emp Name</label>
        <input type="text" name="emp_name" value="<?php echo isset($error) ? $name : ""; ?>" >
        <?php echo isset($error) ? $errorName : ""; ?>
        <br><br>

        <label for="">Salary</label>
        <input type="number" name="salary" value="<?php echo isset($error) ? $sal : ""; ?>">
        <?php echo isset($error) ? $errorSal : ""; ?>
        <br><br>

        <input type="submit" value="Save" name="btn_save">
    </form>
    
</body>
</html>