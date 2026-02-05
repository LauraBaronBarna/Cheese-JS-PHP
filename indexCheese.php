<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cheeseology Department Stock</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cheeseology Department Stock</h1>
    <?php 
        $cheese_stk = file_get_contents("cheese_stock.json"); //Lee todo el file y lo devuelve como string. Debe ser string para que el json decode pueda procesarlo 
        $cheeses = json_decode($cheese_stk, true); //Convierte el string en php (arrays)
    ?>
    <table> <!-- Cheese table -->
        <tr>
            <th>Origin</th>
            <th>Name</th>
            <th>Type</th>
            <th>Age (months)</th>
        </tr>

        <?php foreach($cheeses as $cheese) : ?>
            <tr class="<?= $cheese["age_m"] >= 24 ? "old" : "" ?>">
                <td><img src="img/<?= $cheese["origin"] ?>.png" ></td>
                <td><?php echo $cheese["name"] ?></td>
                <td><?php echo $cheese["type"] ?></td>
                <td><?php echo $cheese["age_m"] ?></td>
            </tr>
        <?php endforeach ?>
    </table>

    <a href='addcheese.php'>New cheese has arrived!</a>
</body>
</html>
