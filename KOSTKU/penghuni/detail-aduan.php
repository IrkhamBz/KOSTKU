<?php
$id=$_GET['id'];
// hanya boleh melihat aduan milik sendiri
$r=$db->sql("select a.*, k.nomor from aduan a join kamar k on k.id=a.kamar_id where a.id='$id' and a.user_id='$_SESSION[uid]'");
$a=$r[0];
if(empty($a)){
  echo "<script>alert('Aduan tidak ditemukan');window.location.assign('./?page=aduan');</script>";
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Detail Aduan</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Detail Aduan</li>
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
  <div class="card-header"><h3 class="card-title"><?=$a['judul']?> <?=badge($a['status'])?></h3></div>
  <div class="card-body">
    <p>Kamar <?=$a['nomor']?> | <?=tgl($a['tgl_aduan'])?> | <?=$a['kategori']?></p>
    <p><?=nl2br($a['deskripsi'])?></p>
    <?php if(!empty($a['foto'])){ ?>
      <a href="../uploads/aduan/<?=$a['foto']?>" target="_blank"><img src="../uploads/aduan/<?=$a['foto']?>" style="max-height:250px" class="img-fluid"></a>
    <?php } ?>
    <hr>
    <b>Tanggapan Admin:</b>
    <p><?php if(!empty($a['tanggapan'])){ echo nl2br($a['tanggapan']); }else{ echo "Belum ada tanggapan."; } ?></p>
    <?php if($a['status']=="Selesai"){ ?><small>Selesai: <?=tgl($a['tgl_selesai'])?></small><br><?php } ?>
    <a href="./?page=aduan" class="btn btn-danger mt-2">Kembali</a>
  </div>
</div>
        </div>
      </div>
    </div>
  </div>
</main>
