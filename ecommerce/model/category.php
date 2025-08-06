<?php
class category extends model {
    
    protected $table="category";
    // public $related = ['category'=>['categoryid' , 'id']];
    public static $fillable = ['id' , 'title'];

    // public function createCategory($data){
    //     var_dump($data);
    //     $name=$data['name'];
    //     $title=$data['title'];
    //     $query="INSERT INTO category (name,title) VALUES('$name','$title')";
    //     return $this->connection->query($query);
    // }
  
    // public function update($data){
    //     $id=$data['id'];
    //     $name=$data['name']
        
    //     ;
    //     $title=$data['title'];
    //     $query="UPDATE category SET name='$name',title='$title' WHERE id=$id";
    //     return $this->connection->query($query);

    // }
}


?>