<?php

require_once 'models/DB.php';

$page = $_GET['page'] ?? 'kandidat';

if ($page === 'lowongan') {
    require_once 'models/Lowongan.php';
    require_once 'models/KontrakModelLowongan.php';
    require_once 'models/TabelLowongan.php';
    require_once 'views/KontrakViewLowongan.php';
    require_once 'views/ViewLowongan.php';
    require_once 'presenters/KontrakPresenterLowongan.php';
    require_once 'presenters/PresenterLowongan.php';

    $modelLowongan = new TabelLowongan();
    $viewLowongan = new ViewLowongan();
    $presenterLowongan = new PresenterLowongan($modelLowongan, $viewLowongan);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'tambah') {
            $presenterLowongan->tambahLowongan(
                trim($_POST['judul_posisi'] ?? ''),
                trim($_POST['departemen'] ?? ''),
                trim($_POST['lokasi'] ?? ''),
                (int)($_POST['kuota'] ?? 1),
                trim($_POST['status'] ?? 'Dibuka')
            );
        } elseif ($action === 'ubah') {
            $presenterLowongan->ubahLowongan(
                (int)($_POST['id'] ?? 0),
                trim($_POST['judul_posisi'] ?? ''),
                trim($_POST['departemen'] ?? ''),
                trim($_POST['lokasi'] ?? ''),
                (int)($_POST['kuota'] ?? 1),
                trim($_POST['status'] ?? 'Dibuka')
            );
        } elseif ($action === 'hapus') {
            $presenterLowongan->hapusLowongan((int)($_POST['id'] ?? 0));
        }
    }

    $screen = $_GET['screen'] ?? '';
    if ($screen === 'tambah') {
        echo $presenterLowongan->tampilkanFormLowongan();
    } elseif ($screen === 'ubah' && isset($_GET['id'])) {
        echo $presenterLowongan->tampilkanFormLowongan((int)$_GET['id']);
    } else {
        echo $presenterLowongan->tampilkanLowongan();
    }
} else {
    require_once 'models/Kandidat.php';
    require_once 'models/KontrakModel.php';
    require_once 'models/TabelKandidat.php';
    require_once 'views/KontrakView.php';
    require_once 'views/ViewKandidat.php';
    require_once 'presenters/KontrakPresenter.php';
    require_once 'presenters/PresenterKandidat.php';

    $modelKandidat = new TabelKandidat();
    $viewKandidat = new ViewKandidat();
    $presenterKandidat = new PresenterKandidat($modelKandidat, $viewKandidat);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'tambah') {
            $presenterKandidat->tambahKandidat(
                trim($_POST['nama'] ?? ''),
                trim($_POST['posisi'] ?? ''),
                trim($_POST['domisili'] ?? ''),
                (int)($_POST['skorTes'] ?? 0),
                (int)($_POST['pengalamanTahun'] ?? 0)
            );
        } elseif ($action === 'ubah') {
            $presenterKandidat->ubahKandidat(
                (int)($_POST['id'] ?? 0),
                trim($_POST['nama'] ?? ''),
                trim($_POST['posisi'] ?? ''),
                trim($_POST['domisili'] ?? ''),
                (int)($_POST['skorTes'] ?? 0),
                (int)($_POST['pengalamanTahun'] ?? 0)
            );
        } elseif ($action === 'hapus') {
            $presenterKandidat->hapusKandidat((int)($_POST['id'] ?? 0));
        }
    }

    $screen = $_GET['screen'] ?? '';
    if ($screen === 'tambah') {
        echo $presenterKandidat->tampilkanFormKandidat();
    } elseif ($screen === 'ubah' && isset($_GET['id'])) {
        echo $presenterKandidat->tampilkanFormKandidat((int)$_GET['id']);
    } else {
        echo $presenterKandidat->tampilkanKandidat();
    }
}