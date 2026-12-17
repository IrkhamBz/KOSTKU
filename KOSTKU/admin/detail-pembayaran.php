<?php
$id=$_GET['id'];
$r=$db->sql("select p.*, h.nama, k.nomor from pembayaran p join penghuni h on h.id=p.penghuni_id join kamar k on k.id=p.kamar_id where p.id='$id'");
$b=$r[0];

// tombol aksi admin. Status Lunas hanya bisa diberikan dari sini.
if(isset($_POST['caksi'])){
  $aksi=$_POST['caksi'];

  if($aksi=="setuju" && $b['status']=="Menunggu Verifikasi"){
    $db->save("pembayaran",['status'=>'Lunas','catatan_admin'=>''],['id'=>$id]);
    echo "<script>alert('Pembayaran disetujui, status Lunas.');window.location.assign('./?page=detail-pembayaran&id=$id');</script>";
  }elseif($aksi=="tolak" && $b['status']=="Menunggu Verifikasi"){
    $catatan=$_POST['tcatatan'];
    $db->save("pembayaran",['status'=>'Ditolak','catatan_admin'=>$catatan],['id'=>$id]);
    echo "<script>alert('Pembayaran ditolak.');window.location.assign('./?page=detail-pembayaran&id=$id');</script>";
  }elseif($aksi=="tunai" && $b['status']!="Lunas"){
    $db->save("pembayaran",['metode'=>'Tunai','detail_metode'=>'','tgl_bayar'=>date('Y-m-d'),'status'=>'Lunas','catatan_admin'=>''],['id'=>$id]);
    echo "<script>alert('Pembayaran tunai dicatat, status Lunas.');window.location.assign('./?page=detail-pembayaran&id=$id');</script>";
  }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Detail Pembayaran</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Detail Pembayaran</li>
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
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Tagihan <?=bulan($b['periode'])?> <?=badge($b['status'])?></h3></div>
      <div class="card-body">
        <table class="table table-borderless">
          <tr><td width="35%">Penghuni</td><td><?=$b['nama']?></td></tr>
          <tr><td>Kamar</td><td><?=$b['nomor']?></td></tr>
          <tr><td>Tanggal tagihan</td><td><?=tgl($b['tgl_tagihan'])?></td></tr>
          <tr><td>Jatuh tempo</td><td><?=tgl($b['jatuh_tempo'])?></td></tr>
          <tr><td>Jumlah</td><td><b><?=rupiah($b['jumlah'])?></b></td></tr>
          <tr><td>Metode</td><td><?=$b['metode']?> <?=$b['detail_metode']?></td></tr>
          <tr><td>Tanggal bayar</td><td><?=tgl($b['tgl_bayar'])?></td></tr>
          <tr><td>No. referensi</td><td><?=$b['no_referensi']?></td></tr>
          <?php if(!empty($b['catatan_admin'])){ ?><tr><td>Catatan admin</td><td><?=$b['catatan_admin']?></td></tr><?php } ?>
          <tr><td>Bukti</td><td>
            <?php
            if(!empty($b['bukti'])){
              if(substr($b['bukti'],-4)==".pdf"){
                echo "<a href='../uploads/bukti/$b[bukti]' target='_blank'>Buka PDF</a>";
              }else{
                echo "<a href='../uploads/bukti/$b[bukti]' target='_blank'><img src='../uploads/bukti/$b[bukti]' style='max-height:250px' class='img-fluid'></a>";
              }
            }else{
              echo "-";
            }
            ?>
          </td></tr>
        </table>
        <a href="./?page=pembayaran" class="btn btn-danger">Kembali</a>
      </div>
    </div>
  </div>

  <?php if($b['status']!="Lunas"){ ?>
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Tindakan Admin</h3></div>
      <div class="card-body">
        <?php if($b['status']=="Menunggu Verifikasi"){ ?>
          <form method="post" action="#" class="mb-3">
            <button name="caksi" value="setuju" class="btn btn-success w-100">Setujui (Lunas)</button>
          </form>
          <form method="post" action="#" class="mb-3">
            <input type="text" name="tcatatan" class="form-control mb-2" placeholder="Alasan penolakan" required>
            <button name="caksi" value="tolak" class="btn btn-outline-danger w-100">Tolak</button>
          </form>
        <?php } ?>
        <form method="post" action="#">
          <button name="caksi" value="tunai" class="btn btn-outline-success w-100">Catat Pembayaran Tunai</button>
        </form>
      </div>
    </div>
  </div>
  <?php } ?>
</div>
        </div>
      </div>
    </div>
  </div>
</main>
