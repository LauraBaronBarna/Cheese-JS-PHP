<?php 
 $errors = [];
 $data = [];
 $input = $_GET;

 $sent = count($input) > 0; 
 $is_valid = false;

 if ($sent) {
    $is_valid = validate($data, $errors, $input);
}

 function validate(&$data, &$errors, $input) {
     // CREATE VALIDATION LOGIC HERE!
     if(!isset($input["name"]) || strlen(trim($input["name"])) < 4){
        $errors[] = "Provide a name with at least 4 characters without spaces!";
     }else{
        $data["name"] = $input["name"];
     }

     if(!isset($input["type"]) || !preg_match('/^[a-zA-Z\s]/', $input["type"])){
        $errors[] = "Provide the type!";
     }else{
        $data["type"] = $input["type"];
     }

     if(!isset($input["age_m"]) || !filter_var($input["age_m"], FILTER_VALIDATE_INT)){
        $errors[] = "Provide the age of the cheese!";
     }else{
        $data["age_m"] = $input["age_m"];
     }

     if(isset($input["origin"])){
        $data["origin"] = $input["origin"];
     }

     return count($errors) === 0;
 }

  // Add to the JSON if valid!
  if($is_valid){
    $cheese_stk = file_get_contents("cheese_stock.json");
    $cheeses = json_decode($cheese_stk, true);

    $cheeses[] = $data;

    $json = json_encode( $cheeses );
    file_put_contents("cheese_stock.json", $json);
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Cheese Arrived!</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>New Cheese Arrived!</h1>

    <form action="addcheese.php" method="get" novalidate> 
        <h4>Cheese Name</h4>
        <input type="text" name="name" value="<?= $input['name'] ?? '' ?>">
        
        <h4>Place of Origin</h4>
        <select name="origin">
            <option value="gr">Greece</option>
            <option value="fr">France</option>
            <option value="it">Italy</option>
            <option value="ger">Germany</option>
        </select>
        
        <h4>Type</h4>
        <input type="text" name="type" value="<?= $input['type'] ?? '' ?>">
        
        <h4>Age (in months)</h4>
        <input type="number" name="age_m" value="<?= $input['age_m'] ?? '' ?>">
        
        <input type="submit" value="Submit">
    </form>
    <div id="results">
        <?php if ($sent && $is_valid) : ?>
            <!-- Display this if valid -->
            <h2>Successful Addition! 😍</h2>
            <a href='index.php'>Back to homepage</a>
        <?php elseif ($sent && !$is_valid) : ?>
            <!-- Display this if not valid -->
            <h2>Failed Addition! 😢😭</h2>
            <ul id="errors">
                <?php foreach($errors as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>

    <ul id="help">
            <li><a href="addcheese.php?name=&origin=gr&type=&age_m=">❌cheesename ❌cheesetype ❌cheeseage</a></li>
            <li><a href="addcheese.php?name=Feta&origin=gr&type=&age_m=">✅cheesename ❌cheesetype ❌cheeseage</a></li>
            <li><a href="addcheese.php?name=Feta&origin=gr&type=white&age_m=">✅cheesename ✅cheesetype ❌cheeseage</a></li>
            <li><a href="addcheese.php?name=Feta&origin=gr&type=white&age_m=3">✅cheesename ✅cheesetype ✅cheeseage</a></li>
    </ul>
</body>
</html>
