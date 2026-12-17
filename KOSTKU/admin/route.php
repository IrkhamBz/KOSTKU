<?php
$p=$_GET['page'];

switch ($p) {
	case 'kamar': require_once 'kamar.php'; break;
	case 'tambah-kamar':
	case 'edit-kamar': require_once 'form-kamar.php'; break;
	case 'hapus-kamar': require_once 'del-kamar.php'; break;

	case 'penghuni': require_once 'penghuni.php'; break;
	case 'tambah-penghuni':
	case 'edit-penghuni': require_once 'form-penghuni.php'; break;
	case 'hapus-penghuni': require_once 'del-penghuni.php'; break;

	case 'pembayaran': require_once 'pembayaran.php'; break;
	case 'tambah-pembayaran': require_once 'form-pembayaran.php'; break;
	case 'detail-pembayaran': require_once 'detail-pembayaran.php'; break;
	case 'hapus-pembayaran': require_once 'del-pembayaran.php'; break;

	case 'aduan': require_once 'aduan.php'; break;
	case 'detail-aduan': require_once 'detail-aduan.php'; break;
	case 'hapus-aduan': require_once 'del-aduan.php'; break;

	case 'laporan': require_once 'laporan.php'; break;
	case 'pengaturan': require_once 'pengaturan.php'; break;
	case 'profil': require_once '../profil.php'; break;

	default:
		require_once 'dashboard.php';
		break;
}
