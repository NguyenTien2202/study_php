<?php
//ham upload
function myupload($file, $folder, &$imgmsg, $types = ['.jpg', '.png', '.gif', '.jpeg', '.ico', '.svg'], $maxsize = 2, $name = 'file')
{
    // Kiểm tra tính hợp lệ của file upload lên server
    if (isset($file['error'], $file['tmp_name']) && $file['error'] == 0 && $file['tmp_name']) {
        // Kiểm tra kích thước
        $bsize = $maxsize * 1024 * 1024;
        if ($file['size'] > 0 && $file['size'] <= $bsize) {
            // Lấy đuôi file
            $ext = strtolower(substr($file['name'], strrpos($file['name'], '.')));
            if (in_array($ext, $types)) {
                // Tạo tên file mới
                $fullpath = $folder . '/' . $name . time() . $ext;
                if (move_uploaded_file($file['tmp_name'], $fullpath)) {
                    return $fullpath;
                } else {
                    $imgmsg = 'Hình ảnh lỗi: Upload thất bại.';
                    return false;
                }
            } else {
                $imgmsg = 'Hình ảnh lỗi: File không đúng định dạng.';
                return false;
            }
        } else {
            $imgmsg = 'Hình ảnh lỗi: File vượt quá dung lượng cho phép.';
            return false;
        }
    } else {
        $imgmsg = 'Hình ảnh lỗi: File không hợp lệ.';
        return false;
    }
}
function xemmang($a)
{
    echo '<pre', print_r($a), '</pre>';
    exit;
}
function chuyentrang($url)
{
    header('location: ' . $url);
    exit;
}
function is_login()
{
   return isset($_SESSION['login_status']) && $_SESSION['login_status'];
}
function msg($content, $type = 'danger') {
    echo '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <strong>Cập nhật thành công. ' . $content . '</strong>
          </div>
          <script>
            $(".alert").alert();
          </script>';
}