<?php
if(isset($_POST["btn_print"]))
{

    // test with
    // <script>alert('XSS')</script>
    //  paste form
    
    echo htmlspecialchars($_POST["comment"]);
    // echo "<br>" . $_POST["comment"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XSS</title>
</head>
<body>
    <form action="xss.php" method="post">
        <label for="">Comment</label>
        <textarea type="text" name="comment"></textarea>

        <input type="submit" value="Print" name="btn_print">
    </form>
</body>
</html>