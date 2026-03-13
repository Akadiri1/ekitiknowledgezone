<?php

// session_start();
// session_destroy();
unset($_SESSION['color']);
unset($_SESSION['image_select']);

if (isset($_SERVER['HTTP_REFERAL'])) {
  header("Location:".$_SERVER['HTTP_REFERAL']);
}else{
  header("Location:/");
}
exit();
 ?>
