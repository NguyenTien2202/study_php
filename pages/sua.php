  <?php
//kiem tra dang nhap
if (!is_login()) {
  chuyentrang('login.php');
}
//kiem tra du lieu dau vao
if (!isset($_GET['id']) || !$_GET['id']) {
  chuyentrang('danhsach.php');
}
include 'core/user.php';
$list = load('data/users');
$user = $list[$_GET['id']] ?? null;
if (!$user) {
  chuyentrang('danhsach.php');
}
if (isset($_POST['username'])) {
  $msg = '';
  //kiem tra ton tai user và du lieu hop le
  $flag = true;
  if (!$_POST['username']) {
    $flag = false;
    $msg = 'Tên đăng nhập không được trống<br>';
  }
  if (!$_POST['name']) {
    $flag = false;
    $msg .= 'Tên không được trống<br>';
  }
  if (!in_array($_POST['status'], [0, 1])) {
    $flag = false;
    $msg .= 'Trạng thái không được trống<br>';
  }
  //lam duoc chua
  if ($flag) {
    $avt = $user['avt'];
    $pass = $user['password'];
    $imgmsg = '';
    if (isset($_FILES['avt']['error']) && $_FILES['avt']['error'] == 0) {
      $avt = myupload($_FILES['avt'], 'uploads', $imgmsg);
    } else {
      if (!$_POST['avt_2']) {
        //xoa tap tin
        unlink($avt);
        $avt = '';
      }
    }
    if (isset($_POST['password']) && $_POST['password']) {
      $pass = $_POST['password'];
    }
    //xoa tap tin
    //unlink($fullpath);
    $list[$user['username']]['avt'] = $avt;
    $list[$user['username']]['password'] = $pass;
    $list[$user['username']]['name'] = trim($_POST['name']);
    $list[$user['username']]['gender'] = trim($_POST['gender']);
    $list[$user['username']]['phone'] = trim($_POST['phone']);
    $list[$user['username']]['email'] = trim($_POST['email']);
    $list[$user['username']]['status'] = trim($_POST['status']);
    //luu vao file
    save('data/users', $list);
    $alert = msg($imgmsg,'success');
    $user = $list[$user['username']];
  } else {
    $alert = msg($msg . $imgmsg);
  }
}
?>
  <!-- content -->
  <div class="row">
    <div class="col">
      <h3>Cập nhật người dùng - <?= $user['username'] ?></h3>
      <?= $alert ?? '' ?>
      <form method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="">Tên đăng nhập</label>
          <input required type="text" readonly name="username" id="" class="form-control" placeholder="" aria-describedby="helpId" value="<?= $user['username'] ?>">
        </div>
        <div class="form-group">
          <label for="">Mật khẩu</label>
          <input type="password" name="password" id="" class="form-control" placeholder="" aria-describedby="helpId">
        </div>
        <div class="form-group">
          <label for="">Hình ảnh</label>
          <img width="50" id="h_avt" src="<?= $user['avt'] ? $user['avt'] : 'images/noimages.png' ?>" />
          <input type="hidden" name="avt_2" value="<?= $user['avt'] ?>" id="avt_2">
          <span onclick="document.getElementById('avt_2').value='';document.getElementById('h_avt').src='images/noimages.png'">Xóa</span>
          <input type="file" name="avt" id="" class="form-control" placeholder="" aria-describedby="helpId">
        </div>
        <div class="form-group">
          <label for="">Họ và tên</label>
          <input required type="text" name="name" id="" class="form-control" placeholder="" aria-describedby="helpId" value="<?= $user['name'] ?>">
        </div>
        <div class="form-group">
          <label for="">Giới tính </label>
          <div class="form-check form-check-inline">
            <label class="form-check-label">
              <input class="form-check-input" <?= $user['gender'] == 1 ? 'checked' : ''  ?> type="radio" name="gender" id="" value="1"> Nam
            </label>
          </div>
          <div class="form-check form-check-inline">
            <label class="form-check-label">
              <input class="form-check-input" <?= $user['gender'] == 0 ? 'checked' : ''  ?> type="radio" name="gender" id="" value="0"> Nữ
            </label>
          </div>
        </div>
        <div class="form-group">
          <label for="">Số điện thoại</label>
          <input type="text" name="phone" id="" class="form-control" placeholder="" aria-describedby="helpId" value="<?= $user['phone'] ?>">
        </div>
        <div class="form-group">
          <label for="">Email</label>
          <input type="email" name="email" id="" class="form-control" placeholder="" aria-describedby="helpId" value="<?= $user['email'] ?>">
        </div>
        <div class="form-group">
          <label for="">Trạng thái</label>
          <select required class="form-control" name="status" id="">
            <option selected value="">---Chọn trạng thái---</option>
            <option <?= $user['status'] == 1 ? 'selected' : ''  ?> value="1">Kích hoạt</option>
            <option <?= $user['status'] == 0 ? 'selected' : ''  ?> value="0">Khóa</option>
          </select>
        </div>
        <div class="form-group text-right">
          <a name="" id="" class="btn btn-primary" href="index.php?view=danhsach" role="button">Quay về</a>
          <input type="submit" class="btn btn-success" value="Ghi" aria-describedby="helpId">
        </div>
      </form>
    </div>
  </div>