<?php
session_start();
include 'libs/funcs.php';
?>
<!doctype html>
<html lang="en">

<head>
  <?php include 'widgets/head.php'; ?>
</head>

<body class="container">
  <?php
  include 'widgets/nav.php';
  $view = $_GET['view'] ?? 'home';
  $path = 'pages/' . $view . '.php';
  if (file_exists($path))
    include $path;
  else
    chuyentrang('404.php');
  include 'widgets/js.php';
  ?>
</body>

</html>