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
      <div class="container-fluid">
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
        <!-- content -->
        <div class="row">
            <div class="col-9">
                <!-- slide show -->
                <div class="mb-4">
                    <div id="carouselId" class="carousel slide" data-ride="carousel">
                        <ol class="carousel-indicators">
                            <li data-target="#carouselId" data-slide-to="0" class="active"></li>
                            <li data-target="#carouselId" data-slide-to="1"></li>
                        </ol>
                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active">
                                <img class="img-fluid" src="images/sliders/silde1.jpg" alt="First slide">
                            </div>
                            <div class="carousel-item">
                                <img class="img-fluid" src="images/sliders/slide2.jpg" alt="Second slide">
                            </div>
                        </div> 
                        <a class="carousel-control-prev" href="#carouselId" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselId" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </div>
                <!-- san pham moi -->
                <div class="mb-4">
                    <h3>Sản phẩm mới</h3>
                    <div class="card-deck">
                        <div class="card">
                            <img class="card-img-top" src="images/products//sp1.png" alt="Sản phẩm 1">
                            <div class="card-body">
                                <h4 class="card-title">Sản phẩm 1</h4>
                                <p class="card-text text-danger">1.000.000đ</p>
                            </div>
                        </div>
                        <div class="card">
                            <img class="card-img-top" src="images/products//sp2.png" alt="Sản phẩm 2">
                            <div class="card-body">
                                <h4 class="card-title">Sản phẩm 2</h4>
                                <p class="card-text text-danger">2.000.000đ</p>
                            </div>
                        </div>
                        <div class="card">
                            <img class="card-img-top" src="images/products//sp3.png" alt="Sản phẩm 3">
                            <div class="card-body">
                                <h4 class="card-title">Sản phẩm 3</h4>
                                <p class="card-text text-danger">3.000.000đ</p>
                                <div class="text-right">
                                    <a class="btn btn-primary" href="#" role="button">Mua</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- san pham noi bat -->
                <div class="mb-4">
                    <h3>Sản phẩm nổi bật</h3>
                    <div class="card-deck">
                        <div class="card">
                            <img class="card-img-top" src="images/products//sp4.png" alt="Sản phẩm 4">
                            <div class="card-body">
                                <h4 class="card-title">Sản phẩm 4</h4>
                                <p class="card-text text-danger">4.000.000đ</p>
                                <div class="text-right">
                                    <a class="btn btn-primary" href="#" role="button">Mua</a>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <img class="card-img-top" src="images/products//sp5.png" alt="Sản phẩm 5">
                            <div class="card-body">
                                <h4 class="card-title">Sản phẩm 5</h4>
                                <p class="card-text text-danger">5.000.000đ</p>
                                <div class="text-right">
                                    <a class="btn btn-primary" href="#" role="button">Mua</a>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <img class="card-img-top" src="images/products//sp6.png" alt="Sản phẩm 6">
                            <div class="card-body">
                                <h4 class="card-title">Sản phẩm 6</h4>
                                <p class="card-text text-danger">6.000.000đ</p>
                                <div class="text-right">
                                    <a class="btn btn-primary" href="#" role="button">Mua</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- san pham ban chay -->
                 <div class="mb-4">
                    <h3>Sản phẩm bán chạy</h3>
                    <div class="card-deck">
                        <div class="card">
                            <img class="card-img-top" src="images/products//sp4.png" alt="Sản phẩm 4">
                            <div class="card-body">
                                <h4 class="card-title">Sản phẩm 4</h4>
                                <p class="card-text text-danger">4.000.000đ</p>
                                <div class="text-right">
                                    <a class="btn btn-primary" href="#" role="button">Mua</a>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <img class="card-img-top" src="images/products//sp5.png" alt="Sản phẩm 5">
                            <div class="card-body">
                                <h4 class="card-title">Sản phẩm 5</h4>
                                <p class="card-text text-danger">5.000.000đ</p>
                                <div class="text-right">
                                    <a class="btn btn-primary" href="#" role="button">Mua</a>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <img class="card-img-top" src="images/products//sp6.png" alt="Sản phẩm 6">
                            <div class="card-body">
                                <h4 class="card-title">Sản phẩm 6</h4>
                                <p class="card-text text-danger">6.000.000đ</p>
                                <div class="text-right">
                                    <a class="btn btn-primary" href="#" role="button">Mua</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- tin tuc va su kien -->
                 <div class="mb-4">
                    <h3>Tin tức và sự kiện</h3>
                    <div class="owl-carousel">
                            <div class="card">
                                <img class="card-img-top" src="images/products//sp4.png" alt="Sản phẩm 4">
                                <div class="card-body">
                                    <h4 class="card-title">Sản phẩm 4</h4>
                                    <p class="card-text text-danger">4.000.000đ</p>
                                    <div class="text-right">
                                        <a class="btn btn-primary" href="#" role="button">Mua</a>
                                    </div>
                                </div>
                            </div>
                        <div class="card">
                                <img class="card-img-top" src="images/products//sp4.png" alt="Sản phẩm 4">
                                <div class="card-body">
                                    <h4 class="card-title">Sản phẩm 4</h4>
                                    <p class="card-text text-danger">4.000.000đ</p>
                                    <div class="text-right">
                                        <a class="btn btn-primary" href="#" role="button">Mua</a>
                                    </div>
                                </div>
                            </div>
                        <div class="card">
                                <img class="card-img-top" src="images/products//sp4.png" alt="Sản phẩm 4">
                                <div class="card-body">
                                    <h4 class="card-title">Sản phẩm 4</h4>
                                    <p class="card-text text-danger">4.000.000đ</p>
                                    <div class="text-right">
                                        <a class="btn btn-primary" href="#" role="button">Mua</a>
                                    </div>
                                </div>
                            </div>
                        <div class="card">
                                <img class="card-img-top" src="images/products//sp4.png" alt="Sản phẩm 4">
                                <div class="card-body">
                                    <h4 class="card-title">Sản phẩm 4</h4>
                                    <p class="card-text text-danger">4.000.000đ</p>
                                    <div class="text-right">
                                        <a class="btn btn-primary" href="#" role="button">Mua</a>
                                    </div>
                                </div>
                            </div>
                        <div class="card">
                                <img class="card-img-top" src="images/products//sp4.png" alt="Sản phẩm 4">
                                <div class="card-body">
                                    <h4 class="card-title">Sản phẩm 4</h4>
                                    <p class="card-text text-danger">4.000.000đ</p>
                                    <div class="text-right">
                                        <a class="btn btn-primary" href="#" role="button">Mua</a>
                                    </div>
                                </div>
                            </div>
                        <div class="card">
                                <img class="card-img-top" src="images/products//sp4.png" alt="Sản phẩm 4">
                                <div class="card-body">
                                    <h4 class="card-title">Sản phẩm 4</h4>
                                    <p class="card-text text-danger">4.000.000đ</p>
                                    <div class="text-right">
                                        <a class="btn btn-primary" href="#" role="button">Mua</a>
                                    </div>
                                </div>
                            </div>
                        <div class="card">
                                <img class="card-img-top" src="images/products//sp4.png" alt="Sản phẩm 4">
                                <div class="card-body">
                                    <h4 class="card-title">Sản phẩm 4</h4>
                                    <p class="card-text text-danger">4.000.000đ</p>
                                    <div class="text-right">
                                        <a class="btn btn-primary" href="#" role="button">Mua</a>
                                    </div>
                                </div>
                            </div>
                    </div>
                 </div>
            </div>
            <!-- sidebar -->
            <div class="col-3">
                <h4>Danh mục sản phẩm</h4>
                <div id="accordianId" role="tablist" aria-multiselectable="true">
                    <div class="card">
                        <div class="card-header" role="tab" id="section1HeaderId">
                            <h5 class="mb-0">
                                <a data-toggle="collapse" data-parent="#accordianId" href="#section1ContentId" aria-expanded="true" aria-controls="section1ContentId">
                          Section 1
                        </a>
                            </h5>
                        </div>
                        <div id="section1ContentId" class="collapse in" role="tabpanel" aria-labelledby="section1HeaderId">
                            <div class="card-body">
                                Section 1 content
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header" role="tab" id="section2HeaderId">
                            <h5 class="mb-0">
                                <a data-toggle="collapse" data-parent="#accordianId" href="#section2ContentId" aria-expanded="true" aria-controls="section2ContentId">
                          Section 2
                        </a>
                            </h5>
                        </div>
                        <div id="section2ContentId" class="collapse in" role="tabpanel" aria-labelledby="section2HeaderId">
                            <div class="card-body">
                                Section 2 content
                            </div>
                        </div>
                    </div>
                </div>
                <!-- fanpage -->
                <div class="mt-4">
                    <div class="fb-page" data-href="https://www.facebook.com/facebook" data-tabs="" data-width="" data-height="" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="false"><blockquote cite="https://www.facebook.com/facebook" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/facebook">Facebook</a></blockquote></div>
                </div>
            </div>
        </div>
        <!-- footer -->
                <div class="row">
                    <div class="col-6 border">
                        box 1
                    </div>
                    <div class="col-6 border">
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