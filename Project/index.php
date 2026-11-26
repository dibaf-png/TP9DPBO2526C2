<?php

require_once __DIR__ . '/models/TabelKandidat.php'; //Impor class Model untuk tabel kandidat
require_once __DIR__ . '/views/ViewKandidat.php'; //Impor class View untuk halaman modul kandidat
require_once __DIR__ . '/presenters/PresenterKandidat.php'; //Impor class Presenter untuk logika bisnis kandidat

require_once __DIR__ . '/models/TabelBackgroundCheck.php'; //Impor class Model untuk tabel background_check
require_once __DIR__ . '/views/ViewBgCheck.php'; //Impor class View untuk halaman modul background check
require_once __DIR__ . '/presenters/PresenterBgCheck.php'; //Impor class Presenter untuk logika bisnis background check

$modul = $_GET['modul'] ?? 'kandidat'; //Ambil parameter modul aktif dari URL (default 'kandidat')

if ($modul === 'kandidat') { //Cek apakah user membuka modul utama Data Kandidat
    $model = new TabelKandidat('localhost', 'db_mvp_', 'root', ''); //Buat objek Model database tabel kandidat
    $view = new ViewKandidat(); //Buat objek View pasif untuk merender template kandidat
    $presenter = new PresenterKandidat($model, $view); //Hubungkan Model dan View ke dalam PresenterKandidat

    if ($_SERVER['REQUEST_METHOD'] === 'POST') { //Cek apakah request yang masuk berupa pengiriman form (POST)
        if (isset($_POST['action'])) { //Pastikan input 'action' tersedia di data POST
            if ($_POST['action'] === 'tambah') { //Jika aksi adalah menambah data kandidat baru
                $presenter->tambahKandidat( //Panggil method tambahKandidat pada Presenter
                    trim($_POST['nama'] ?? ''), //Ambil nama kandidat dan hapus spasi tepi
                    trim($_POST['posisi'] ?? ''), //Ambil posisi dilamar dan hapus spasi tepi
                    trim($_POST['domisili'] ?? ''), //Ambil domisili kandidat dan hapus spasi tepi
                    (int)($_POST['skorTes'] ?? 0), //Ambil skor tes dan ubah ke integer
                    (int)($_POST['pengalamanTahun'] ?? 0) //Ambil tahun pengalaman dan ubah ke integer
                );
            } 
            elseif ($_POST['action'] === 'ubah') { //Jika aksi adalah memperbarui data kandidat lama
                $id = (int)($_POST['id'] ?? 0); //Ambil ID kandidat yang sedang diedit
                $presenter->ubahKandidat( //Panggil method ubahKandidat pada Presenter
                    $id, //Kirim ID kandidat yang akan diperbarui
                    trim($_POST['nama'] ?? ''), //Ambil nama kandidat baru dan hapus spasi tepi
                    trim($_POST['posisi'] ?? ''), //Ambil posisi dilamar baru dan hapus spasi tepi
                    trim($_POST['domisili'] ?? ''), //Ambil domisili baru dan hapus spasi tepi
                    (int)($_POST['skorTes'] ?? 0), //Ambil skor tes baru dan ubah ke integer
                    (int)($_POST['pengalamanTahun'] ?? 0) //Ambil tahun pengalaman baru dan ubah ke integer
                );
            } 
            elseif ($_POST['action'] === 'hapus') { //Jika aksi adalah menghapus data kandidat
                $presenter->hapusKandidat((int)($_POST['id'] ?? 0)); //Panggil method hapusKandidat berdasarkan ID yang dikirim
            }
        }
        header("Location: index.php?modul=kandidat"); //Arahkan ulang (redirect) ke halaman utama daftar kandidat
        exit(); //Hentikan eksekusi skrip setelah redirect dikirim
    } 
    else { //Jika request berupa akses halaman biasa (GET)
        $screen = $_GET['screen'] ?? 'list'; //Tentukan tampilan layar yang diminta (default 'list')
        if ($screen === 'add') { //Jika user membuka halaman tambah kandidat baru
            echo $presenter->tampilkanFormKandidat(); //Render dan tampilkan form kosong kandidat
        } elseif ($screen === 'edit' && isset($_GET['id'])) { //Jika user membuka halaman edit dengan parameter ID
            echo $presenter->tampilkanFormKandidat((int)$_GET['id']); //Render dan tampilkan form berisi data lama sesuai ID
        } else { //Jika layar berupa 'list' atau nilai lainnya
            echo $presenter->tampilkanKandidat(); //Render dan tampilkan halaman tabel daftar kandidat
        }
    }
} 
else { //Cabang alternatif jika user membuka modul Background Check (?modul=bgcheck)
    $model = new TabelBackgroundCheck('localhost', 'db_mvp_', 'root', ''); //Buat objek Model database tabel background_check
    $view = new ViewBgCheck(); //Buat objek View pasif untuk merender template background check
    $presenter = new PresenterBgCheck($model, $view); //Hubungkan Model dan View ke dalam PresenterBgCheck

    if ($_SERVER['REQUEST_METHOD'] === 'POST') { //Cek apakah request yang masuk berupa pengiriman form (POST)
        if (isset($_POST['action'])) { //Pastikan input 'action' tersedia di data POST
            if ($_POST['action'] === 'tambah') { //Jika aksi adalah menambah data verifikasi baru
                $presenter->tambahBgCheck( //Panggil method tambahBgCheck pada Presenter
                    (int)($_POST['id_kandidat'] ?? 0), //Ambil ID kandidat rujukan dan ubah ke integer
                    trim($_POST['jenisVerifikasi'] ?? 'Riwayat Kerja'), //Ambil jenis verifikasi dan hapus spasi tepi
                    trim($_POST['instansiKontak'] ?? ''), //Ambil nama instansi/kontak dan hapus spasi tepi
                    trim($_POST['tanggalPengecekan'] ?? date('Y-m-d')), //Ambil tanggal pengecekan (default hari ini)
                    trim($_POST['hasilVerifikasi'] ?? 'Dalam Proses') //Ambil status hasil verifikasi (default 'Dalam Proses')
                );
            } 
            elseif ($_POST['action'] === 'ubah') { //Jika aksi adalah memperbarui data verifikasi lama
                $id = (int)($_POST['id'] ?? 0); //Ambil ID record background check yang diedit
                $presenter->ubahBgCheck( //Panggil method ubahBgCheck pada Presenter
                    $id, //Kirim ID record yang akan diperbarui
                    (int)($_POST['id_kandidat'] ?? 0), //Ambil ID kandidat rujukan dan ubah ke integer
                    trim($_POST['jenisVerifikasi'] ?? 'Riwayat Kerja'), //Ambil jenis verifikasi baru dan hapus spasi tepi
                    trim($_POST['instansiKontak'] ?? ''), //Ambil nama instansi/kontak baru dan hapus spasi tepi
                    trim($_POST['tanggalPengecekan'] ?? date('Y-m-d')), //Ambil tanggal pengecekan baru
                    trim($_POST['hasilVerifikasi'] ?? 'Dalam Proses') //Ambil status hasil verifikasi baru
                );
            } 
            elseif ($_POST['action'] === 'hapus') { //Jika aksi adalah menghapus data verifikasi
                $presenter->hapusBgCheck((int)($_POST['id'] ?? 0)); //Panggil method hapusBgCheck berdasarkan ID yang dikirim
            }
        }
        header("Location: index.php?modul=bgcheck"); //Arahkan ulang (redirect) ke halaman daftar background check
        exit(); //Hentikan eksekusi skrip agar tidak lanjut merender HTML

    } 
    else { //Jika request berupa akses halaman biasa (GET)
        $screen = $_GET['screen'] ?? 'list'; //Tentukan tampilan layar yang diminta (default 'list')
        if ($screen === 'add') { //Jika user membuka halaman tambah data baru
            echo $presenter->tampilkanFormBgCheck(); //Render dan tampilkan form kosong background check
        } 
        elseif ($screen === 'edit' && isset($_GET['id'])) { //Jika user membuka halaman edit dengan parameter ID
            echo $presenter->tampilkanFormBgCheck((int)$_GET['id']); //Render dan tampilkan form berisi data lama sesuai ID
        } 
        else { //Jika layar berupa 'list' atau nilai lainnya
            echo $presenter->tampilkanBgCheck(); //Render dan tampilkan halaman tabel daftar background check
        }
    }
}
?>