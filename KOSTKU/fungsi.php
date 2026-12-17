<?php
// Fungsi bantu sederhana (format tampilan + status kamar)

function rupiah($n){
  return "Rp ".number_format((int)$n,0,',','.');
}

function tgl($d){
  if(empty($d)){ return "-"; }
  return date("d/m/Y",strtotime($d));
}

function bulan($p){
  $nama=['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
  return $nama[substr($p,5,2)]." ".substr($p,0,4);
}

// label warna untuk status
function badge($s){
  $warna='secondary';
  if($s=='Kosong' || $s=='Aktif' || $s=='Lunas' || $s=='Selesai'){ $warna='success'; }
  if($s=='Terisi'){ $warna='primary'; }
  if($s=='Perbaikan' || $s=='Menunggu Verifikasi' || $s=='Diproses'){ $warna='warning'; }
  if($s=='Belum Bayar'){ $warna='danger'; }
  if($s=='Ditolak'){ $warna='dark'; }
  if($s=='Diajukan'){ $warna='info'; }
  return "<span class='badge text-bg-$warna'>$s</span>";
}

// status kamar mengikuti penghuni aktif: ada penghuni aktif = Terisi, tidak ada = Kosong
function sinkron_kamar($id){
  global $db;
  $kamar=$db->get("kamar",['id'=>$id]);
  if(!empty($kamar)){
    $jml=$db->countWhere("penghuni",['kamar_id'=>$id,'status'=>'Aktif']);
    if($jml>0){
      $status="Terisi";
    }elseif($kamar['status']=="Perbaikan"){
      $status="Perbaikan";
    }else{
      $status="Kosong";
    }
    $db->save("kamar",['status'=>$status],['id'=>$id]);
  }
}
?>
