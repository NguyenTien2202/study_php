<?php
session_start();
//load dữ liệu
function load($path)
{
    $data = [];
    if (file_exists($path)) {
        //open file
        $f = fopen($path, 'r');
        while (!feof($f)) {
            $s = trim(fgets($f));
            $infor = explode('|', $s);
            if (count($infor) == 8) {
                $usn = trim($infor[1]);
                $data[$usn] = [
                    'avt' => trim($infor[0]),
                    'username' => $usn,
                    'password' => trim($infor[2]),
                    'name' => trim($infor[3]),
                    'gender' => trim($infor[4]),
                    'phone' => trim($infor[5]),
                    'mail' => trim($infor[6]),
                    'status' => trim($infor[7])
                ];
            }
        }
    }
    fclose($f);
    return $data;
}
//kiem tra cookie
if (isset($_COOKIE['tiencute']) && $_COOKIE['tiencute']) {
    $_SESSION['login_status'] = true;
    $_SESSION['login_name'] = $_COOKIE['name'];
    $_SESSION['login_avt'] = $_COOKIE['avt'];
    $_SESSION['login_us'] = $_COOKIE['us'];
}
//kiem tra dang nhap
if (isset($_SESSION['login_status']) && $_SESSION['login_status']) {
    header('location: index.php');
    exit;
}
if (isset($_POST['tdn'], $_POST['mk'])) {
    $list = load('data/users');
    // if ($_POST['tdn'] == 'admin' && $_POST['mk'] == '123456') {
    if (isset($list[$_POST['tdn']]) && $list[$_POST['tdn']]['password'] == $_POST['mk']) {
        //kiem tra trang thai
        if($list[$_POST['tdn']]['status']==1)
        {
        $_SESSION['login_status'] = true;
        $_SESSION['login_name'] = $list[$_POST['tdn']]['name'];
        $_SESSION['login_avt'] = $list[$_POST['tdn']]['avt'];
        $_SESSION['login_us'] = $_POST['tdn'];
        //luu cookie
        if (isset($_POST['nho']) && $_POST['nho'] == 1) {
            $time = time() + 86400;
            setcookie('tiencute', true, $time,'/');
            setcookie('name', $_SESSION['login_name'], $time,'/');
            setcookie('avt', $_SESSION['login_avt'], $time,'/');
            setcookie('us', $_SESSION['login_us'], $time,'/');
        }
        header('location: index.php');
        exit;
        }else{
            $thongbao = '<div class="alert alert-warning alert-danger fade show" role="alert">
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <strong>Tài khoản đang bị khóa, vui lòng liên hệ ban quản trị để mở khóa</strong> 
        </div>
        
        <script>
          $(".alert").alert();
        </script>';
        }
    } else {
        $thongbao = '<div class="alert alert-warning alert-danger fade show" role="alert">
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <strong>Thông tin đăng nhập không hợp lệ</strong> 
        </div>
        
        <script>
          $(".alert").alert();
        </script>';
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <title>Đăng nhập hệ thống</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>

<body class="container">
    <?= $thongbao ?? '' ?>
    <form method="post">
        <div class="form-group">
            <label for="">Tên đăng nhập</label>
            <input type="text" name="tdn" id="" class="form-control" placeholder="" aria-describedby="helpId">
        </div>
        <div class="form-group">
            <label for="">Mật khẩu</label>
            <input type="password" name="mk" id="" class="form-control" placeholder="" aria-describedby="helpId">
        </div>
        <div class="form-check">
            <label class="form-check-label">
                <input type="checkbox" class="form-check-input" name="nho" id="" value="1">
                Lưu đăng nhập
            </label>
        </div>
        <div class="form-group text-right">
            <input type="submit" id="" class="btn btn-success" value="Đăng nhập" aria-describedby="helpId">
        </div>
    </form>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

</html>