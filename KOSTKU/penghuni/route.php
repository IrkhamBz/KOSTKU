<?php
$p=$_GET['page'];

// data penghuni yang sedang login beserta kamarnya (dipakai di banyak halaman)
$d=$db->sql("select h.*, k.nomor, k.tipe, k.harga, k.fasilitas from penghuni h join kamar k on k.id=h.kamar_id where h.user_id='$_SESSION[uid]' order by h.id desc limit 1");
$me=$d[0];

switch ($p) {
	case 'pembayaran': require_once 'pembayaran.php'; break;
	case 'detail-pembayaran': require_once 'detail-pembayaran.php'; break;
	case 'bayar-pembayaran': require_once 'bayar-pembayaran.php'; break;

	case 'aduan': require_once 'aduan.php'; break;
	case 'tambah-aduan': require_once 'form-aduan.php'; break;
	case 'detail-aduan': require_once 'detail-aduan.php'; break;
	case 'hapus-aduan': require_once 'del-aduan.php'; break;

	case 'profil': require_once '../profil.php'; break;

	default:
		require_once 'dashboard.php';
		break;
}
