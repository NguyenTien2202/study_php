<?php
//kiem tra dang nhap
if (!is_login()) {
    chuyentrang('login.php');
}
include 'core/user.php';
if (isset($_POST['username'])) {
    $list = load('data/users');
    $msg = '';
    //kiem tra ton tai user và du lieu hop le
    $flag = true;
    if (!$_POST['username']) {
        $flag = false;
        $msg = 'Tên đăng nhập không được trống<br>';
    }
    if (!$_POST['password']) {
        $flag = false;
        $msg .= 'Password không được trống<br>';
    }
    if (!$_POST['name']) {
        $flag = false;
        $msg .= 'Tên không được trống<br>';
    }
    if (!in_array($_POST['status'], [0, 1])) {
        $flag = false;
        $msg .= 'Trạng thái không được trống<br>';
    }
    if (isset($list['username'])) {
        $flag = false;
        $msg .= 'Tên đăng nhập đã được dùng<br>';
    }
    //lam duoc chua
    if ($flag) {
        $avt = myupload($_FILES['avt'] ?? null, 'uploads', $imgmsg);
        $list[$_POST['username']] =  [
            'avt' => $avt,
            'username' => trim($_POST['username']),
            'password' => trim($_POST['password']),
            'name' => trim($_POST['name']),
            'gender' => trim($_POST['gender']),
            'phone' => trim($_POST['phone']),
            'email' => trim($_POST['email']),
            'status' => trim($_POST['status'])
        ];
        //luu vao file
        save('data/users', $list);
        $alert = msg('Thêm thành công' . $imgmsg, 'success');
    } else {
        $alert = msg($msg . $imgmsg);
    }
}
?>
<!-- content -->
<div class="row">
    <div class="col">
        <h3>Thêm mới người dùng</h3>
        <?= $alert ?? '' ?>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="">Tên đăng nhập</label>
                <input required type="text" name="username" id="" class="form-control" placeholder="" aria-describedby="helpId">
            </div>
            <div class="form-group">
                <label for="">Mật khẩu</label>
                <input required type="password" name="password" id="" class="form-control" placeholder="" aria-describedby="helpId">
            </div>
            <div class="form-group">
                <label for="">Hình ảnh</label>
                <input type="file" name="avt" id="" class="form-control" placeholder="" aria-describedby="helpId">
            </div>
            <div class="form-group">
                <label for="">Họ và tên</label>
                <input required type="text" name="name" id="" class="form-control" placeholder="" aria-describedby="helpId">
            </div>
            <div class="form-group">
                <label for="">Giới tính </label>
                <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" checked type="radio" name="gender" id="" value="1"> Nam
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="gender" id="" value="0"> Nữ
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label for="">Số điện thoại</label>
                <input type="text" name="phone" id="" class="form-control" placeholder="" aria-describedby="helpId">
            </div>
            <div class="form-group">
                <label for="">Email</label>
                <input type="email" name="email" id="" class="form-control" placeholder="" aria-describedby="helpId">
            </div>
            <div class="form-group">
                <label for="">Trạng thái</label>
                <select required class="form-control" name="status" id="">
                    <option value="">---Chọn trạng thái---</option>
                    <option value="1">Kích hoạt</option>
                    <option value="0">Khóa</option>
                </select>
            </div>
            <div class="form-group text-right">
                <a name="" id="" class="btn btn-primary" href="index.php?view=danhsach" role="button">Quay về</a>
                <input type="submit" class="btn btn-success" value="Ghi" aria-describedby="helpId">
            </div>
        </form>
    </div>
</div>