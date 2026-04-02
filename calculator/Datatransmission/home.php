<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if(isset($_POST['submit'] )){
        $name=$_POST['username'];
        $age=$_POST['age'];
        $profile=$_FILES['profile'];
        echo"My name is $name, I am $age years old";
        print_r($profile);
    }
    ?>
</body>
</html>