<?php
$uid=$_SESSION['uid'];
if(!empty($me)){
  $t=$db->sql("select * from pembayaran where penghuni_id='$me[id]' and status<>'Lunas' order by jatuh_tempo limit 1");
  $tagihan=$t[0];
  $riwayat=$db->sql("select * from pembayaran where penghuni_id='$me[id]' order by periode desc limit 5");
  $aduan=$db->sql("select * from aduan where user_id='$uid' order by id desc limit 5");
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Beranda</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Beranda</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
<?php if(empty($me)){ ?>
  <div class="alert alert-warning">Akun Anda belum terhubung dengan data penghuni. Hubungi pengelola kost.</div>
<?php }else{ ?>
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Kamar Saya</h3></div>
      <div class="card-body">
        <table class="table table-borderless mb-0">
          <tr><td width="35%">Nomor / Tipe</td><td><b><?=$me['nomor']?></b> (<?=$me['tipe']?>)</td></tr>
          <tr><td>Harga sewa</td><td><?=rupiah($me['harga'])?> / bulan</td></tr>
          <tr><td>Fasilitas</td><td><?=$me['fasilitas']?></td></tr>
          <tr><td>Masa sewa</td><td><?=tgl($me['tgl_mulai'])?> s.d. <?=tgl($me['tgl_selesai'])?></td></tr>
          <tr><td>Status</td><td><?=badge($me['status'])?></td></tr>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Tagihan Terdekat</h3></div>
      <div class="card-body">
        <?php if(!empty($tagihan)){ ?>
          <h3><?=rupiah($tagihan['jumlah'])?></h3>
          <p>Periode <?=bulan($tagihan['periode'])?> | jatuh tempo <?=tgl($tagihan['jatuh_tempo'])?></p>
          <p><?=badge($tagihan['status'])?></p>
          <?php if($tagihan['status']=="Belum Bayar" || $tagihan['status']=="Ditolak"){ ?>
            <a href="./?page=bayar-pembayaran&id=<?=$tagihan['id']?>" class="btn btn-success btn-sm">Bayar Sekarang</a>
          <?php }else{ ?>
            <a href="./?page=detail-pembayaran&id=<?=$tagihan['id']?>" class="btn btn-info btn-sm">Lihat Detail</a>
          <?php } ?>
        <?php }else{ echo "Tidak ada tagihan yang belum lunas."; } ?>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Riwayat Pembayaran</h3></div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <?php
          foreach ($riwayat as $r) {
            echo "<tr><td>".bulan($r['periode'])."</td><td>".rupiah($r['jumlah'])."</td><td>".badge($r['status'])."</td></tr>";
          }
          if(count($riwayat)==0){ echo "<tr><td align='center'>Belum ada tagihan.</td></tr>"; }
          ?>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Aduan Saya</h3></div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <?php
          foreach ($aduan as $a) {
            echo "<tr><td><a href='./?page=detail-aduan&id=$a[id]'>$a[judul]</a></td><td>".badge($a['status'])."</td></tr>";
          }
          if(count($aduan)==0){ echo "<tr><td align='center'>Belum ada aduan.</td></tr>"; }
          ?>
        </table>
      </div>
    </div>
  </div>
</div>
<?php } ?>
        </div>
      </div>
    </div>
  </div>
</main>
