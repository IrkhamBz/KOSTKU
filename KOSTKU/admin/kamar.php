<?php
$tcari=$_POST['tcari'];
$tstatus=$_POST['tstatus'];
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Data Kamar</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Data Kamar</li>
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
    window.location.assign("./?page=hapus-kamar&id=" + id);
  }
}
</script>
<div class="card">
  <div class="card-header"><h3 class="card-title">Daftar Kamar</h3></div>
  <div class="card-body">
    <form method="post" action="#">
      <table>
        <tr>
          <td><a href="./?page=tambah-kamar" class="btn btn-success btn-sm">Tambah</a></td>
          <td><input type="text" name="tcari" class="form-control" placeholder="Cari nomor / tipe" value="<?=$tcari?>"></td>
          <td>
            <select name="tstatus" class="form-select">
              <option value="">Semua status</option>
              <option <?php if($tstatus=="Kosong"){echo "selected";} ?>>Kosong</option>
              <option <?php if($tstatus=="Terisi"){echo "selected";} ?>>Terisi</option>
              <option <?php if($tstatus=="Perbaikan"){echo "selected";} ?>>Perbaikan</option>
            </select>
          </td>
          <td><input type="submit" name="ccari" value="Cari" class="btn btn-primary btn-sm"></td>
        </tr>
      </table>
    </form>
    <br>
    <div class="table-responsive">
    <table class="table table-striped table-hover">
      <tr><th>No</th><th>Foto</th><th>Nomor</th><th>Tipe</th><th>Harga/Bulan</th><th>Fasilitas</th><th>Status</th><th>Opsi</th></tr>
      <?php
      $sql="select * from kamar where (nomor like '%$tcari%' or tipe like '%$tcari%')";
      if(!empty($tstatus)){
        $sql=$sql." and status='$tstatus'";
      }
      $data=$db->sql($sql." order by nomor");

      $n=0;
      foreach ($data as $d) {
        $n++;
        if(!empty($d['foto'])){
          $gbr="<img src='../uploads/kamar/$d[foto]' width='70'>";
        }else{
          $gbr="No Picture";
        }
        echo "<tr><td>$n</td><td>$gbr</td><td>$d[nomor]</td><td>$d[tipe]</td><td>".rupiah($d['harga'])."</td><td>$d[fasilitas]</td><td>".badge($d['status'])."</td><td>
        <a href='./?page=edit-kamar&id=$d[id]' class='btn btn-warning btn-sm'>Edit</a>
        <a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a></td></tr>";
      }

      if($n==0){
        echo "<tr><td colspan='8' align='center'>Data kamar tidak ditemukan.</td></tr>";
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
