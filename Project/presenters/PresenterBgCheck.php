<?php

require_once __DIR__ . '/KontrakPresenterBgCheck.php'; //Impor interface KontrakPresenterBgCheck sebagai kontrak method wajib
require_once __DIR__ . '/../models/KontrakModelBgCheck.php'; //Impor interface Model untuk komunikasi pengambilan/penyimpanan data
require_once __DIR__ . '/../views/KontrakView.php'; //Impor interface View untuk merender template HTML

class PresenterBgCheck implements KontrakPresenterBgCheck { //Class Presenter penghubung antara Model dan View pada modul Background Check
    private KontrakModelBgCheck $model; //Properti private menyimpan instansi Model Background Check
    private KontrakView $view; //Properti private menyimpan instansi View Background Check

    public function __construct(KontrakModelBgCheck $model, KontrakView $view) { //Konstruktor dengan Dependency Injection untuk Model dan View
        $this->model = $model; //Mengisi atribut model dengan nilai dari parameter
        $this->view = $view; //Mengisi atribut view dengan nilai dari parameter
    }

    private function buildRowHtml(int $no, BackgroundCheck $bg): string { //Helper untuk menyusun satu baris HTML <tr> dari objek BackgroundCheck
        $id = (int)$bg->getId(); //Ambil ID unik verifikasi sebagai integer
        $namaKandidat = htmlspecialchars($bg->getNamaKandidat()); //Amankan teks nama kandidat dari karakter HTML berbahaya (anti-XSS)
        $posisiKandidat = htmlspecialchars($bg->getPosisiKandidat()); //Amankan teks posisi kandidat dari karakter HTML berbahaya
        $jenis = htmlspecialchars($bg->getJenisVerifikasi()); //Amankan teks kategori jenis verifikasi
        $instansi = htmlspecialchars($bg->getInstansiKontak()); //Amankan teks nama instansi atau kontak narasumber
        $tanggal = date('d M Y', strtotime($bg->getTanggalPengecekan())); //Ubah format tanggal YYYY-MM-DD menjadi format bacaan (misal: 26 Nov 2026)
        $hasilRaw = $bg->getHasilVerifikasi(); //Ambil status mentah hasil verifikasi dari entity

        if ($hasilRaw === 'Terverifikasi') { //Cek jika status verifikasi dinyatakan Terverifikasi
            $badgeClass = 'badge-verified'; //Gunakan kelas CSS badge hijau untuk status terverifikasi
            $badgeLabel = '✔ Terverifikasi'; //Set label teks dengan ikon centang
        } 
        elseif ($hasilRaw === 'Bermasalah') { //Cek jika status verifikasi dinyatakan Bermasalah
            $badgeClass = 'badge-issue'; //Gunakan kelas CSS badge merah untuk status bermasalah
            $badgeLabel = '⚠ Bermasalah'; //Set label teks dengan ikon peringatan
        }
        else { //Kondisi default jika status masih Dalam Proses
            $badgeClass = 'badge-process'; //Gunakan kelas CSS badge kuning/netral untuk status proses
            $badgeLabel = '⏳ Dalam Proses'; //Set label teks dengan ikon jam pasir
        } 

        //Kembalikan string elemen baris tabel <tr> lengkap dengan tombol Edit dan form Hapus
        return "<tr>
            <td class='col-id'>{$no}</td>
            <td>
                <strong>{$namaKandidat}</strong><br>
                <small style='color:#64748b;'>{$posisiKandidat}</small>
            </td>
            <td><span class='badge badge-type'>{$jenis}</span></td>
            <td>{$instansi}</td>
            <td style='white-space:nowrap;'>{$tanggal}</td>
            <td><span class='badge {$badgeClass}'>{$badgeLabel}</span></td>
            <td class='col-actions'>
                <a href='index.php?modul=bgcheck&screen=edit&id={$id}' class='btn-act'>Edit</a>
                <form method='post' action='index.php?modul=bgcheck' style='display:inline;' onsubmit=\"return confirm('Hapus catatan verifikasi ini?')\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn-act btn-del'>Hapus</button>
                </form>
            </td>
        </tr>"; 
    } 

    private function buildKandidatOptionsHtml(?int $selectedId = null): string { //Helper untuk membuat tag <option> dropdown kandidat pada form
        $kandidatList = $this->model->getDaftarKandidatOpsi(); //Ambil daftar kandidat (id, nama, posisi) dari Model
        $optionsHtml = ''; //Inisialisasi string penampung tag <option>

        foreach ($kandidatList as $k) { //Iterasi setiap data kandidat dari hasil query
            $kId = (int)$k['id']; //Konversi ID kandidat ke integer
            $kNama = htmlspecialchars($k['nama']); //Amankan nama kandidat dari karakter HTML
            $kPosisi = htmlspecialchars($k['posisi']); //Amankan posisi kandidat dari karakter HTML
            $selected = ($selectedId !== null && $kId === $selectedId) ? 'selected' : ''; //Tandai 'selected' jika ID kandidat cocok dengan data yang sedang diedit
            $optionsHtml .= "<option value='{$kId}' {$selected}>{$kNama} — ({$kPosisi})</option>"; //Rangkai tag <option> dengan format Nama — (Posisi)
        } 

        return $optionsHtml; //Kembalikan kumpulan tag <option> siap pakai ke form
    } 

    public function tampilkanBgCheck(): string { //Menyiapkan seluruh data daftar background check dan merendernya melalui View
        $listBg = $this->model->getAllBgCheck(); //Minta daftar seluruh objek BackgroundCheck dari Model
        $totalBg = count($listBg); //Hitung total jumlah catatan background check

        $rowHtml = ''; //Inisialisasi variabel penampung HTML baris tabel
        if (empty($listBg)) { //Cek apakah belum ada satupun data background check di database
            $rowHtml = '<tr><td colspan="7" style="text-align:center;color:#64748b;padding:28px;">Belum ada data riwayat background check.</td></tr>'; //Tampilkan baris pesan kosong melebar 7 kolom
        } 
        else { //Jika terdapat satu atau lebih data background check
            $nomor = 1; //Inisialisasi nomor urut baris tabel mulai dari 1
            foreach ($listBg as $bg) { //Iterasi setiap objek BackgroundCheck dalam $listBg
                $rowHtml .= $this->buildRowHtml($nomor, $bg); //Bangun HTML baris <tr> lalu gabungkan ke $rowHtml
                $nomor++; //Naikkan nomor urut untuk baris berikutnya
            } 
        } 
        return $this->view->renderDaftar($rowHtml, $totalBg); //Kirim HTML baris tabel dan total data ke View untuk dirender ke halaman utama
    } 

    public function tampilkanFormBgCheck(?int $id = null): string { //Menyiapkan halaman form tambah baru (id=null) atau form edit (id terisi)
        if ($id !== null) { //Cek apakah mode saat ini adalah Edit (parameter $id dikirim)
            $bg = $this->model->getBgCheckById($id); //Ambil detail data background check berdasarkan ID dari Model
            if ($bg === null) { //Cek jika data dengan ID tersebut tidak ditemukan di database
                header("Location: index.php?modul=bgcheck"); //Arahkan kembali pengguna ke halaman daftar background check
                exit(); //Hentikan eksekusi skrip setelah redirect
            } 

            $formData =[ //Siapkan array data prefill untuk mengisi otomatis input form edit
                'id'                => $bg->getId(), //Isi ID verifikasi yang sedang diedit
                'kandidatOptions'   => $this->buildKandidatOptionsHtml($bg->getIdKandidat()), //Bangun opsi dropdown kandidat dengan pilihan lama terseleksi
                'jenisVerifikasi'   => $bg->getJenisVerifikasi(), //Isi kategori verifikasi sebelumnya
                'instansiKontak'    => $bg->getInstansiKontak(), //Isi teks instansi/kontak sebelumnya
                'tanggalPengecekan' => $bg->getTanggalPengecekan(), //Isi tanggal pengecekan sebelumnya
                'hasilVerifikasi'   => $bg->getHasilVerifikasi(), //Isi status hasil verifikasi sebelumnya
            ];
            return $this->view->renderForm("Ubah Data Background Check", "ubah", $formData); //Render template form dalam mode "ubah"
        }

        $formData = [ //Siapkan array data awal untuk form tambah data baru
            'kandidatOptions'   => $this->buildKandidatOptionsHtml(), //Bangun opsi dropdown kandidat tanpa pilihan awal
            'tanggalPengecekan' => date('Y-m-d'), //Isi default tanggal pengecekan dengan tanggal hari ini
        ]; 
        return $this->view->renderForm("Tambah Catatan Background Check", "tambah", $formData); //Render template form dalam mode "tambah"
    } 

    public function tambahBgCheck(int $idKandidat, string $jenisVerifikasi, string $instansiKontak, string $tanggalPengecekan, string $hasilVerifikasi): void { //Memproses penyimpanan data background check baru
        $this->model->addBgCheck($idKandidat, $jenisVerifikasi, $instansiKontak, $tanggalPengecekan, $hasilVerifikasi); //Perintahkan Model menyimpan data baru ke database
        header("Location: index.php?modul=bgcheck"); //Redirect pengguna kembali ke halaman daftar background check setelah simpan
        exit(); //Hentikan eksekusi skrip setelah redirect
    } 

    public function ubahBgCheck(int $id, int $idKandidat, string $jenisVerifikasi, string $instansiKontak, string $tanggalPengecekan, string $hasilVerifikasi): void { //Memproses pembaruan data background check yang diedit
        $this->model->updateBgCheck($id, $idKandidat, $jenisVerifikasi, $instansiKontak, $tanggalPengecekan, $hasilVerifikasi); //Perintahkan Model memperbarui baris data di database berdasarkan ID
        header("Location: index.php?modul=bgcheck"); //Redirect pengguna kembali ke halaman daftar background check setelah update
        exit(); //Hentikan eksekusi skrip setelah redirect
    } 

    public function hapusBgCheck(int $id): void { //Memproses penghapusan data background check
        $this->model->deleteBgCheck($id); //Perintahkan Model menghapus baris data dari database berdasarkan ID
        header("Location: index.php?modul=bgcheck"); //Redirect pengguna kembali ke halaman daftar background check setelah hapus
        exit(); //Hentikan eksekusi skrip setelah redirect
    } 
} 
?> 