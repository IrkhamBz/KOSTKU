<?php
$tstatus=$_POST['tstatus'];
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Aduan Saya</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Aduan Saya</li>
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
          <td><a href="./?page=tambah-aduan" class="btn btn-success btn-sm">Buat Aduan</a></td>
          <td>
            <select name="tstatus" class="form-select">
              <option value="">Semua status</option>
              <option <?php if($tstatus=="Diajukan"){echo "selected";} ?>>Diajukan</option>
              <option <?php if($tstatus=="Diproses"){echo "selected";} ?>>Diproses</option>
              <option <?php if($tstatus=="Selesai"){echo "selected";} ?>>Selesai</option>
              <option <?php if($tstatus=="Ditolak"){echo "selected";} ?>>Ditolak</option>
            </select>
          </td>
          <td><input type="submit" name="ccari" value="Filter" class="btn btn-primary btn-sm"></td>
        </tr>
      </table>
    </form>
    <br>
    <div class="table-responsive">
    <table class="table table-striped table-hover">
      <tr><th>No</th><th>Tanggal</th><th>Kategori</th><th>Judul</th><th>Status</th><th>Opsi</th></tr>
      <?php
      // hanya aduan milik penghuni yang login
      $sql="select * from aduan where user_id='$_SESSION[uid]'";
      if(!empty($tstatus)){ $sql=$sql." and status='$tstatus'"; }
      $data=$db->sql($sql." order by id desc");

      $n=0;
      foreach ($data as $d) {
        $n++;
        echo "<tr><td>$n</td><td>".tgl($d['tgl_aduan'])."</td><td>$d[kategori]</td><td>$d[judul]</td><td>".badge($d['status'])."</td><td>
        <a href='./?page=detail-aduan&id=$d[id]' class='btn btn-info btn-sm'>Detail</a> ";
        if($d['status']=="Diajukan"){
          echo "<a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a>";
        }
        echo "</td></tr>";
      }
      if($n==0){ echo "<tr><td colspan='6' align='center'>Belum ada aduan.</td></tr>"; }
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
