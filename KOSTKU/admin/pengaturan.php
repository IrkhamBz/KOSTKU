<?php
$error="";

// ambil semua pengaturan menjadi satu array: $setting['nama_kunci']
$setting=[];
foreach ($db->show("pengaturan") as $s) {
  $setting[$s['kunci']]=$s['nilai'];
}

if(isset($_POST['csimpan'])){
  $kunci=['bank_1_nama','bank_1_rekening','bank_1_atas_nama','bank_2_nama','bank_2_rekening','bank_2_atas_nama','ewallet_dana','ewallet_ovo','ewallet_gopay','ewallet_shopeepay'];

  // upload gambar QRIS (boleh kosong)
  $namafile="";
  if($_FILES['tqris']['name']!=""){
    $ext=strtolower(pathinfo($_FILES['tqris']['name'],PATHINFO_EXTENSION));
    if($ext!="jpg" && $ext!="jpeg" && $ext!="png" && $ext!="webp"){
      $error="Gambar QRIS harus berformat JPG, PNG, atau WEBP.";
    }else{
      $namafile=date("YmdHis")."_".$_FILES['tqris']['name'];
      move_uploaded_file($_FILES['tqris']['tmp_name'],"../uploads/qris/".$namafile);
    }
  }

  if($error==""){
    foreach ($kunci as $k) {
      $db->save("pengaturan",['nilai'=>$_POST[$k]],['kunci'=>$k]);
    }
    if($namafile!=""){
      if(!empty($setting['qris_gambar']) && file_exists("../uploads/qris/".$setting['qris_gambar'])){
        unlink("../uploads/qris/".$setting['qris_gambar']);
      }
      $db->save("pengaturan",['nilai'=>$namafile],['kunci'=>'qris_gambar']);
    }
    echo "<script>alert('Pengaturan berhasil disimpan');window.location.assign('./?page=pengaturan');</script>";
  }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Pengaturan Pembayaran</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Pengaturan Pembayaran</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
<?php if($error!=""){ ?><div class="alert alert-danger"><?=$error?></div><?php } ?>
<form method="post" action="#" enctype="multipart/form-data">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Rekening Transfer Bank</h3></div>
    <div class="card-body"><div class="row">
      <div class="col-md-4 mb-3"><label>Bank 1</label><input type="text" name="bank_1_nama" class="form-control" value="<?=$setting['bank_1_nama']?>"></div>
      <div class="col-md-4 mb-3"><label>No. Rekening</label><input type="text" name="bank_1_rekening" class="form-control" value="<?=$setting['bank_1_rekening']?>"></div>
      <div class="col-md-4 mb-3"><label>Atas Nama</label><input type="text" name="bank_1_atas_nama" class="form-control" value="<?=$setting['bank_1_atas_nama']?>"></div>
      <div class="col-md-4 mb-3"><label>Bank 2</label><input type="text" name="bank_2_nama" class="form-control" value="<?=$setting['bank_2_nama']?>"></div>
      <div class="col-md-4 mb-3"><label>No. Rekening</label><input type="text" name="bank_2_rekening" class="form-control" value="<?=$setting['bank_2_rekening']?>"></div>
      <div class="col-md-4 mb-3"><label>Atas Nama</label><input type="text" name="bank_2_atas_nama" class="form-control" value="<?=$setting['bank_2_atas_nama']?>"></div>
    </div></div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Nomor E-Wallet (kosongkan jika tidak dipakai)</h3></div>
    <div class="card-body"><div class="row">
      <div class="col-md-3 mb-3"><label>DANA</label><input type="text" name="ewallet_dana" class="form-control" value="<?=$setting['ewallet_dana']?>"></div>
      <div class="col-md-3 mb-3"><label>OVO</label><input type="text" name="ewallet_ovo" class="form-control" value="<?=$setting['ewallet_ovo']?>"></div>
      <div class="col-md-3 mb-3"><label>GoPay</label><input type="text" name="ewallet_gopay" class="form-control" value="<?=$setting['ewallet_gopay']?>"></div>
      <div class="col-md-3 mb-3"><label>ShopeePay</label><input type="text" name="ewallet_shopeepay" class="form-control" value="<?=$setting['ewallet_shopeepay']?>"></div>
    </div></div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">QRIS</h3></div>
    <div class="card-body">
      <?php if(!empty($setting['qris_gambar'])){ ?>
        <img src="../uploads/qris/<?=$setting['qris_gambar']?>" width="180" class="mb-3"><br>
      <?php }else{ ?>
        <p>QRIS belum dikonfigurasi.</p>
      <?php } ?>
      <label>Unggah gambar QRIS asli milik pengelola (JPG/PNG/WEBP)</label>
      <input type="file" name="tqris" class="form-control">
      <small>Pembayaran tetap diverifikasi manual oleh admin. Verifikasi otomatis membutuhkan payment gateway resmi.</small>
    </div>
  </div>
  <input type="submit" name="csimpan" value="Simpan Pengaturan" class="btn btn-success">
</form>
        </div>
      </div>
    </div>
  </div>
</main>
