<?php // has to be HERE AT THE TOP
session_start();

// if (isset($_POST['login'])) {

//   if (!empty($_POST['username'] && $_POST['password'])) {

//     $_SESSION['username'] = $_POST['username'];
//     $_SESSION['password'] = $_POST['password'];

//     header("Location: /php-home-practice.php");
//     exit;
//   } else {
//     echo 'Missing credentials';
//   }
// }
?>

<?php
//has to be HERE AT THE TOP
// setcookie('fav_food', 'pizza', time() + (86400 * 2), '/'); // ACTUAL PHP PARAMS: key, value, expiration time / options, file path, domain, secure, httponly
// setcookie('fav_drink', 'coffee', time() + (86400 * 3), '/'); // time() - 0 to TEST IF IT WORKS
// setcookie('fav_dessert', 'ice cream', time() + (86400 * 4), '/');

// foreach ($_COOKIE as $key => $value) {
//   echo "{$key} = {$value} <br>";
// }

// if (isset($_COOKIE['fav_food'])) {
//   echo "buy some {$_COOKIE['fav_food']} !!!";
// } else {
//   echo 'I dont know your favourite food';
// }
?>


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

  <!-- <form action="php-practice.php" method="post">
    <label>Username:</label>
    <input type="text" name="name">
    <label>Password:</label>
    <input type="password" name="password">
    <input type="submit" name="login" value="log in">
  </form> -->

  <!-- <form action="php-practice.php" method="post"> NAME IN RADIO IS REQUIRED TO BE THE SAME IF YOU WANT TO SELECT ONLY 1 IN THE SAME TOPIC 
    <input type="radio" name="credit_card" value="Visa"> Visa <br>
    <input type="radio" name="credit_card" value="MasterCard"> MasterCard <br>
    <input type="radio" name="credit_card" value="American Express"> American Express <br>
    <input type="submit" name="confirm" value="Confirm">
  </form> -->

  <!-- <form action="php-practice.php" method="post">
    <input type="checkbox" name="foods[]" value="Pizza"> Pizza <br>
    <input type="checkbox" name="foods[]" value="Burger"> Burger <br>
    <input type="checkbox" name="foods[]" value="Hotdog"> Hotdog <br>
    <input type="checkbox" name="foods[]" value="Taco"> Taco <br>
    <input type="submit" name="submit">
  </form> -->

  <!-- <form action="php-practice.php" method="post">
    username: <br>
    <input type="text" name="username"> <br>
    <input type="text" name="age"> <br>
    <input type="text" name="email"> <br>
    <input type="submit" name="login" value="Log in"> <br>
  </form> -->

  <!-- <form action="php-practice.php" method="post">
    username: <br>
    <input type="text" name="username"> <br>
    <input type="password" name="password"> <br>
    <input type="submit" name="login" value="Log in"> <br>
  </form> -->

  <!-- <form action="<?php // htmlspecialchars($_SERVER["PHP_SELF"]) 
                      ?>" method="post">
    username: <br>
    <input type="text" name="username"> <br>
    <input type="submit" name="login" value="Log in"> <br>
  </form> -->

  <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
    username: <br>
    <input type="text" name="username"> <br>
    <input type="submit" name="login" value="Log in"> <br>
  </form>
</body>

</html>

<?php

?>

<?php // hashing
// $password = 'chickenwhatever123';

// $hash = password_hash($password, PASSWORD_DEFAULT);

// if (password_verify('chickenwhatever123', $hash)) { // you do this with actual get or whatever from database and not simple var
//   echo 'You are logged in';
// } else {
//   echo 'wrong password';
// }
?>

<?php //server super global variable
// foreach ($_SERVER as $key => $value) { // Display all server variables to inspect available server information
//   echo "{$key} = {$value} <br>";
// }

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//   echo 'hello';
// }

?>

<?php
// sanitization, protection (CTRL + F)
// if (isset($_POST['login'])) {
//   //$_username = $_POST['username']; // unsafe
//   // $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
//   // $age = filter_input(INPUT_POST, 'age', FILTER_SANITIZE_NUMBER_INT);
//   // $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

//   // echo "Hello {$username} <br>";
//   // echo "You are {$age} <br>";
//   // echo "{$email} <br>";

//   $age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
//   $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

//   if (empty($age)) {
//     echo 'that age isnt valid <br>';
//   } else {
//     echo "{$age} IS valid <br>";
//   }

//   if (empty($email)) {
//     echo 'that email isnt valid <br>';
//   } else {
//     echo "{$email} IS valid <br>";
//   }
// }
?>

<?php
// useful php string methods (CTRL + F )
// $username = 'Dominyk ';
// $username = array('Dominyk', 'The', 'Tester');
// $phone = '123-456-789';

// $username = strtoupper($username);
// $username = strtolower($username);
// $username = trim($username);
// $username = str_pad($username, 20, 0);
// $username = str_replace('-', '', $phone);
// $username = str_shuffle($username);
// $equals = strcmp($username, ' Dominyk ');
// $count = strlen($phone);
// $index = strpos($phone, '-');
// $firstname = substr($username, 0, 3);
// $lastname = substr($username, 4, 7);
// $fullname = explode(" ", $username);
// $username = implode('-', $username);

//echo $username;

// foreach ($fullname as $name) {
//   echo $name . "<br>";
// }
?>

<?php
// function hypotenuse(int $a, float $b)
// {
//   $c = sqrt($a ** 2 + $b ** 2);
//   return $c;
// }

// echo hypotenuse(4, 5);

// function is_even($number)
// {
//   return $number % 2;
// }

// echo is_even(10);

// function happy_birthday($first_name, $age)
// {
//   echo 'Happy birthday to you <br>';
//   echo 'Happy birthday to you <br>';
//   echo 'Happy birthday to you <br>';
//   echo "And a happy new year {$first_name}, you are {$age} <br><br>";

// }

// happy_birthday('Spongebob', 30);
?>

<?php
// if (isset($_POST["submit"])) {

//   $foods = $_POST['foods'];
//   echo $foods[0];

//   foreach ($foods as $food) {
//     echo "{$food} <br>";
//   }
// }

// if (isset($_POST['submit'])) {

//   if (isset($_POST['pizza'])) {
//     echo 'you like Pizza <br>';
//   }

//   if (isset($_POST['burger'])) {
//     echo 'you like burger <br>';
//   }

//   if (isset($_POST['hotdog'])) {
//     echo 'you like hotdog <br>';
//   }

//   if (isset($_POST['taco'])) {
//     echo 'you like taco <br>';
//   }

//   if (empty($_POST['pizza'])) {
//     echo 'you dont like Pizza <br>';
//   }

//   if (empty($_POST['burger'])) {
//     echo 'you dont like burger <br>';
//   }

//   if (empty($_POST['hotdog'])) {
//     echo 'you dont like hotdog <br>';
//   }

//   if (empty($_POST['taco'])) {
//     echo 'you dont like taco <br>';
//   }
// }
?>

<?php
// if (isset($_POST['confirm'])) {

//   $credit_card = null;

//   if (isset($_POST['credit_card'])) {
//     $credit_card = $_POST['credit_card'];
//   }

//   switch ($credit_card) {
//     case 'Visa':
//       echo 'You selected Visa';
//       break;
//     case 'MasterCard':
//       echo 'You selected MasterCard';
//       break;
//     case 'American Express':
//       echo 'You selected American Express';
//       break;
//     default:
//       echo 'Please make a selection';
//       break;
//   }
// }
?>

<?php
// if (isset($_POST["login"])) {
//   $username = $_POST["name"];
//   $password = $_POST["password"];

//   if (empty($username)) {
//     echo 'Username is missing';
//   } else if (empty($password)) {
//     echo "password is missing";
//   } else {
//     echo "Hello {$username}";
//   }
// }

// foreach ($_POST as $key => $value) {
//   echo "{$key} = {$value} <br>";
// }

// $username = null;

// if (empty($username)) {
//   echo 'this variable is empty';
// } else {
//   echo 'this variable is not empty'; // only way to make sure its unset is to make it 'null'
// }
?>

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

// include(); //html insertion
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