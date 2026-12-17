<?php

$id=$_GET['id'];

if(!empty($id)){
  $d1=$db->get("aduan",['id'=>$id]);
  if(!empty($d1['foto']) && file_exists("../uploads/aduan/$d1[foto]")){
    unlink("../uploads/aduan/$d1[foto]");
  }
  $db->del("aduan",['id'=>$id]);
  echo "<script>window.location.assign('./?page=aduan');</script>";
}

?>
