<?php

// Penghuni tidak dihapus, hanya dinonaktifkan supaya riwayat pembayaran dan aduan tetap ada.
$id=$_GET['id'];

if(!empty($id)){
  $h=$db->get("penghuni",['id'=>$id]);
  $db->save("penghuni",['status'=>'Tidak Aktif'],['id'=>$id]);
  sinkron_kamar($h['kamar_id']);
  echo "<script>window.location.assign('./?page=penghuni');</script>";
}

?>
