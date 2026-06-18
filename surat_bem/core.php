<?php
interface AturanHakAkses {
    public function getRoleName();
    public function getQuerySurat();
}

class User implements AturanHakAkses {
       protected $id;
    protected $nama;
    protected $role;

    public function __construct($id, $nama, $role) {
        $this->id = $id;
        $this->nama = $nama;
        $this->role = $role;
    }

       public function getId() { return $this->id; }
    public function getNama() { return $this->nama; }
    public function getRoleName() { return $this->role; }

    
    public function getQuerySurat() {
        return "SELECT * FROM surat ORDER BY id DESC"; // Default untuk Admin (Lihat semua)
    }
}


class Staff extends User {
    
    public function getQuerySurat() {
        return "SELECT * FROM surat WHERE id_pengaju = " . $this->id . " ORDER BY id DESC";
    }
}

class Atasan extends User {
    private $target_status; // Encapsulation

    public function __construct($id, $nama, $role, $target_status) {
        parent::__construct($id, $nama, $role); // Memanggil constructor parent
        $this->target_status = $target_status;
    }

        public function getQuerySurat() {
        return "SELECT * FROM surat WHERE status_approval = " . $this->target_status . " ORDER BY id DESC";
    }
}


class SuratManager {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

       public function ambilSurat($parameter) {
        if (is_numeric($parameter)) {
            $sql = "SELECT * FROM surat WHERE id = $parameter";
        } else {
            $sql = $parameter;
        }
        return mysqli_query($this->conn, $sql);
    }

       public function hitungTotal($query) {
        $result = mysqli_query($this->conn, $query);
        return mysqli_num_rows($result);
    }
}
?>