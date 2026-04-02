<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <a href="goodmorning.php? name=">click me</a>
</head>

<body>
<?php
if ($set($_GET["name"])){
    $name=$_GET["name"];
}
else
echo "name donot exist"
?>
</body>

</html>