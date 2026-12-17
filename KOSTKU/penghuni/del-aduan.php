<?php

// Penghuni hanya boleh menghapus aduan miliknya sendiri yang masih berstatus Diajukan
$id=$_GET['id'];

if(!empty($id)){
  $d1=$db->get("aduan",['id'=>$id,'user_id'=>$_SESSION['uid']]);
  if(empty($d1) || $d1['status']!="Diajukan"){
    echo "<script>alert('Aduan tidak dapat dihapus.');window.location.assign('./?page=aduan');</script>";
  }else{
    if(!empty($d1['foto']) && file_exists("../uploads/aduan/$d1[foto]")){
      unlink("../uploads/aduan/$d1[foto]");
    }
    $db->del("aduan",['id'=>$id]);
    echo "<script>window.location.assign('./?page=aduan');</script>";
  }
}

?>
