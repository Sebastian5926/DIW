<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Lista</h1>
    <ul>
        <?php 
        $lista = ["fresa", "manzana", "pera", "naranja", "limon"];
        foreach ($lista as $fruta) {
            echo "<li>$fruta</li>";
        }
        ?>
    </ul>
</body>
</html>