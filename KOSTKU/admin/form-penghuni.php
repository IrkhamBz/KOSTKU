<?php
$id=$_GET['id'];
$error="";

if(!empty($id)){
  $data=$db->get("penghuni",['id'=>$id]);
  $kamarlama=$data['kamar_id'];
  $uid=$data['user_id'];
}

if(isset($_POST['csimpan'])){
  $tnama=$_POST['tnama'];
  $tnohp=$_POST['tnohp'];
  $temail=$_POST['temail'];
  $tjk=$_POST['tjk'];
  $talamat=$_POST['talamat'];
  $tkamar=$_POST['tkamar'];
  $tmulai=$_POST['tmulai'];
  $tselesai=$_POST['tselesai'];
  $tstatus=$_POST['tstatus'];
  $tuser=$_POST['tuser'];
  $tpass=$_POST['tpass'];

  $data=['nama'=>$tnama,'no_hp'=>$tnohp,'email'=>$temail,'jenis_kelamin'=>$tjk,'alamat'=>$talamat,'kamar_id'=>$tkamar,
         'tgl_mulai'=>$tmulai,'tgl_selesai'=>$tselesai,'status'=>$tstatus];

  $kam=$db->get("kamar",['id'=>$tkamar]);
  // satu kamar hanya boleh punya satu penghuni aktif
  $penuh=$db->sql("select id from penghuni where kamar_id='$tkamar' and status='Aktif' and id<>'$id'");
  $emailpakai=$db->sql("select id from users where email='$temail' and id<>'$uid'");

  if(empty($tnama)){
    $error="Nama wajib diisi.";
  }elseif(empty($temail)){
    $error="Email wajib diisi.";
  }elseif(empty($kam)){
    $error="Kamar wajib dipilih.";
  }elseif($tselesai < $tmulai){
    $error="Akhir sewa harus setelah tanggal mulai.";
  }elseif($tstatus=="Aktif" && $kam['status']=="Perbaikan"){
    $error="Kamar sedang dalam perbaikan.";
  }elseif($tstatus=="Aktif" && count($penuh)>0){
    $error="Kamar ini sudah memiliki penghuni aktif.";
  }elseif(count($emailpakai)>0){
    $error="Email sudah dipakai akun lain.";
  }elseif(empty($id) && empty($tuser)){
    $error="Username wajib diisi.";
  }elseif(empty($id) && $db->countWhere("users",['user'=>$tuser])>0){
    $error="Username sudah dipakai.";
  }elseif(empty($id) && empty($tpass)){
    $error="Password wajib diisi.";
  }

  if($error==""){
    if(empty($id)){
      // 1) buat akun login  2) simpan data penghuni
      $db->insert("users",['nama'=>$tnama,'user'=>$tuser,'email'=>$temail,'pass'=>md5($tpass),'role'=>'penghuni']);
      $u=$db->get("users",['user'=>$tuser]);

      $db->insert("penghuni",[
        'user_id'=>$u['id'],
        'nama'=>$tnama,
        'no_hp'=>$tnohp,
        'email'=>$temail,
        'jenis_kelamin'=>$tjk,
        'alamat'=>$talamat,
        'kamar_id'=>$tkamar,
        'tgl_mulai'=>$tmulai,
        'tgl_selesai'=>$tselesai,
        'status'=>$tstatus
      ]);
    }else{
      $db->save("penghuni",$data,['id'=>$id]);
      // samakan nama & email di tabel users
      $db->save("users",['nama'=>$tnama,'email'=>$temail],['id'=>$uid]);
      if(!empty($tpass)){
      $db->save("users",['pass'=>md5($tpass)],['id'=>$uid]);
      }
      sinkron_kamar($kamarlama);
    }
    // status kamar disesuaikan dengan penghuni aktif
    sinkron_kamar($tkamar);
    echo "<script>alert('Data penghuni berhasil disimpan');window.location.assign('./?page=penghuni');</script>";
  }
}

if(empty($data['tgl_mulai'])){
  $data['tgl_mulai']=date("Y-m-d");
}
// kamar yang bisa dipilih: bukan Perbaikan (kecuali kamar penghuni saat ini)
$kamar=$db->sql("select id, nomor, status from kamar where status<>'Perbaikan' or id='$kamarlama' order by nomor");
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Form Penghuni</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Form Penghuni</li>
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
  <div class="card-header"><h3 class="card-title">Form Penghuni</h3></div>
  <div class="card-body">
    <?php if($error!=""){ ?><div class="alert alert-danger"><?=$error?></div><?php } ?>
    <form method="post" action="#">
      <div class="row">
        <div class="col-md-6 mb-3"><label>Nama Lengkap</label>
          <input type="text" name="tnama" class="form-control" value="<?=$data['nama']?>" required></div>
        <div class="col-md-3 mb-3"><label>No. HP</label>
          <input type="text" name="tnohp" class="form-control" value="<?=$data['no_hp']?>"></div>
        <div class="col-md-3 mb-3"><label>Jenis Kelamin</label>
          <select name="tjk" class="form-select">
            <option <?php if($data['jenis_kelamin']=="Laki-laki"){echo "selected";} ?>>Laki-laki</option>
            <option <?php if($data['jenis_kelamin']=="Perempuan"){echo "selected";} ?>>Perempuan</option>
          </select></div>
        <div class="col-md-6 mb-3"><label>Email</label>
          <input type="email" name="temail" class="form-control" value="<?=$data['email']?>" required></div>
        <div class="col-md-6 mb-3"><label>Alamat Asal</label>
          <input type="text" name="talamat" class="form-control" value="<?=$data['alamat']?>"></div>
        <div class="col-md-3 mb-3"><label>Kamar</label>
          <select name="tkamar" class="form-select" required>
            <option value="">-- pilih --</option>
            <?php foreach ($kamar as $k) { ?>
              <option value="<?=$k['id']?>" <?php if($data['kamar_id']==$k['id']){echo "selected";} ?>>Kamar <?=$k['nomor']?> (<?=$k['status']?>)</option>
            <?php } ?>
          </select></div>
        <div class="col-md-3 mb-3"><label>Mulai Kost</label>
          <input type="date" name="tmulai" class="form-control" value="<?=$data['tgl_mulai']?>" required></div>
        <div class="col-md-3 mb-3"><label>Akhir Sewa</label>
          <input type="date" name="tselesai" class="form-control" value="<?=$data['tgl_selesai']?>" required></div>
        <div class="col-md-3 mb-3"><label>Status</label>
          <select name="tstatus" class="form-select">
            <option <?php if($data['status']=="Aktif"){echo "selected";} ?>>Aktif</option>
            <option <?php if($data['status']=="Tidak Aktif"){echo "selected";} ?>>Tidak Aktif</option>
          </select></div>
        <?php if(empty($id)){ ?>
          <div class="col-md-6 mb-3"><label>Username Login</label>
            <input type="text" name="tuser" class="form-control" value="<?=$tuser?>" required></div>
          <div class="col-md-6 mb-3"><label>Password</label>
            <input type="text" name="tpass" class="form-control" required></div>
        <?php }else{ ?>
          <div class="col-md-6 mb-3"><label>Password Baru (kosongkan jika tidak diubah)</label>
            <input type="text" name="tpass" class="form-control"></div>
        <?php } ?>
      </div>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
      <a href="./?page=penghuni" class="btn btn-danger">Batal</a>
    </form>
  </div>
</div>
        </div>
      </div>
    </div>
  </div>
</main>
