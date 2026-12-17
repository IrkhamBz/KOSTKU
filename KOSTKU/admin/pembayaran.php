<?php
$tperiode=$_POST['tperiode'];
$tcari=$_POST['tcari'];
$tmetode=$_POST['tmetode'];
$tstatus=$_POST['tstatus'];

$sql="select p.*, h.nama, k.nomor from pembayaran p join penghuni h on h.id=p.penghuni_id join kamar k on k.id=p.kamar_id where h.nama like '%$tcari%'";
if(!empty($tperiode)){ $sql=$sql." and p.periode='$tperiode'"; }
if(!empty($tmetode)){ $sql=$sql." and p.metode='$tmetode'"; }
if(!empty($tstatus)){ $sql=$sql." and p.status='$tstatus'"; }
$data=$db->sql($sql." order by p.periode desc, p.id desc");

// total pemasukan = jumlah semua tagihan yang berstatus Lunas
$total=0;
foreach ($data as $d) {
  if($d['status']=="Lunas"){
    $total=$total+$d['jumlah'];
  }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Pembayaran</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Pembayaran</li>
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
    window.location.assign("./?page=hapus-pembayaran&id=" + id);
  }
}
</script>
<div class="card">
  <div class="card-header"><h3 class="card-title">Daftar Tagihan - Total pemasukan (lunas): <b><?=rupiah($total)?></b></h3></div>
  <div class="card-body">
    <form method="post" action="#">
      <table>
        <tr>
          <td><a href="./?page=tambah-pembayaran" class="btn btn-success btn-sm">Buat Tagihan</a></td>
          <td><input type="month" name="tperiode" class="form-control" value="<?=$tperiode?>"></td>
          <td><input type="text" name="tcari" class="form-control" placeholder="Nama penghuni" value="<?=$tcari?>"></td>
          <td>
            <select name="tmetode" class="form-select">
              <option value="">Semua metode</option>
              <option <?php if($tmetode=="Transfer Bank"){echo "selected";} ?>>Transfer Bank</option>
              <option <?php if($tmetode=="E-Wallet"){echo "selected";} ?>>E-Wallet</option>
              <option <?php if($tmetode=="Tunai"){echo "selected";} ?>>Tunai</option>
              <option <?php if($tmetode=="QRIS"){echo "selected";} ?>>QRIS</option>
            </select>
          </td>
          <td>
            <select name="tstatus" class="form-select">
              <option value="">Semua status</option>
              <option <?php if($tstatus=="Belum Bayar"){echo "selected";} ?>>Belum Bayar</option>
              <option <?php if($tstatus=="Menunggu Verifikasi"){echo "selected";} ?>>Menunggu Verifikasi</option>
              <option <?php if($tstatus=="Lunas"){echo "selected";} ?>>Lunas</option>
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
      <tr><th>No</th><th>Periode</th><th>Penghuni</th><th>Kamar</th><th>Jatuh Tempo</th><th>Jumlah</th><th>Metode</th><th>Status</th><th>Opsi</th></tr>
      <?php
      $n=0;
      foreach ($data as $d) {
        $n++;
        $metode=$d['metode'];
        if(empty($metode)){ $metode="-"; }
        echo "<tr><td>$n</td><td>".bulan($d['periode'])."</td><td>$d[nama]</td><td>$d[nomor]</td><td>".tgl($d['jatuh_tempo'])."</td>
        <td>".rupiah($d['jumlah'])."</td><td>$metode</td><td>".badge($d['status'])."</td><td>
        <a href='./?page=detail-pembayaran&id=$d[id]' class='btn btn-info btn-sm'>Detail</a> ";
        if($d['status']=="Belum Bayar"){
          echo "<a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a>";
        }
        echo "</td></tr>";
      }

      if($n==0){
        echo "<tr><td colspan='9' align='center'>Data pembayaran tidak ditemukan.</td></tr>";
      }else{
        echo "<tr><td colspan='9' align='center'>Ditampilkan <font color='green'>$n</font> data.</td></tr>";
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
