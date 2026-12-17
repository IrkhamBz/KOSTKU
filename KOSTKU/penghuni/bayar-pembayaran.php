<?php
$id=$_GET['id'];
$error="";

// tagihan harus milik penghuni yang login
$r=$db->sql("select p.*, k.nomor, h.nama from pembayaran p join penghuni h on h.id=p.penghuni_id join kamar k on k.id=p.kamar_id where p.id='$id' and h.user_id='$_SESSION[uid]'");
$b=$r[0];
if(empty($b)){
  echo "<script>alert('Tagihan tidak ditemukan');window.location.assign('./?page=pembayaran');</script>";
}elseif($b['status']!="Belum Bayar" && $b['status']!="Ditolak"){
  echo "<script>alert('Tagihan ini tidak bisa dibayar lagi.');window.location.assign('./?page=detail-pembayaran&id=$id');</script>";
}

// pengaturan rekening, e-wallet, dan QRIS dari admin
$setting=[];
foreach ($db->show("pengaturan") as $s) {
  $setting[$s['kunci']]=$s['nilai'];
}
$bank=[];
if(!empty($setting['bank_1_rekening'])){ $bank[]=$setting['bank_1_nama']." - ".$setting['bank_1_rekening']." a.n. ".$setting['bank_1_atas_nama']; }
if(!empty($setting['bank_2_rekening'])){ $bank[]=$setting['bank_2_nama']." - ".$setting['bank_2_rekening']." a.n. ".$setting['bank_2_atas_nama']; }
$wallet=[];
if(!empty($setting['ewallet_dana'])){ $wallet['DANA']=$setting['ewallet_dana']; }
if(!empty($setting['ewallet_ovo'])){ $wallet['OVO']=$setting['ewallet_ovo']; }
if(!empty($setting['ewallet_gopay'])){ $wallet['GoPay']=$setting['ewallet_gopay']; }
if(!empty($setting['ewallet_shopeepay'])){ $wallet['ShopeePay']=$setting['ewallet_shopeepay']; }
$qris=$setting['qris_gambar'];

if(isset($_POST['ckirim'])){
  $tmetode=$_POST['tmetode'];
  $ttgl=$_POST['ttgl'];
  $tref=$_POST['tref'];
  $detail="";
  if($tmetode=="Transfer Bank"){ $detail=$_POST['tbank']; }
  if($tmetode=="E-Wallet"){ $detail=$_POST['twallet']; }

  if($tmetode!="Transfer Bank" && $tmetode!="E-Wallet" && $tmetode!="QRIS" && $tmetode!="Tunai"){
    $error="Pilih metode pembayaran.";
  }elseif($tmetode=="Transfer Bank" && empty($detail)){
    $error="Rekening tujuan belum diatur pengelola.";
  }elseif($tmetode=="E-Wallet" && empty($detail)){
    $error="Nomor e-wallet belum diatur pengelola.";
  }elseif($tmetode=="QRIS" && empty($qris)){
    $error="QRIS belum dikonfigurasi pengelola. Pilih metode lain.";
  }elseif($tmetode!="Tunai" && $_FILES['tbukti']['name']==""){
    $error="Bukti pembayaran wajib diunggah.";
  }

  // upload bukti (kecuali tunai)
  $namafile="";
  if($error=="" && $tmetode!="Tunai"){
    $ext=strtolower(pathinfo($_FILES['tbukti']['name'],PATHINFO_EXTENSION));
    if($ext!="jpg" && $ext!="jpeg" && $ext!="png" && $ext!="webp" && $ext!="pdf"){
      $error="Bukti harus berformat JPG, PNG, WEBP, atau PDF.";
    }else{
      $namafile=date("YmdHis")."_".$_FILES['tbukti']['name'];
      move_uploaded_file($_FILES['tbukti']['tmp_name'],"../uploads/bukti/".$namafile);
    }
  }

  if($error==""){
    // bukti lama (kalau kirim ulang setelah ditolak) dihapus
    if(!empty($b['bukti']) && file_exists("../uploads/bukti/$b[bukti]")){
      unlink("../uploads/bukti/$b[bukti]");
    }
    // Status menjadi Menunggu Verifikasi, BUKAN Lunas. Lunas hanya diberikan admin.
    $db->save("pembayaran",[
      'metode'=>$tmetode,
      'detail_metode'=>$detail,
      'tgl_bayar'=>$ttgl,
      'no_referensi'=>$tref,
      'bukti'=>$namafile,
      'status'=>'Menunggu Verifikasi',
      'catatan_admin'=>''
    ],['id'=>$id]);
    echo "<script>alert('Pembayaran dikirim. Status: Menunggu Verifikasi admin.');window.location.assign('./?page=detail-pembayaran&id=$id');</script>";
  }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Pembayaran Tagihan</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active">Pembayaran Tagihan</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header"><h3 class="card-title">1. Pilih Metode Pembayaran</h3></div>
      <div class="card-body">
        <?php if($b['status']=="Ditolak"){ ?><div class="alert alert-danger">Pembayaran sebelumnya ditolak: <b><?=$b['catatan_admin']?></b>. Silakan kirim ulang.</div><?php } ?>
        <?php if($error!=""){ ?><div class="alert alert-danger"><?=$error?></div><?php } ?>
        <form method="post" action="#" enctype="multipart/form-data">
          <div class="mb-3">
            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="tmetode" id="m1" value="Transfer Bank" onclick="tampil()"><label class="form-check-label" for="m1">Transfer Bank</label></div>
            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="tmetode" id="m2" value="E-Wallet" onclick="tampil()"><label class="form-check-label" for="m2">E-Wallet</label></div>
            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="tmetode" id="m3" value="QRIS" onclick="tampil()"><label class="form-check-label" for="m3">QRIS</label></div>
            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="tmetode" id="m4" value="Tunai" onclick="tampil()"><label class="form-check-label" for="m4">Tunai</label></div>
          </div>

          <div class="panel mb-3" id="p-Transfer Bank" style="display:none">
            <?php if(count($bank)>0){ ?>
              <label>Rekening tujuan</label>
              <select name="tbank" class="form-select">
                <?php foreach ($bank as $x) { echo "<option>$x</option>"; } ?>
              </select>
            <?php }else{ ?><div class="alert alert-warning mb-0">Rekening belum diatur oleh pengelola.</div><?php } ?>
          </div>

          <div class="panel mb-3" id="p-E-Wallet" style="display:none">
            <?php if(count($wallet)>0){ ?>
              <label>E-wallet tujuan</label>
              <select name="twallet" class="form-select">
                <?php foreach ($wallet as $nama => $no) { echo "<option value='$nama'>$nama - $no</option>"; } ?>
              </select>
            <?php }else{ ?><div class="alert alert-warning mb-0">Nomor e-wallet belum diatur oleh pengelola.</div><?php } ?>
          </div>

          <div class="panel mb-3 text-center" id="p-QRIS" style="display:none">
            <?php if(!empty($qris)){ ?>
              <img src="../uploads/qris/<?=$qris?>" style="max-width:260px" class="img-fluid">
            <?php }else{ ?><div class="alert alert-warning">QRIS belum dikonfigurasi</div><?php } ?>
            <h4><?=rupiah($b['jumlah'])?></h4>
            <small>Scan dengan aplikasi pembayaran yang mendukung QRIS, bayar sesuai nominal, lalu unggah bukti di bawah.</small>
          </div>

          <div class="panel mb-3" id="p-Tunai" style="display:none">
            <div class="alert alert-info mb-0">Serahkan uang tunai kepada pengelola. Status menjadi <b>Lunas</b> setelah admin mengonfirmasi penerimaan uang.</div>
          </div>

          <div id="detailBayar" style="display:none">
            <h5>2. Bukti Pembayaran</h5>
            <div class="row">
              <div class="col-md-6 mb-3"><label>Tanggal bayar</label>
                <input type="date" name="ttgl" class="form-control" value="<?=date('Y-m-d')?>"></div>
              <div class="col-md-6 mb-3"><label>No. referensi (opsional)</label>
                <input type="text" name="tref" class="form-control"></div>
              <div class="col-12 mb-3"><label>Unggah bukti (JPG/PNG/WEBP/PDF)</label>
                <input type="file" name="tbukti" class="form-control"></div>
            </div>
          </div>
          <input type="submit" name="ckirim" value="Konfirmasi Pembayaran" class="btn btn-success">
          <a href="./?page=pembayaran" class="btn btn-danger">Batal</a>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Ringkasan Tagihan</h3></div>
      <div class="card-body">
        <table class="table table-borderless mb-0">
          <tr><td>Penghuni</td><td><?=$b['nama']?></td></tr>
          <tr><td>Kamar</td><td><?=$b['nomor']?></td></tr>
          <tr><td>Periode</td><td><?=bulan($b['periode'])?></td></tr>
          <tr><td>Jatuh tempo</td><td><?=tgl($b['jatuh_tempo'])?></td></tr>
          <tr><td>Total</td><td><b><?=rupiah($b['jumlah'])?></b></td></tr>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
// menampilkan panel sesuai metode yang dipilih
function tampil() {
  var r = document.querySelector('input[name=tmetode]:checked');
  var m = "";
  if (r) { m = r.value; }
  var panel = document.querySelectorAll('.panel');
  for (var i = 0; i < panel.length; i++) { panel[i].style.display = 'none'; }
  if (m != "") { document.getElementById('p-' + m).style.display = 'block'; }
  if (m == "" || m == "Tunai") {
    document.getElementById('detailBayar').style.display = 'none';
  } else {
    document.getElementById('detailBayar').style.display = 'block';
  }
}
tampil();
</script>
        </div>
      </div>
    </div>
  </div>
</main>
