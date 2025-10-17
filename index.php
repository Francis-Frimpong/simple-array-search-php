

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search app</title>
</head>
<body>


    <h1 style="text-align: center;">Search</h1>
    <form action="index.php" method="post">
        <label for="search">Search</label><br>
        <input type="search" name="search"><br>
        <input type="submit" value="Search">
    </form> <br>

    <?php
        
        $data = [
            "Apple",
            "Banana",
            "Orange",
            "Mango",
            "Pineapple",
            "Grapes",
            "Strawberry",
            "Watermelon",
            "Blueberry",
            "Cherry",
            "Papaya",
            "Kiwi",
            "Avocado",
            "Lemon",
            "Coconut",
            "Peach",
            "Pear",
            "Guava",
            "Blackberry",
            "Dragonfruit"
        ];



        if(isset($_POST["search"])){
            $getData = $_POST["search"];
             if(empty($_POST["search"])){
                echo'Please enter search term!';
            }else{
                $index = array_search( $getData, $data);
    
                if(!in_array($getData, $data)){
                    echo"Search item can't be found!";
                }
                else{
                    echo $data[$index];
    
                }

            }

        }

       
        
    ?>
</body>
</html>