<?php
// semua angka diambil dari database
$totalkamar=count($db->show("kamar"));
$terisi=$db->countWhere("kamar",['status'=>'Terisi']);
$kosong=$db->countWhere("kamar",['status'=>'Kosong']);
$aktif=$db->countWhere("penghuni",['status'=>'Aktif']);

$d=$db->sql("select sum(jumlah) as total from pembayaran where status='Lunas'");
$lunas=$d[0]['total'];
$d=$db->sql("select sum(jumlah) as total from pembayaran where status<>'Lunas'");
$belum=$d[0]['total'];
$menunggu=$db->countWhere("pembayaran",['status'=>'Menunggu Verifikasi']);
$d=$db->sql("select count(*) as jml from aduan where status='Diajukan' or status='Diproses'");
$aduanbaru=$d[0]['jml'];

$bayar=$db->sql("select p.*, h.nama, k.nomor from pembayaran p join penghuni h on h.id=p.penghuni_id join kamar k on k.id=p.kamar_id order by p.id desc limit 5");
$aduan=$db->sql("select a.*, h.nama, k.nomor from aduan a join penghuni h on h.id=a.penghuni_id join kamar k on k.id=a.kamar_id order by a.id desc limit 5");
$semua=count($db->show("pembayaran"));
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Dashboard</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
<div class="row">
  <div class="col-6 col-lg-3"><div class="small-box text-bg-primary"><div class="inner"><h3><?=$totalkamar?></h3><p>Total Kamar</p></div></div></div>
  <div class="col-6 col-lg-3"><div class="small-box text-bg-info"><div class="inner"><h3><?=$terisi?></h3><p>Kamar Terisi</p></div></div></div>
  <div class="col-6 col-lg-3"><div class="small-box text-bg-success"><div class="inner"><h3><?=$kosong?></h3><p>Kamar Kosong</p></div></div></div>
  <div class="col-6 col-lg-3"><div class="small-box text-bg-primary"><div class="inner"><h3><?=$aktif?></h3><p>Penghuni Aktif</p></div></div></div>
  <div class="col-6 col-lg-3"><div class="small-box text-bg-success"><div class="inner"><h3><?=rupiah($lunas)?></h3><p>Pembayaran Lunas</p></div></div></div>
  <div class="col-6 col-lg-3"><div class="small-box text-bg-danger"><div class="inner"><h3><?=rupiah($belum)?></h3><p>Belum Lunas</p></div></div></div>
  <div class="col-6 col-lg-3"><div class="small-box text-bg-warning"><div class="inner"><h3><?=$menunggu?></h3><p>Menunggu Verifikasi</p></div></div></div>
  <div class="col-6 col-lg-3"><div class="small-box text-bg-secondary"><div class="inner"><h3><?=$aduanbaru?></h3><p>Aduan Belum Selesai</p></div></div></div>
</div>

<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Pembayaran Terbaru</h3></div>
      <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
          <tr><th>Penghuni</th><th>Kamar</th><th>Periode</th><th>Jumlah</th><th>Status</th></tr>
          <?php
          foreach ($bayar as $b) {
            echo "<tr><td><a href='./?page=detail-pembayaran&id=$b[id]'>$b[nama]</a></td><td>$b[nomor]</td><td>".bulan($b['periode'])."</td><td>".rupiah($b['jumlah'])."</td><td>".badge($b['status'])."</td></tr>";
          }
          if(count($bayar)==0){ echo "<tr><td colspan='5' align='center'>Belum ada tagihan.</td></tr>"; }
          ?>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Ringkasan Pembayaran</h3></div>
      <div class="card-body">
        <?php
        foreach (['Belum Bayar','Menunggu Verifikasi','Lunas','Ditolak'] as $s) {
          $n=$db->countWhere("pembayaran",['status'=>$s]);
          if($semua>0){ $persen=round($n/$semua*100); }else{ $persen=0; }
          echo "<div class='mb-3'>$s ($n)<div class='progress'><div class='progress-bar bg-success' style='width:$persen%'></div></div></div>";
        }
        ?>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 class="card-title">Aduan Terbaru</h3></div>
  <div class="card-body p-0">
    <table class="table table-striped table-hover mb-0">
      <tr><th>Tanggal</th><th>Penghuni</th><th>Kamar</th><th>Judul</th><th>Status</th></tr>
      <?php
      foreach ($aduan as $a) {
        echo "<tr><td>".tgl($a['tgl_aduan'])."</td><td>$a[nama]</td><td>$a[nomor]</td><td><a href='./?page=detail-aduan&id=$a[id]'>$a[judul]</a></td><td>".badge($a['status'])."</td></tr>";
      }
      if(count($aduan)==0){ echo "<tr><td colspan='5' align='center'>Belum ada aduan.</td></tr>"; }
      ?>
    </table>
  </div>
</div>
        </div>
      </div>
    </div>
  </div>
</main>
