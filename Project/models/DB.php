<?php
class DB { //Class digunakan untuk koneksi dan eksekusi query database
    private string $host = "localhost"; //Alamat server database (default localhost)
    private string $db_name = "db_mvp_"; //Nama database yang digunakan
    private string $username = "root"; //Nama Username untuk login ke database
    private string $password = ""; // Password database (default kosong)
    private ?PDO $conn = null; //Menyimpan objek koneksi PDO aktif
    private ?PDOStatement $result = null; //Menyimpan hasil statement query terakhir yang dijalankan

    public function __construct(string $host = "localhost", string $db_name = "db_mvp_", string $username = "root", string $password = ""){ //Konstruktor yang digunakan untuk mengatur konfigurasi dan langsung membuka koneksi
        $this->host = $host; ////Mengisi atribut host dengan nilai dari parameter
        $this->db_name = $db_name; //Mengisi atribut nama database dengan nilai dari parameter
        $this->username = $username; //Mengisi atribut username dengan nilai dari parameter
        $this->password = $password; //Mengisi atribut password dengan nilai dari parameter
        $this->conn = $this->connect(); //Memanggil fungsi connect() dan simpan hasilnya ke $conn
    }

    public function connect(): PDO { //Method untuk membuat koneksi ke MySQL menggunakan PDO
        try { //Mulai blok percobaan koneksi (menangkap error jika gagal)
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4"; //String alamat koneksi DSN dengan encoding utf8mb4
            $options = [ //Array opsi konfigurasi keamanan dan perilaku PDO
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, //Lempar exception jika terjadi error SQL
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, //Ambil hasil query dalam bentuk array asosiatif
                PDO::ATTR_EMULATE_PREPARES => false, //Gunakan native prepared statement asli dari MySQL (lebih aman)
            ]; 
            return new PDO($dsn, $this->username, $this->password, $options); //Buat dan kembalikan objek koneksi PDO baru
        }
        catch (PDOException $e) { //Tangkap error jika koneksi database gagal
            throw new RuntimeException("Koneksi Database Gagal: " . $e->getMessage(), 0, $e); //Hentikan proses dan tampilkan pesan error koneksi
        } 
    } 

    public function executeQuery(string $query, array $params = []): PDOStatement { //Method untuk menyiapkan dan mengeksekusi query SQL beserta parameternya
        if ($this->conn === null) { //Cek apakah koneksi database tersedia
            throw new RuntimeException("Tidak ada koneksi database aktif."); //Lempar error jika koneksi belum terbuka
        } 
        try { //Mulai blok percobaan eksekusi query
            $stmt = $this->conn->prepare($query); //Siapkan query SQL (prepared statement untuk mencegah SQL injection)
            $stmt->execute($params); //Jalankan query dengan nilai parameter yang dikirim
            $this->result = $stmt; //Simpan hasil statement ke properti $result
            return $stmt; //Kembalikan objek PDOStatement
        }
        catch (PDOException $e) { //Menangkap error jika sintaks atau eksekusi query bermasalah
            throw new RuntimeException("Query Gagal: " . $e->getMessage(), 0, $e); //Hentikan proses dan tampilkan pesan error query
        } 
    }

    public function getAllResult(): array { //Method untuk mengambil seluruh baris data dari hasil query terakhir
        if ($this->result === null) { //Cek apakah sudah ada query yang dijalankan
            return []; //Kembalikan array kosong jika belum ada hasil
        } 
        return $this->result->fetchAll(PDO::FETCH_ASSOC); //Ambil dan kembalikan semua baris data sebagai array asosiatif
    } 

    public function close(): void { //Method untuk menutup dan membersihkan koneksi database
        $this->result = null; //Kosongkan properti hasil statement
        $this->conn = null; //Putuskan referensi objek koneksi PDO
    }
}
?>
