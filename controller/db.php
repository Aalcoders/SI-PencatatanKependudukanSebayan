<?php
class Database {
    private $host;
    private $db;
    private $user;
    private $pass;
    public $connection;
    
    public function __construct() {
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->db   = getenv('DB_NAME') ?: 'penduduk_sebayan';
        $this->user = getenv('DB_USER') ?: 'root';
        $this->pass = getenv('DB_PASS') ?: '';

        $this->connection = new mysqli($this->host, $this->user, $this->pass, $this->db);

        if ($this->connection->connect_error) {
            throw new Exception("Connection failed : " . $this->connection->connect_error);
            }
        
        }

    Public function close() {
            $this->connection->close();
        } 

        public function getConnection() {
            return $this->connection;
        }

}//penutup kelas

?>