<?php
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
          'email' => trim($infor[6]),
          'status' => trim($infor[7])
        ];
      }
    }
  }
  fclose($f);
  return $data;
}
function save($path, $data)
{
  $content = '';
  foreach ($data as $item) {
    $content .= implode('|', $item) . "\n";
  }
  $content = rtrim($content, "\n");
  $f = fopen($path, 'w');
  fwrite($f, $content);
  fclose($f);
  return true;
}