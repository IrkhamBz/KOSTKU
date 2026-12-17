<?php
$error="";

if(isset($_POST['csimpan'])){
  $tkategori=$_POST['tkategori'];
  $tjudul=$_POST['tjudul'];
  $tdeskripsi=$_POST['tdeskripsi'];
  $data=['kategori'=>$tkategori,'judul'=>$tjudul,'deskripsi'=>$tdeskripsi];

  if(empty($me) || $me['status']!="Aktif"){
    $error="Hanya penghuni aktif yang dapat membuat aduan.";
  }elseif(empty($tkategori)){
    $error="Pilih kategori aduan.";
  }elseif(empty($tjudul)){
    $error="Judul wajib diisi.";
  }elseif(strlen($tdeskripsi)<10){
    $error="Deskripsi minimal 10 karakter.";
  }

  // upload foto (boleh kosong)
  $namafile="";
  if($error=="" && $_FILES['tfoto']['name']!=""){
    $ext=strtolower(pathinfo($_FILES['tfoto']['name'],PATHINFO_EXTENSION));
    if($ext!="jpg" && $ext!="jpeg" && $ext!="png" && $ext!="webp"){
      $error="Foto harus berformat JPG, PNG, atau WEBP.";
    }else{
      $namafile=date("YmdHis")."_".$_FILES['tfoto']['name'];
      move_uploaded_file($_FILES['tfoto']['tmp_name'],"../uploads/aduan/".$namafile);
    }
  }

  if($error==""){
    // penghuni_id dan kamar_id diambil dari data login ($me), bukan dari form
    $db->insert("aduan",[
      'user_id'=>$_SESSION['uid'],
      'penghuni_id'=>$me['id'],
      'kamar_id'=>$me['kamar_id'],
      'tgl_aduan'=>date("Y-m-d"),
      'kategori'=>$tkategori,
      'judul'=>$tjudul,
      'deskripsi'=>$tdeskripsi,
      'foto'=>$namafile
    ]);
    echo "<script>alert('Aduan berhasil dikirim');window.location.assign('./?page=aduan');</script>";
  }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Buat Aduan</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Buat Aduan</li>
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
  <div class="card-header"><h3 class="card-title">Form Aduan</h3></div>
  <div class="card-body">
    <?php if($error!=""){ ?><div class="alert alert-danger"><?=$error?></div><?php } ?>
    <form method="post" action="#" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-4 mb-3"><label>Kamar</label><input type="text" class="form-control" value="<?=$me['nomor']?>" disabled></div>
        <div class="col-md-8 mb-3"><label>Kategori</label>
          <select name="tkategori" class="form-select" required>
            <option value="">-- pilih --</option>
            <option <?php if($data['kategori']=="Kerusakan fasilitas"){echo "selected";} ?>>Kerusakan fasilitas</option>
            <option <?php if($data['kategori']=="Air"){echo "selected";} ?>>Air</option>
            <option <?php if($data['kategori']=="Listrik"){echo "selected";} ?>>Listrik</option>
            <option <?php if($data['kategori']=="Kebersihan"){echo "selected";} ?>>Kebersihan</option>
            <option <?php if($data['kategori']=="Keamanan"){echo "selected";} ?>>Keamanan</option>
            <option <?php if($data['kategori']=="Internet/Wi-Fi"){echo "selected";} ?>>Internet/Wi-Fi</option>
            <option <?php if($data['kategori']=="Lainnya"){echo "selected";} ?>>Lainnya</option>
          </select></div>
        <div class="col-12 mb-3"><label>Judul</label>
          <input type="text" name="tjudul" class="form-control" value="<?=$data['judul']?>" required></div>
        <div class="col-12 mb-3"><label>Deskripsi Masalah</label>
          <textarea name="tdeskripsi" rows="4" class="form-control" required><?=$data['deskripsi']?></textarea></div>
        <div class="col-12 mb-3"><label>Foto pendukung (opsional)</label>
          <input type="file" name="tfoto" class="form-control"></div>
      </div>
      <input type="submit" name="csimpan" value="Kirim Aduan" class="btn btn-success">
      <a href="./?page=aduan" class="btn btn-danger">Batal</a>
    </form>
  </div>
</div>
        </div>
      </div>
    </div>
  </div>
</main>
