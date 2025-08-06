<?php
class mainDb {
    protected $connection;
    protected $server='localhost';
    protected $user='root';
    protected $password='';
    protected $dbName='ecommerce';
    protected $table;
    function __construct(){
        $this->connection=new mysqli($this->server,$this->user,$this->password,$this->dbName);

    }
    // public function all(){
    //     $query="SELECT * FROM {$this->table}";
    //     return $this->connection->query($query);
    // }
    // public function delete($id){
    //     $query="DELETE FROM {$this->table} WHERE id=$id";
    //     return $this->connection->query($query);

    // }
    // public function find($id){
    //     $query="SELECT * FROM {$this->table} WHERE id=$id";
    //     return $this->connection->query($query);
    // }
}
?>