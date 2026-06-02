<?php
class Koneksi_db
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    
    private $db   = "db_modul11"; 
    
    private $con  = false;
    private $myconn;

    public function connect()
    {
        if(!$this->con) {
        
            $this->myconn = new mysqli($this->host, $this->user, $this->pass, $this->db);
            
            if($this->myconn->connect_error) {
                $this->con = false;
                return false;
            } else {
                $this->con = true;
                return true;
            }
        } else {
            return true;
        }
    }

    public function disconnect()
    {
        if($this->con) {
            if($this->myconn->close()) {
                $this->con = false;
                return true;
            } else {
                return false;
            }
        }
    }
    
    public function getConnection() {
        return $this->myconn;
    }
}

$db = new Koneksi_db();
echo "<h3>Hasil Koneksi_db.php</h3>";
if($db->connect()) {
    echo "Status: Berhasil terhubung ke database db_modul11! 😎<br>";
    $db->disconnect();
} else {
    echo "Status: Gagal terhubung ke database. Cek apakah database 'db_modul11' sudah ada di phpMyAdmin.<br>";
}
?>