<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Functions in php</title>
</head>
<body>
  <?php 
  echo '1) function declaration <br>';
  function sayHello(){
    echo "Hello World!<br>";
  }
  sayHello();

  echo '2) functions with parameters:<br>';
  function greet($name){
    echo "Hello, $name!";
  }
  greet("Alice");

  echo "<br>";

  echo '3) functions with returning values:<br>';
  function add($a,$b){
    return $a + $b;
  }
  $result = add(2,4);
  echo "Result: " . $result . "<br>";
  
  echo '4) function: pass by value: <br>';

  function addFive($num){
    $res = $num + 5;
    return $res;
  }

  $n = 10;

  $result1 = addFive($n);
  echo "value of res: $result1" . " value of n: $n(didn't change:remains original)<br><br>";


  echo "5) functions: pass by reference:<br>";

  function addFiveRef(&$num){
    return $num += 10;
  }
  $n =10;
  echo "Result: " . $num = addFiveRef($n) . " and value of n: $n(Changed.)<br>";

  echo "6) string manipulation functions:<br>";

  function manipulation($name){
    return ucfirst(strtolower($name)); 
    // ucfirst=upercasefirstletter of the string
    //string to lowercase = lowercase all letter of the string.
  }
  echo "Result of string manipulation: " . manipulation("sHAHIDUL") . "<br>";

  echo "7)funtions: array as an arguments<br>";
  function calculateData($items)
  {
    $count = count($items);

    $totalSum = 0;

    foreach($items as $values){
      $totalSum = $totalSum + $values;
    }

    return [$count, $totalSum];
  }

  $steps = array(1,2,3,4,5,11,22,33,44,55);
  
  // list($res, $sum) = calculateData($steps);
  // or
  [$res, $sum] = calculateData($steps);


 /* Why array($res, $sum) = ... fails:
array() is a command used to create a new array.

list() or [] (on the left side) are commands used to destructure (break apart) an existing array.
*/
  echo "Count: $res + Sum: $sum <br>";


  echo "8) Returning of an array:<br>";
  function getStats(){
    return [10, 500]; // return as an array
  }

  list($c,$d) = getStats();
  echo "$c and $d <br>";
  [$a,$b] = getStats();
  echo $a . " " . $b . "<br>";

  echo "Type hinting: ensure the funtion get the correct data type: <br>";

  function imp(int $aa, int $bb){
    return $aa + $bb;
  }
  echo "Res: " . imp("5",5); echo "<br>";

  echo "9) funtions: closures<br>";
  $greet = function($name){
    echo "Hi, $name";
  };

  $greet("Bom"); echo "<br>";

  echo "10) Accepts multiple numbers of arguments as an array:<br>";
  function smAll(...$num){
    return array_sum($num);
  }

  echo "Res: " . smAll(2,3,4,5,1,2,3,4,5,6) . "<br>";


  ?>
</body>
</html>