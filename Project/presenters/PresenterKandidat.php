<?php
require_once __DIR__ . '/KontrakPresenter.php'; //Impor interface KontrakPresenter sebagai kontrak method wajib
require_once __DIR__ . '/../models/KontrakModel.php'; //Impor interface Model untuk komunikasi pengambilan/penyimpanan data
require_once __DIR__ . '/../views/KontrakView.php'; //Impor interface View untuk merender template HTML

class PresenterKandidat implements KontrakPresenter { //Class Presenter sebagai penghubung antara Model dan View pada modul Kandidat
    private KontrakModel $model; //Properti private menyimpan instansi Model Kandidat
    private KontrakView $view; //Properti private menyimpan instansi View Kandidat

    public function __construct(KontrakModel $model, KontrakView $view) { //Konstruktor dengan Dependency Injection untuk Model dan View
        $this->model = $model; //Mengisi atribut model dengan nilai dari parameter
        $this->view = $view; //Mengisi atribut view dengan nilai dari parameter
    }

    private function buildRowHtml(int $no, Kandidat $kandidat): string { //Helper untuk menyusun satu baris HTML <tr> dari objek Kandidat
        $id = (int)$kandidat->getId(); //Ambil ID unik kandidat sebagai integer
        $nama = htmlspecialchars($kandidat->getNama()); //Amankan teks nama kandidat dari karakter HTML berbahaya (anti-XSS)
        $posisi = htmlspecialchars($kandidat->getPosisi()); //Amankan teks posisi dilamar dari karakter HTML berbahaya
        $domisili = htmlspecialchars($kandidat->getDomisili()); //Amankan teks kota domisili dari karakter HTML berbahaya
        $nilaiSkor = $kandidat->getSkorTes(); //Ambil nilai mentah skor tes dari entity
        $skorClass = ($nilaiSkor >= 85) ? 'badge-high' : 'badge-mid'; //Tentukan kelas badge hijau jika skor >= 85, atau kuning jika di bawahnya
        $skorTes = number_format($nilaiSkor) . ' / 100'; //Format angka skor tes dengan akhiran '/ 100'
        $pengalaman = number_format($kandidat->getPengalamanTahun()) . ' Tahun'; //Format angka pengalaman kerja dengan akhiran 'Tahun'

        //Kembalikan string elemen baris tabel <tr> lengkap dengan tombol Edit dan form Hapus
        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$nama}</strong></td>
            <td><span class='badge badge-role'>{$posisi}</span></td>
            <td>{$domisili}</td>
            <td><span class='badge {$skorClass}'>{$skorTes}</span></td>
            <td>{$pengalaman}</td>
            <td class='col-actions'>
                <a href='index.php?screen=edit&id={$id}' class='btn-act'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus data kandidat ini?')\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn-act btn-del'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanKandidat(): string { //Menyiapkan seluruh data daftar kandidat dan merendernya melalui View
        $listKandidat = $this->model->getAllKandidat(); //Minta daftar seluruh objek Kandidat dari Model
        $totalKandidat = count($listKandidat); //Hitung total jumlah data kandidat

        $rowHtml = ''; //Inisialisasi variabel penampung HTML baris tabel
        if (empty($listKandidat)) { //Cek apakah belum ada satupun data kandidat di database
            $rowHtml = '<tr><td colspan="7" style="text-align:center;color:#6b7280;padding:24px;">Belum ada data kandidat.</td></tr>'; //Tampilkan baris pesan kosong melebar 7 kolom
        }
        else { //Jika terdapat satu atau lebih data kandidat
            $nomor = 1; //Inisialisasi nomor urut baris tabel mulai dari 1
            foreach ($listKandidat as $kandidat) { //Iterasi setiap objek Kandidat dalam $listKandidat
                $rowHtml .= $this->buildRowHtml($nomor, $kandidat); //Bangun HTML baris <tr> lalu gabungkan ke $rowHtml
                $nomor++; //Naikkan nomor urut untuk baris berikutnya
            }
        }
        return $this->view->renderDaftar($rowHtml, $totalKandidat); //Kirim HTML baris tabel dan total data ke View untuk dirender ke halaman utama
    }

    public function tampilkanFormKandidat(?int $id = null): string { //Menyiapkan halaman form tambah baru (id=null) atau form edit (id terisi)
        if ($id !== null) { //Cek apakah mode saat ini adalah Edit (parameter $id dikirim)
            $kandidat = $this->model->getKandidatById($id); //Ambil detail data kandidat berdasarkan ID dari Model
            if ($kandidat == null) { //Cek jika data dengan ID tersebut tidak ditemukan di database
                header("Location: index.php"); //Arahkan kembali pengguna ke halaman daftar kandidat
                exit(); //Hentikan eksekusi skrip setelah redirect
            }

            $formData = [ //Siapkan array data prefill untuk mengisi otomatis input form edit
                'id'               => $kandidat->getId(), //Isi ID kandidat yang sedang diedit
                'nama'             => $kandidat->getNama(), //Isi nama kandidat sebelumnya
                'posisi'           => $kandidat->getPosisi(), //Isi posisi jabatan sebelumnya
                'domisili'         => $kandidat->getDomisili(), //Isi kota domisili sebelumnya
                'skorTes'          => $kandidat->getSkorTes(), //Isi nilai skor tes sebelumnya
                'pengalamanTahun'  => $kandidat->getPengalamanTahun(), //Isi lama pengalaman kerja sebelumnya
            ];
            return $this->view->renderForm("Ubah Data Kandidat", "ubah", $formData); //Render template form dalam mode "ubah"
        }
        return $this->view->renderForm("Tambah Kandidat Baru", "tambah", []); //Render template form dalam mode "tambah" dengan data kosong
    }

    public function tambahKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void { //Memproses penyimpanan data kandidat baru
        $skor = max(0, $skorTes); //Pastikan nilai skor tes minimal 0 (mencegah input angka negatif)
        $pengalaman = max(0, $pengalamanTahun); //Pastikan lama pengalaman minimal 0 tahun

        $this->model->addKandidat($nama, $posisi, $domisili, $skor, $pengalaman); //Perintahkan Model menyimpan data kandidat baru ke database

        header("Location: index.php"); //Redirect pengguna kembali ke halaman daftar kandidat setelah simpan
        exit(); //Hentikan eksekusi skrip setelah redirect
    }

    public function ubahKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void { //Memproses pembaruan data kandidat yang diedit
        $skor = max(0, $skorTes); //Pastikan nilai skor tes minimal 0 (mencegah input angka negatif)
        $pengalaman = max(0, $pengalamanTahun); //Pastikan lama pengalaman minimal 0 tahun

        $this->model->updateKandidat($id, $nama, $posisi, $domisili, $skor, $pengalaman); //Perintahkan Model memperbarui baris data di database berdasarkan ID

        header("Location: index.php"); //Redirect pengguna kembali ke halaman daftar kandidat setelah update
        exit(); //Hentikan eksekusi skrip setelah redirect
    }

    public function hapusKandidat(int $id): void { //Memproses penghapusan data kandidat
        $this->model->deleteKandidat($id); //Perintahkan Model menghapus baris data kandidat dari database berdasarkan ID

        header("Location: index.php"); //Redirect pengguna kembali ke halaman daftar kandidat setelah hapus
        exit(); //Hentikan eksekusi skrip setelah redirect
    }
}
?>