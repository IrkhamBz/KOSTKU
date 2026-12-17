<?php

$id=$_GET['id'];

if(!empty($id)){
  $aktif=$db->countWhere("penghuni",['kamar_id'=>$id,'status'=>'Aktif']);
  $riwayat=$db->countWhere("penghuni",['kamar_id'=>$id]);

  if($aktif>0){
    echo "<script>alert('Kamar masih ditempati penghuni aktif, tidak bisa dihapus.');window.location.assign('./?page=kamar');</script>";
  }elseif($riwayat>0){
    echo "<script>alert('Kamar punya riwayat penghuni sehingga tidak dihapus. Ubah statusnya menjadi Perbaikan jika tidak dipakai.');window.location.assign('./?page=kamar');</script>";
  }else{
    $d1=$db->get("kamar",['id'=>$id]);
    if(!empty($d1['foto']) && file_exists("../uploads/kamar/$d1[foto]")){
      unlink("../uploads/kamar/$d1[foto]");
    }
    $db->del("kamar",['id'=>$id]);
    echo "<script>window.location.assign('./?page=kamar');</script>";
  }
}

?>
