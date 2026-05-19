<?php

require 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM tb_script_video WHERE id='$id'");

$d = mysqli_fetch_array($data);

$html = '
<h1>Generator Script Video</h1>

<h3>Judul Video</h3>
<p>'.$d['judul_video'].'</p>

<h3>Hook</h3>
<p>'.$d['hook'].'</p>

<h3>Isi Script</h3>
<p>'.$d['isi_script'].'</p>

<h3>Closing</h3>
<p>'.$d['closing_script'].'</p>
';

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

$dompdf->stream("script-video.pdf");

?>