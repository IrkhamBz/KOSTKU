<?php

// Hanya tagihan yang masih Belum Bayar yang boleh dihapus (riwayat transaksi tidak boleh rusak)
$id=$_GET['id'];

if(!empty($id)){
  $b=$db->get("pembayaran",['id'=>$id]);
  if($b['status']!="Belum Bayar"){
    echo "<script>alert('Hanya tagihan Belum Bayar yang bisa dihapus.');window.location.assign('./?page=pembayaran');</script>";
  }else{
    $db->del("pembayaran",['id'=>$id]);
    echo "<script>window.location.assign('./?page=pembayaran');</script>";
  }
}

?>
