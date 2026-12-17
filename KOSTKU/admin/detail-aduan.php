<?php
$id=$_GET['id'];
$r=$db->sql("select a.*, h.nama, k.nomor from aduan a join penghuni h on h.id=a.penghuni_id join kamar k on k.id=a.kamar_id where a.id='$id'");
$a=$r[0];

// admin mengubah status dan memberi tanggapan
if(isset($_POST['csimpan'])){
  $tstatus=$_POST['tstatus'];
  $ttanggapan=$_POST['ttanggapan'];

  $dataupdate=['status'=>$tstatus,'tanggapan'=>$ttanggapan];
  if($tstatus=="Selesai"){
    $dataupdate['tgl_selesai']=date("Y-m-d");
  }
  $db->save("aduan",$dataupdate,['id'=>$id]);
  echo "<script>alert('Status aduan diperbarui');window.location.assign('./?page=detail-aduan&id=$id');</script>";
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
<div class="row">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header"><h3 class="card-title"><?=$a['judul']?> <?=badge($a['status'])?></h3></div>
      <div class="card-body">
        <p><?=$a['nama']?> | Kamar <?=$a['nomor']?> | <?=tgl($a['tgl_aduan'])?> | <?=$a['kategori']?></p>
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
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Perbarui Status</h3></div>
      <div class="card-body">
        <form method="post" action="#">
          <div class="mb-3"><label>Status</label>
            <select name="tstatus" class="form-select">
              <option <?php if($a['status']=="Diajukan"){echo "selected";} ?>>Diajukan</option>
              <option <?php if($a['status']=="Diproses"){echo "selected";} ?>>Diproses</option>
              <option <?php if($a['status']=="Selesai"){echo "selected";} ?>>Selesai</option>
              <option <?php if($a['status']=="Ditolak"){echo "selected";} ?>>Ditolak</option>
            </select></div>
          <div class="mb-3"><label>Tanggapan</label>
            <textarea name="ttanggapan" rows="4" class="form-control"><?=$a['tanggapan']?></textarea></div>
          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
        </form>
      </div>
    </div>
  </div>
</div>
        </div>
      </div>
    </div>
  </div>
</main>
