<?php
$id=$_GET['id'];
// hanya boleh melihat tagihan milik sendiri (dicek lewat user_id penghuni)
$r=$db->sql("select p.*, k.nomor from pembayaran p join penghuni h on h.id=p.penghuni_id join kamar k on k.id=p.kamar_id where p.id='$id' and h.user_id='$_SESSION[uid]'");
$b=$r[0];
if(empty($b)){
  echo "<script>alert('Tagihan tidak ditemukan');window.location.assign('./?page=pembayaran');</script>";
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
<div class="card">
  <div class="card-header"><h3 class="card-title">Tagihan <?=bulan($b['periode'])?> <?=badge($b['status'])?></h3></div>
  <div class="card-body">
    <table class="table table-borderless">
      <tr><td width="30%">Kamar</td><td><?=$b['nomor']?></td></tr>
      <tr><td>Tanggal tagihan</td><td><?=tgl($b['tgl_tagihan'])?></td></tr>
      <tr><td>Jatuh tempo</td><td><?=tgl($b['jatuh_tempo'])?></td></tr>
      <tr><td>Jumlah</td><td><b><?=rupiah($b['jumlah'])?></b></td></tr>
      <tr><td>Metode</td><td><?=$b['metode']?> <?=$b['detail_metode']?></td></tr>
      <tr><td>Tanggal bayar</td><td><?=tgl($b['tgl_bayar'])?></td></tr>
      <tr><td>No. referensi</td><td><?=$b['no_referensi']?></td></tr>
      <?php if(!empty($b['catatan_admin'])){ ?><tr><td>Catatan admin</td><td class="text-danger"><?=$b['catatan_admin']?></td></tr><?php } ?>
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
    <?php if($b['status']=="Belum Bayar" || $b['status']=="Ditolak"){ ?>
      <a href="./?page=bayar-pembayaran&id=<?=$b['id']?>" class="btn btn-success">Bayar Sekarang</a>
    <?php } ?>
    <a href="./?page=pembayaran" class="btn btn-danger">Kembali</a>
  </div>
</div>
        </div>
      </div>
    </div>
  </div>
</main>
