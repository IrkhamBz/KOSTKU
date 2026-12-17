<?php
$tcari=$_POST['tcari'];
$tstatus=$_POST['tstatus'];
$tkat=$_POST['tkat'];
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Aduan Penghuni</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Aduan Penghuni</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
<script>
function konfirmasi(id) {
  if (confirm("Apakah data akan dihapus?") == true) {
    window.location.assign("./?page=hapus-aduan&id=" + id);
  }
}
</script>
<div class="card">
  <div class="card-header"><h3 class="card-title">Daftar Aduan</h3></div>
  <div class="card-body">
    <form method="post" action="#">
      <table>
        <tr>
          <td><input type="text" name="tcari" class="form-control" placeholder="Cari judul / nama" value="<?=$tcari?>"></td>
          <td>
            <select name="tstatus" class="form-select">
              <option value="">Semua status</option>
              <option <?php if($tstatus=="Diajukan"){echo "selected";} ?>>Diajukan</option>
              <option <?php if($tstatus=="Diproses"){echo "selected";} ?>>Diproses</option>
              <option <?php if($tstatus=="Selesai"){echo "selected";} ?>>Selesai</option>
              <option <?php if($tstatus=="Ditolak"){echo "selected";} ?>>Ditolak</option>
            </select>
          </td>
          <td>
            <select name="tkat" class="form-select">
              <option value="">Semua kategori</option>
              <option <?php if($tkat=="Kerusakan fasilitas"){echo "selected";} ?>>Kerusakan fasilitas</option>
              <option <?php if($tkat=="Air"){echo "selected";} ?>>Air</option>
              <option <?php if($tkat=="Listrik"){echo "selected";} ?>>Listrik</option>
              <option <?php if($tkat=="Kebersihan"){echo "selected";} ?>>Kebersihan</option>
              <option <?php if($tkat=="Keamanan"){echo "selected";} ?>>Keamanan</option>
              <option <?php if($tkat=="Internet/Wi-Fi"){echo "selected";} ?>>Internet/Wi-Fi</option>
              <option <?php if($tkat=="Lainnya"){echo "selected";} ?>>Lainnya</option>
            </select>
          </td>
          <td><input type="submit" name="ccari" value="Filter" class="btn btn-primary btn-sm"></td>
        </tr>
      </table>
    </form>
    <br>
    <div class="table-responsive">
    <table class="table table-striped table-hover">
      <tr><th>No</th><th>Tanggal</th><th>Penghuni</th><th>Kamar</th><th>Kategori</th><th>Judul</th><th>Status</th><th>Opsi</th></tr>
      <?php
      $sql="select a.*, h.nama, k.nomor from aduan a join penghuni h on h.id=a.penghuni_id join kamar k on k.id=a.kamar_id where (a.judul like '%$tcari%' or h.nama like '%$tcari%')";
      if(!empty($tstatus)){ $sql=$sql." and a.status='$tstatus'"; }
      if(!empty($tkat)){ $sql=$sql." and a.kategori='$tkat'"; }
      $data=$db->sql($sql." order by a.id desc");

      $n=0;
      foreach ($data as $d) {
        $n++;
        echo "<tr><td>$n</td><td>".tgl($d['tgl_aduan'])."</td><td>$d[nama]</td><td>$d[nomor]</td><td>$d[kategori]</td><td>$d[judul]</td><td>".badge($d['status'])."</td><td>
        <a href='./?page=detail-aduan&id=$d[id]' class='btn btn-info btn-sm'>Detail</a>
        <a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a></td></tr>";
      }

      if($n==0){
        echo "<tr><td colspan='8' align='center'>Belum ada aduan.</td></tr>";
      }else{
        echo "<tr><td colspan='8' align='center'>Ditampilkan <font color='green'>$n</font> data.</td></tr>";
      }
      ?>
    </table>
    </div>
  </div>
</div>
        </div>
      </div>
    </div>
  </div>
</main>
