<?php
$uid=$_SESSION['uid'];
$u=$db->get("users",['id'=>$uid]);
$error="";

// penghuni punya data tambahan (no HP & alamat)
if(isset($_SESSION['penghuni'])){
  $ph=$db->get("penghuni",['user_id'=>$uid]);
}

if(isset($_POST['csimpan'])){
  $tnama=$_POST['tnama'];
  $temail=$_POST['temail'];
  $cek=$db->sql("select id from users where email='$temail' and id<>'$uid'");

  if(empty($tnama)){
    $error="Nama wajib diisi.";
  }elseif(count($cek)>0){
    $error="Email sudah dipakai akun lain.";
  }else{
    $db->save("users",['nama'=>$tnama,'email'=>$temail],['id'=>$uid]);
    if(isset($_SESSION['penghuni'])){
      $db->save("penghuni",['nama'=>$tnama,'email'=>$temail,'no_hp'=>$_POST['tnohp'],'alamat'=>$_POST['talamat']],['id'=>$ph['id']]);
    }
    $_SESSION['nama']=$tnama;
    echo "<script>alert('Profil berhasil diperbarui');window.location.assign('./?page=profil');</script>";
  }
}

if(isset($_POST['cpass'])){
  $tlama=$_POST['tlama'];
  $tbaru=$_POST['tbaru'];
  $tulang=$_POST['tulang'];

if(md5($tlama)!=$u['pass']){
    $error="Password lama salah.";
  }elseif(empty($tbaru)){
    $error="Password baru wajib diisi.";
  }elseif($tbaru!=$tulang){
    $error="Konfirmasi password tidak sama.";
  }else{
    $db->save("users",['pass'=>md5($tbaru)],['id'=>$uid]);
    echo "<script>alert('Password berhasil diubah');window.location.assign('./?page=profil');</script>";
  }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Profil Saya</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Profil Saya</li>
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
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Data Profil</h3></div>
      <div class="card-body">
        <form method="post" action="#">
          <div class="mb-3"><label>Username</label><input type="text" class="form-control" value="<?=$u['user']?>" disabled></div>
          <div class="mb-3"><label>Nama</label><input type="text" name="tnama" class="form-control" value="<?=$u['nama']?>" required></div>
          <div class="mb-3"><label>Email</label><input type="email" name="temail" class="form-control" value="<?=$u['email']?>" required></div>
          <?php if(isset($_SESSION['penghuni'])){ ?>
            <div class="mb-3"><label>No. HP</label><input type="text" name="tnohp" class="form-control" value="<?=$ph['no_hp']?>"></div>
            <div class="mb-3"><label>Alamat Asal</label><input type="text" name="talamat" class="form-control" value="<?=$ph['alamat']?>"></div>
          <?php } ?>
          <input type="submit" name="csimpan" value="Simpan Profil" class="btn btn-success">
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Ubah Password</h3></div>
      <div class="card-body">
        <form method="post" action="#">
          <div class="mb-3"><label>Password Lama</label><input type="password" name="tlama" class="form-control" required></div>
          <div class="mb-3"><label>Password Baru</label><input type="password" name="tbaru" class="form-control" required></div>
          <div class="mb-3"><label>Ulangi Password Baru</label><input type="password" name="tulang" class="form-control" required></div>
          <input type="submit" name="cpass" value="Ubah Password" class="btn btn-outline-success">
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
