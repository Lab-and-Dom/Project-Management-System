<!-- TO OPEN PHP CHANGE PORT IN THE URL TO 8000 LIKE http://localhost:8000/php-practice.php (to find easier: how to open php, why can i see php, php no loading) -->
<!-- TO USE PHP VARIABLES WITH STRINGS, USE "" NOT '', IT MATTERS -->

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <!-- practice forms below
    <form action="php-practice.php" method="post">  POST is more safe than GET
      <label>username:</label>
      <input type="text" name='username'><br>
      <label>password:</label>
      <input type="password" name="password"><br>
      <input type="submit" value="Log in"><br>
    </form>

    <form action="php-practice.php" method="post">
      <label>quantity:</label> <br>
      <input type="text" name="quantity">
      <input type="submit" value="total">
    </form>

    <form action="php-practice.php" method="post">
      <label>x:</label> <br>
      <input type="text" name="x">
      <label>y:</label> <br>
      <input type="text" name="y">
      <label>z:</label> <br>
      <input type="text" name="z">
      <input type="submit" value="total">
    </form>


  <form action="php-practice.php" method="post">
    <label>radius:</label>
    <input type="text" name="radius">
    <input type="submit" value="calculate">
  </form>

  <br>
-->

  <!-- <form action="php-practice.php" method="post">
    <input type="submit" name="stop" value="stop" >
  </form> -->

  <!-- 
  <form action="php-practice.php" method="post">
    <label>Enter a country</label>
    <input type="text" name="country">
    <input type="submit">
  </form> -->
</body>

</html>

<?php
// $capitals = array("USA" => "WASHINGTON", "JAPAN" => "KYOTO", "SOUTH KOREA" => "SEOUL", "INDIA" => "NEW DELHI");
// $capital = $capitals[$_POST["country"]];
// echo $capital;

// $capitals["CHINA"] = "BEIJING";
// $keys = array_keys($capitals);
// $values = array_values($capitals);
// $capitals = array_flip($capitals);
// $capitals = array_reverse($capitals);

// echo count($capitals);

// foreach ($capitals as $key => $value) {
//   echo "{$key} = {$value} <br>";
// }

// foreach ($keys as $key) {
//   echo "{$key} <br>";
// }

// foreach ($values as $value) {
//   echo "{$value} <br>";
// }

// foreach ($capitals as $key => $value) {
//   echo "{$key} = {$value} <br>";
// }
?>

<?php

// $nums = array(1, 2, 3, 4, 5);
// array_push($nums, 6, 7, 8);
// array_pop($nums); // remove last digit
// array_shift($nums); // remove first digit
// array_reverse($nums);
// echo count($nums);

// foreach ($nums as $num) {
//   echo $num . "<br>";
// }
?>

<?php
// $seconds = 0;
// $running = true;
// echo $running;

// while ($running) {

//   if (isset($_POST['stop'])) { //checks if something is set, like onclick and if at the same time kind of
//     $running = false;
//     echo $seconds;
//   } else {
//     $seconds++;
//     echo $seconds;

//     if ($seconds == 2000) { //breaks without this
//       $running = false;
//     }
//   }
// }
?>

<?php
// $grade = 'pizza';

// switch ($grade) {
//   case 'A':
//     echo 'You did great';
//     break;
//   case 'B':
//     echo 'You did good';
//     break;
//   case 'C':
//     echo 'So on so on';
//     break;
//   default:
//     echo "{$grade} is not a valid grade";
//     break;
// }
?>

<?php //PHP FUNCTIONS (CTRL + F to find later)
//echo $_POST['username'] . '<br>';
// or
//echo "{$_POST['password']} <br>";

// $item = "pizza";
// $price = 5.99;
// $quantity = $_POST['quantity'] ?? ''; // do the ?? '' to set default value and not slow down work flow
// echo $quantity;

//$x = $_POST['x'] ?? '';
//$y = $_POST['y'] ?? '';
//$z = $_POST['z'] ?? '';
//$total = null;

//$total = abs($x); // return number without sign
//$total = round($x); // round to closest full number
//$total = ceil($x); // round up to closest full num
//$total = floor($x); // round down to closes full num
//$total = sqrt($x); // square root
//$total = pow($x, $y); // x to the power of y
//$total = max($x, $y, $z); // max num between all nums
//$total = min($x, $y, $z); // mix num between all nums
//$total = pi();
//$total = rand(1, 6); // rand num between params
//echo $total;


// PHP radius calculator incase needed (CTRL + F)
// $radius = $_POST['radius'] ?? 0;
// $circumference = null;
// $area = null;
// $volume = null;

// $circumference = 2 * pi() * $radius;
// $circumference = round($circumference, 2);

// $area = pi() * pow($radius, 2);
// $area = round($area, 2);

// $volume = 4 / 3 * pi() * pow($radius, 3);
// $volume = round($volume, 2);

// echo "Circumference = {$circumference}cm <br>";
// echo "Area = {$area}cm^2 <br>";
// echo "Volume = {$volume}cm^3 <br>";

?>

<?php // PHP/HTML/HELP/ASSIST/VARIABLES (CTRL + F later to find again)
// ----------------------------

// Arithmetic Operators
// ----------------------------

// ()        Parentheses - executed first
// **        Exponent - raises a number to a power
// *         Multiplication
// /         Division
// %         Modulus - returns the remainder after division
// +         Addition
// -         Subtraction

// ----------------------------
// Assignment Operators
// ----------------------------

// =         Assign a value
// +=        Add and assign
// -=        Subtract and assign
// *=        Multiply and assign
// /=        Divide and assign
// %=        Modulus and assign
// **=       Exponent and assign

// ----------------------------
// Increment / Decrement
// ----------------------------

// ++        Increase by 1
// --        Decrease by 1

// ----------------------------
// Comparison Operators
// ----------------------------

// ==        Equal value
// ===       Equal value AND equal type
// !=        Not equal value
// <>        Not equal value (alternative to !=)
// !==       Not equal value OR different type
// >         Greater than
// <         Less than
// >=        Greater than or equal to
// <=        Less than or equal to

// ----------------------------
// Logical Operators
// ----------------------------

// &&        AND - both conditions must be true
// ||        OR - at least one condition must be true
// !         NOT - reverses true/false
// xor       Exclusive OR - only one condition can be true

// ----------------------------
// String Operators
// ----------------------------

// .         Concatenate (join strings)
// .=        Concatenate and assign

// ----------------------------
// Ternary Operator
// ----------------------------

// ? :       Short if...else expression

// ----------------------------
// Null Coalescing Operator
// ----------------------------

// ??        Use the right value if the left value is null

// ----------------------------
// HTML Forms (Quick Notes)
// ----------------------------

// type        Fixed HTML input type
//             text, password, email, number, date,
//             checkbox, radio, submit, file, hidden...

// name        Custom name sent to PHP
//             $_POST['username']

// value       Default input value or button text

// id          Custom identifier (used for CSS, JS, labels)

// for         Connects a <label> to an input's id

// placeholder Hint text shown inside an input

// action      PHP file / URL the form submits to

// method      GET (visible URL) or POST (more secure)

// required    Prevents submitting an empty field

// disabled    Input cannot be edited or submitted

// readonly    Input cannot be edited, but is submitted

// autocomplete on / off
?>