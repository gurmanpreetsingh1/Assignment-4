<?php
$password = $_POST['password'];
if ($password == "Summer2025") {
   header("Location: main-menu.html");
} else {
   header("Location: Screen.php");
}
?>