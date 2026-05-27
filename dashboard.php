<?php


session_start();
if(!$_SESSION['logged_in']){
  header("Location: login.php");
exit();
}
else {



echo "Welcome, " . $_SESSION['username'] . "!";

}
?>