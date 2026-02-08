<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <?php 
  echo 'Hello world of php.';

  
  $food = "Pizza";
  // $Food = "Burger";
  echo ' I love to eat ' . $food . '.' . '<br>';
  # echo ' I love to eat ' . $Food;
  /* Multiline 
  Comment
  */

  $age = 10;

  echo ' My age is ' . $age . '.' . '<br>';

  $x = 10; $y = 20;
  echo 'x + y ==' . $x + $y . '<br>';

  echo ($x + $y) . '<br>';
  print $x + $y . '<br>';
  print ($x + $y) . '<br>';

  // $foods = print('Drinks');

  /* 
  Why you see "Drinks1"
When you write $foods = print('Drinks');, two things happen:

The Action: PHP executes the print command, which immediately outputs Drinks to the screen.

The Assignment: Because print always returns the integer 1 upon success, the variable $foods is assigned the value 1.

So, when you later run echo $foods;, it prints that stored 1. If you run them together, it looks like Drinks1. */


/*   $Foods = echo('Drinks');
 When you try $Foods = echo('Drinks');, PHP throws a Parse Error.

Because echo does not return a value, it is legally "empty." You cannot assign "nothing" to a variable. It’s like trying to catch a ball that was never thrown—the code doesn't know what to do with the assignment operator (=), so it breaks.
  */
  $foods = 'bbq'; 
  echo $foods . '<br>';
  
  //
  $name = 'Ali';
  $full = "It's me";
  echo $full . ', ' . $name . '<br>';


  $age1 = 30;
  $age2 = 30.2;

  $religion = true;
  $people = array('apollo', 'brave', 'guard');

  $empty=null;

  var_dump($empty);
  echo '<br>'


  ?>
</body>
</html>