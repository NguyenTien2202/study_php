  <nav class="navbar navbar-expand-sm navbar-light bg-light">
      <a class="navbar-brand" href="#">Quản lý</a>
      <button class="navbar-toggler d-lg-none" type="button" data-toggle="collapse" data-target="#collapsibleNavId" aria-controls="collapsibleNavId"
          aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="collapsibleNavId">
          <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
              <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="dropdownId" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Người dùng</a>
                  <div class="dropdown-menu" aria-labelledby="dropdownId">
                      <a class="dropdown-item" href="index.php?view=danhsach">Danh sách</a>
                      <a class="dropdown-item" href="index.php?view=them">Thêm mới</a>
                  </div>
              </li>
          </ul>
          <nav class="navbar navbar-expand navbar-light bg-light">
              <ul class="nav navbar-nav">
                  <li class="nav-item dropdown">
                      <a class="nav-link dropdown-toggle" href="#" id="dropdownId" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?= $_SESSION['login_avt'] ?>" class="img-fluid rounded-circle" alt="" width="100px"> <?= $_SESSION['login_name'] ?></a>
                      <div class="dropdown-menu" aria-labelledby="dropdownId">
                          <a class="dropdown-item" href="index.php?view=profile">Thông tin cá nhân</a>
                          <a class="dropdown-item" href="index.php?view=doipass">Đổi mật khẩu</a>
                          <a class="dropdown-item" href="index.php?view=logout">Đăng xuất</a>
                      </div>
                  </li>
              </ul>
          </nav>
      </div>
  </nav>