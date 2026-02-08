<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Loop</title>
</head>
<body>
  <?php
  
  // while loop 
  $count = 1;
  while($count <= 16) //This loop checks the condition before doing anything. If the condition is false at the start, it won't run at all.
    {
      echo "Step number: $count <br>";
      $count++;
    }

    echo '<br>';

    //for loop
    for($i = 1; $i<=10; $i++)
      {
        if($i % 2 == 0)
          {
            echo "$i is even. <br>";
          }
          else{
            echo "$i is odd. <br>";
          }
      }

      //break in while loop

      $i = 1;
      while($i <=10)
        {
          if($i == 5)
            {
              echo "Found $i! <br>";
              break;
            }
            echo "$i ";
            $i++;

        }

        $j = 1;
      while($j <=10)
        {
          if($j == 5)
            {
              echo "Found $j! ";
              $j++; // <--- ADD THIS HERE so $j becomes 6
              continue; //skipping 5
            }
            echo "$j ";
            $j++;

        }
        echo "<br>";

        for($k =1;$k<=10;$k++)
          {
            if($k == 5)
              {
                echo "Found $i! ";
                continue;
              }
              echo "$k ";
          }

          echo "<br>";
          //foreach loop

          $colors = array("float","brave","red","wine","blue","sky");
          echo "Using of foreach loop in php <br>";
          foreach($colors as $val)
            {
              echo "$val <br>";
            }
                echo "<br>";



          // foreach loop on associative array
          /*
          Associative arrays are different, associative arrays use named keys, and when looping through them, you might also want to keep the key name as well as the value. */

          echo "foreach loop as key => value: <br><br>";
          $numbers = array("Peter"=>"35", "Ben"=>"29","Joe"=>"54");

          foreach($numbers as $key => $value){
            echo("$key: $value <br>");
          }

        //foreach as break

        echo "<br>foreach as break: <br>";
        foreach($colors as $x)
          {
            if($x == "red"){
              echo "$x is found!<br>";
              break;
            }
            echo "$x, ";
          }

          //foreach as continue

          echo "<br>foreach as continue: (Skip red): <br>";
        foreach($colors as $x)
          {
            if($x == "red") continue;
            echo "$x ";
          }

          

  ?>

</body>
</html>