<?php 
//kiem tra dang nhap
if(!is_login()){
    chuyentrang('login.php');
}
include 'core/user.php';
$list = load('data/users');
?>
<!-- content -->
       <div class="row">
        <div class="col">
          <h3>Danh sách người dùng (50 dòng)</h3>
          <a href="index.php?view=them" class="btn btn-primary float-right" role="button">Thêm mới</a>
          <table class="table table-striped table-inverse">
            <thead class="thead-inverse">
              <tr>
                <th>Hình</th>
                <th>Tên</th>
                <th>Giới tính</th>
                <th>Tên đăng nhập</th>
                <th>SĐT</th>
                <th>Email</th>  
                <th>Trạng thái</th>
                <th>Tác vụ</th>
              </tr>
              </thead>
              <tbody>
                <?php
                foreach ($list as $item)
                {
                ?>
                <tr>
                  <td scope="row"><img src="<?=$item['avt'] ? $item['avt'] : 'images/noimages.png'?>" class="img-fluid rounded-circle" alt="<?=$item['avt']?>" width="50px"></td>
                  <td><?=$item['name']?></td>
                  <td><img src="images/<?=$item['gender']?>.png" class="img-fluid rounded-circle" alt="<?=$item['avt']?>" width="50px"></td>
                  <td><?=$item['username']?></td>
                  <td><?=$item['phone']?></td>
                  <td><?=$item['email']?></td>
                  <td><?=$item['status'] ? '<span class="badge badge-success">Kích hoạt</span>':'<span class="badge badge-secondary">Khóa</span>' ?></td>
                  <td><a href="index.php?view=sua&id=<?=$item['username']?>" class="btn btn-primary" role="button" >Sửa</a> <a onclick="return confirm('Bạn có muốn xóa người dùng này không?')" href="index.php?view=xoa&id=<?=$item['username']?>" class="btn btn-danger" role="button" >Xóa</a></td>
                </tr>
                <?php } ?>
              </tbody>
          </table>
        </div>
       </div>
