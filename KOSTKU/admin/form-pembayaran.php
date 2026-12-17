<?php
$error="";

if(isset($_POST['csimpan'])){
  $tpenghuni=$_POST['tpenghuni'];
  $tperiode=$_POST['tperiode'];
  $tjt=$_POST['tjt'];
  $tjumlah=$_POST['tjumlah'];

  // ambil penghuni aktif beserta harga kamarnya
  $sql="select h.id, h.kamar_id, k.harga from penghuni h join kamar k on k.id=h.kamar_id where h.status='Aktif'";
  if($tpenghuni!="semua"){
    $sql=$sql." and h.id='$tpenghuni'";
  }
  $daftar=$db->sql($sql);

  if(empty($tperiode) || empty($tjt)){
    $error="Periode dan jatuh tempo wajib diisi.";
  }elseif(count($daftar)==0){
    $error="Penghuni aktif tidak ditemukan.";
  }else{
    $dibuat=0;
    $lewat=0;
    foreach ($daftar as $h) {
      // satu penghuni hanya boleh punya satu tagihan per periode
      $ada=$db->countWhere("pembayaran",['penghuni_id'=>$h['id'],'periode'=>$tperiode]);
      if($ada>0){
        $lewat++;
      }else{
        $jumlah=$tjumlah;
        if(empty($jumlah)){ $jumlah=$h['harga']; }
        $db->insert("pembayaran",[
          'penghuni_id'=>$h['id'],
          'kamar_id'=>$h['kamar_id'],
          'periode'=>$tperiode,
          'tgl_tagihan'=>date("Y-m-d"),
          'jatuh_tempo'=>$tjt,
          'jumlah'=>$jumlah
        ]);
        $dibuat++;
      }
    }
    echo "<script>alert('$dibuat tagihan dibuat, $lewat dilewati karena periode sudah ada.');window.location.assign('./?page=pembayaran');</script>";
  }
}

$aktif=$db->sql("select h.id, h.nama, k.nomor from penghuni h join kamar k on k.id=h.kamar_id where h.status='Aktif' order by k.nomor");
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Buat Tagihan</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Buat Tagihan</li>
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
  <div class="card-header"><h3 class="card-title">Form Tagihan Bulanan</h3></div>
  <div class="card-body">
    <?php if($error!=""){ ?><div class="alert alert-danger"><?=$error?></div><?php } ?>
    <form method="post" action="#">
      <div class="row">
        <div class="col-md-12 mb-3"><label>Penghuni</label>
          <select name="tpenghuni" class="form-select">
            <option value="semua">Semua penghuni aktif</option>
            <?php foreach ($aktif as $a) { ?>
              <option value="<?=$a['id']?>"><?=$a['nama']?> (Kamar <?=$a['nomor']?>)</option>
            <?php } ?>
          </select></div>
        <div class="col-md-4 mb-3"><label>Periode (bulan)</label>
          <input type="month" name="tperiode" class="form-control" value="<?=date('Y-m')?>" required></div>
        <div class="col-md-4 mb-3"><label>Jatuh Tempo</label>
          <input type="date" name="tjt" class="form-control" value="<?=date('Y-m-10')?>" required></div>
        <div class="col-md-4 mb-3"><label>Jumlah (Rp)</label>
          <input type="number" name="tjumlah" class="form-control" placeholder="Kosong = harga kamar"></div>
      </div>
      <input type="submit" name="csimpan" value="Buat Tagihan" class="btn btn-success">
      <a href="./?page=pembayaran" class="btn btn-danger">Batal</a>
    </form>
  </div>
</div>
        </div>
      </div>
    </div>
  </div>
</main>
