<?php
//kiem tra dang nhap
if (!is_login()) {
    chuyentrang('login.php');
}
//kiem tra du lieu dau vao
if (!isset($_GET['id']) || !$_GET['id']) {
  chuyentrang('index.php?view=danhsach');
}
include 'core/user.php';
$list = load('data/users');
if (isset($list[$_GET['id']]) && $_GET['id'] !=$_SESSION['login_us']) {
  unset($list[$_GET['id']]);
  save('data/users', $list);
}
chuyentrang('index.php?view=danhsach');