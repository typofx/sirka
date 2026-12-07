<?
echo '<pre>';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://raw.githubusercontent.com/typofx/eleicao2026/master/BR/AC/Acrel%C3%A2ndia/0008/0008.dat');
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$data = curl_exec($ch);
curl_close($ch);

echo $data;
echo '</pre>';
?>
