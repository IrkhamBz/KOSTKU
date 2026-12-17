<?php
$id=$_GET['id'];
$error="";

// kalau id ada berarti edit: ambil data lama dari database
if(!empty($id)){
  $data=$db->get("kamar",['id'=>$id]);
}

if(isset($_POST['csimpan'])){
  $tnomor=$_POST['tnomor'];
  $ttipe=$_POST['ttipe'];
  $tharga=$_POST['tharga'];
  $tfasilitas=$_POST['tfasilitas'];
  $tdeskripsi=$_POST['tdeskripsi'];
  $tstatus=$_POST['tstatus'];

  // data yang diketik tetap tampil di form kalau ada error
  $data=['nomor'=>$tnomor,'tipe'=>$ttipe,'harga'=>$tharga,'fasilitas'=>$tfasilitas,'deskripsi'=>$tdeskripsi,'status'=>$tstatus,'foto'=>''];

  // cek nomor kamar tidak boleh sama
  $cek=$db->sql("select id from kamar where nomor='$tnomor' and id<>'$id'");

  if(empty($tnomor)){
    $error="Nomor kamar wajib diisi.";
  }elseif(!is_numeric($tharga) || $tharga<=0){
    $error="Harga harus berupa angka lebih dari 0.";
  }elseif(count($cek)>0){
    $error="Nomor kamar sudah dipakai.";
  }elseif($tstatus=="Perbaikan" && !empty($id) && $db->countWhere("penghuni",['kamar_id'=>$id,'status'=>'Aktif'])>0){
    $error="Kamar masih ditempati penghuni aktif, tidak bisa diubah menjadi Perbaikan.";
  }

  // upload foto (boleh kosong)
  $namafile="";
  if($error=="" && $_FILES['tfoto']['name']!=""){
    $ext=strtolower(pathinfo($_FILES['tfoto']['name'],PATHINFO_EXTENSION));
    if($ext!="jpg" && $ext!="jpeg" && $ext!="png" && $ext!="webp"){
      $error="Foto harus berformat JPG, PNG, atau WEBP.";
    }else{
      $namafile=date("YmdHis")."_".$_FILES['tfoto']['name'];
      move_uploaded_file($_FILES['tfoto']['tmp_name'],"../uploads/kamar/".$namafile);
    }
  }

  if($error==""){
    if(empty($id)){
      $db->insert("kamar",[
        'nomor'=>$tnomor,
        'tipe'=>$ttipe,
        'harga'=>$tharga,
        'fasilitas'=>$tfasilitas,
        'deskripsi'=>$tdeskripsi,
        'status'=>$tstatus,
        'foto'=>$namafile
      ]);
    }else{
      $dataupdate=[
        'nomor'=>$tnomor,
        'tipe'=>$ttipe,
        'harga'=>$tharga,
        'fasilitas'=>$tfasilitas,
        'deskripsi'=>$tdeskripsi,
        'status'=>$tstatus
      ];
      if($namafile!=""){
        // ganti foto: hapus foto lama
        $d1=$db->get("kamar",['id'=>$id]);
        if(!empty($d1['foto']) && file_exists("../uploads/kamar/$d1[foto]")){
          unlink("../uploads/kamar/$d1[foto]");
        }
        $dataupdate['foto']=$namafile;
      }
      $db->save("kamar",$dataupdate,['id'=>$id]);
      sinkron_kamar($id);
    }
    echo "<script>alert('Data kamar berhasil disimpan');window.location.assign('./?page=kamar');</script>";
  }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Form Kamar</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Form Kamar</li>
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
  <div class="card-header"><h3 class="card-title">Form Kamar</h3></div>
  <div class="card-body">
    <?php if($error!=""){ ?><div class="alert alert-danger"><?=$error?></div><?php } ?>
    <form method="post" action="#" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-4 mb-3"><label>Nomor Kamar</label>
          <input type="text" name="tnomor" class="form-control" value="<?=$data['nomor']?>" required></div>
        <div class="col-md-4 mb-3"><label>Tipe</label>
          <select name="ttipe" class="form-select">
            <option <?php if($data['tipe']=="Standar"){echo "selected";} ?>>Standar</option>
            <option <?php if($data['tipe']=="Deluxe"){echo "selected";} ?>>Deluxe</option>
            <option <?php if($data['tipe']=="VIP"){echo "selected";} ?>>VIP</option>
          </select></div>
        <div class="col-md-4 mb-3"><label>Harga per Bulan (Rp)</label>
          <input type="number" name="tharga" class="form-control" value="<?=$data['harga']?>" required></div>
        <div class="col-md-6 mb-3"><label>Status</label>
          <select name="tstatus" class="form-select">
            <option <?php if($data['status']=="Kosong" || $data['status']=="Terisi"){echo "selected";} ?>>Kosong</option>
            <option <?php if($data['status']=="Perbaikan"){echo "selected";} ?>>Perbaikan</option>
          </select>
          <small>Status Terisi/Kosong otomatis mengikuti data penghuni aktif.</small></div>
        <div class="col-md-6 mb-3"><label>Foto Kamar (JPG/PNG/WEBP)</label>
          <input type="file" name="tfoto" class="form-control">
          <?php if(!empty($data['foto'])){ ?><img src="../uploads/kamar/<?=$data['foto']?>" width="100" class="mt-2"><?php } ?></div>
        <div class="col-12 mb-3"><label>Fasilitas</label>
          <input type="text" name="tfasilitas" class="form-control" value="<?=$data['fasilitas']?>"></div>
        <div class="col-12 mb-3"><label>Deskripsi</label>
          <textarea name="tdeskripsi" rows="3" class="form-control"><?=$data['deskripsi']?></textarea></div>
      </div>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
      <a href="./?page=kamar" class="btn btn-danger">Batal</a>
    </form>
  </div>
</div>
        </div>
      </div>
    </div>
  </div>
</main>
