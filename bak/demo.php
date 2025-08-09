<?php
if(isset($_GET['noidung'],$_GET['mauchu'],$_GET['maunen'])== true){
    if(is_numeric($_GET['noidung'])&&is_numeric($_GET['mauchu'])&&is_numeric($_GET['maunen'])==true){
        $noidung = $_GET['noidung'] ?? '';
        $mauchu = $_GET['mauchu'] ?? '';
        $maunen = $_GET['maunen'] ?? '';
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Đổi màu</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>
      <form class="container">
        <div class="form-group">
            <label for="">Nội dung</label>
            <textarea type="text" name="noidung" id="" class="form-control" value="<?php echo $_GET['noidung'] ?? ''?>"></textarea>
        </div>
        <div class="row">
          <div class="form-group col" >
            <label for="">Màu chữ</label>
            <input type="color" name="mauchu" id="" class="form-control" placeholder="" value="<?php echo $_GET['mauchu'] ?? ''?>" aria-describedby="helpId">
          </div>
          <div class="form-group col">
              <label for="">Màu nền</label>
              <input type="color" name="maunen" id="" class="form-control" placeholder="" value="<?php echo $_GET['maunen'] ?? ''?>" aria-describedby="helpId">
          </div>
        </div>
          <div class="form-group">
              <input type="submit"  id="" class="btn btn-success" placeholder="" value="Xuất">
          </div>
        <div class=" border mt-4 text-center" style="color:red">
            <?php echo $_GET['noidung'] ?? 'Chưa có nội dung' ?>
        </div>

      </form>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>