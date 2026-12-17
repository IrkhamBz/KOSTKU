<?php
$tcari=$_POST['tcari'];
$tkamar=$_POST['tkamar'];
$tstatus=$_POST['tstatus'];
$kamar=$db->sql("select id, nomor from kamar order by nomor");
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Data Penghuni</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Data Penghuni</li>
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
  if (confirm("Nonaktifkan penghuni ini? Riwayat pembayaran tetap tersimpan.") == true) {
    window.location.assign("./?page=hapus-penghuni&id=" + id);
  }
}
</script>
<div class="card">
  <div class="card-header"><h3 class="card-title">Daftar Penghuni</h3></div>
  <div class="card-body">
    <form method="post" action="#">
      <table>
        <tr>
          <td><a href="./?page=tambah-penghuni" class="btn btn-success btn-sm">Tambah</a></td>
          <td><input type="text" name="tcari" class="form-control" placeholder="Cari nama" value="<?=$tcari?>"></td>
          <td>
            <select name="tkamar" class="form-select">
              <option value="">Semua kamar</option>
              <?php foreach ($kamar as $k) { ?>
                <option value="<?=$k['id']?>" <?php if($tkamar==$k['id']){echo "selected";} ?>>Kamar <?=$k['nomor']?></option>
              <?php } ?>
            </select>
          </td>
          <td>
            <select name="tstatus" class="form-select">
              <option value="">Semua status</option>
              <option <?php if($tstatus=="Aktif"){echo "selected";} ?>>Aktif</option>
              <option <?php if($tstatus=="Tidak Aktif"){echo "selected";} ?>>Tidak Aktif</option>
            </select>
          </td>
          <td><input type="submit" name="ccari" value="Cari" class="btn btn-primary btn-sm"></td>
        </tr>
      </table>
    </form>
    <br>
    <div class="table-responsive">
    <table class="table table-striped table-hover">
      <tr><th>No</th><th>Nama</th><th>No. HP</th><th>Kamar</th><th>Masa Sewa</th><th>Status</th><th>Opsi</th></tr>
      <?php
      $sql="select h.*, k.nomor from penghuni h join kamar k on k.id=h.kamar_id where h.nama like '%$tcari%'";
      if(!empty($tkamar)){ $sql=$sql." and h.kamar_id='$tkamar'"; }
      if(!empty($tstatus)){ $sql=$sql." and h.status='$tstatus'"; }
      $data=$db->sql($sql." order by h.status, h.nama");

      $n=0;
      foreach ($data as $d) {
        $n++;
        echo "<tr><td>$n</td><td>$d[nama]<br><small>$d[email]</small></td><td>$d[no_hp]</td><td>$d[nomor]</td>
        <td>".tgl($d['tgl_mulai'])." - ".tgl($d['tgl_selesai'])."</td><td>".badge($d['status'])."</td><td>
        <a href='./?page=edit-penghuni&id=$d[id]' class='btn btn-warning btn-sm'>Edit</a> ";
        if($d['status']=="Aktif"){
          echo "<a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Nonaktifkan</a>";
        }
        echo "</td></tr>";
      }

      if($n==0){
        echo "<tr><td colspan='7' align='center'>Data penghuni tidak ditemukan.</td></tr>";
      }else{
        echo "<tr><td colspan='7' align='center'>Ditampilkan <font color='green'>$n</font> data.</td></tr>";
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
