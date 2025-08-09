<!doctype html>
<html lang="en">
  <head>
    <title>Module 1 - ss2</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="owl/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="owl/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v23.0"></script>
    <!-- layout -->
      <div class="container">
        <!-- header -->
        <div class="row">
            <div class="col-2">
                <img src= "images/logo1.png" class="img-fluid" alt="logo">
            </div>
            <div class="col-10">
                <img src= "images/banner.jpg" class="img-fluid" alt="banner">
            </div>
        </div>
        <!-- menu -->
        <div class="row">
            <div class="col-12">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <a class="navbar-brand" href="#">Navbar</a>
                    <button class="navbar-toggler d-lg-none" type="button" data-toggle="collapse" data-target="#collapsibleNavId" aria-controls="collapsibleNavId"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
                            <li class="nav-item active">
                                <a class="nav-link" href="trangchu.php">Trang chủ <span class="sr-only">(current)</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Giới thiệu</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="dropdownId" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Sản phẩm</a>
                                <div class="dropdown-menu" aria-labelledby="dropdownId">
                                    <a class="dropdown-item" href="sanpham.php">Sản phẩm 1</a>
                                    <a class="dropdown-item" href="#">Sản phẩm 2</a>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Tin tức</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="lienhe.php"><i class="fa-solid fa-phone"></i> Liên hệ</a>
                            </li>
                        </ul>
                        <form class="form-inline my-2 my-lg-0">
                            <input class="form-control mr-sm-2" type="text" placeholder="Search">
                            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
                        </form>
                    </div>
                </nav>
            </div>
        </div>
        <!-- main -->
        <div class="row ">
            <!-- content -->
            <div class="col-12 ">
                <!-- infor -->
                <div class="row">
                    <div class="col-sm-4">
                        Địa chỉ
                    </div>
                    <div class="col-sm-4">
                        SĐT
                    </div>
                    <div class="col-sm-4">
                        Email
                    </div>
                </div>

                <h3  class="mt-4 mb-4 text-center">Form liên hệ</h3>
                <!-- form lien he -->
                <form  class="mb-4">
                    <div class="form-group">
                        <label for="">Email</label>
                        <input type="email" name="" id="" class="form-control" placeholder="" aria-describedby="helpId">
                    </div>
                    <div class="form-group">
                        <label for="">Tiêu đề</label>
                        <input type="text" name="" id="" class="form-control" placeholder="" aria-describedby="helpId">
                    </div>
                    <div class="form-group">
                        <label for="">Họ tên</label>
                        <input type="text" name="" id="" class="form-control" placeholder="" aria-describedby="helpId">
                    </div>
                    <div class="form-group">
                      <label for="">Loại</label>
                      <select class="form-control" name="" id="">
                        <option>Kỹ thuật</option>
                        <option>Mua Hàng</option>
                        <option>Chính sách</option>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="">Nội dung</label>
                      <textarea class="form-control" name="" id="" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                      <label for="">Hình ảnh (nếu có)</label>
                      <input type="file" class="form-control-file" name="" id="" placeholder="" aria-describedby="fileHelpId">
                      <small id="fileHelpId" class="form-text text-muted">Chỉ cho phép png, jpg, pdf</small>
                    </div>
                    <div class="form-check">
                      <label class="form-check-label ">
                        <input type="checkbox" class="form-check-input" name="" id="" value="checkedValue" checked>
                        Gửi bản sao về email của tôi
                      </label>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn btn-primary">Gửi thông tin</button>
                    </div>
                </form>

                <!-- gg map -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3917.256783134511!2d106.82500947480742!3d10.943965389215172!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3174dd71ecbc65f9%3A0xbbd7ed36e609ed43!2zVHJ1bmcgVMOibSBU4bqtcCBMdXnhu4duIDE6MSBDw7luZyBIdeG6pW4gTHV54buHbiBWacOqbiAtIERORiBQcml2YXRlIFRyYWluaW5n!5e0!3m2!1sen!2s!4v1754379589805!5m2!1sen!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
        <!-- footer -->
        <div class="row mt-5">
                    <div class="col-6">
                        box 1
                    </div>
                    <div class="col-6">
                        <h4>Kết nối với chúng tôi</h4>
                        <div class="text-center">
                            <a target="_new" href="http://facebook.com"><i class="fa-brands fa-facebook"></i></a>
                            <a target="_new"href="http://google.com"><i class="fa-brands fa-google"></i></a>
                            <a target="_new"href="http://youtube.com"><i class="fa-brands fa-youtube"></i></a>
                        </div>
                    </div>
        </div>
      </div>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script src="owl/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function(){
        $(".owl-carousel").owlCarousel({
            items: 4,
            margin: 15,
            loop: true
        });
        });
    </script>
</body>
</html>