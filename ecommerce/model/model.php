<?php
class model extends mainDb{
    public $key;
    public $value;
    public $impoKey;
    public $impoValue;
    public $queryBase;
    public $where;
    public function create($data)
    {
        foreach($data as $key=>$value)
        {
            $this->key[]=$key;
            $this->value[]="'$value'";
        }
        $this->impoKey=implode(',',$this->key);
        $this->impoValue=implode(',',$this->value);
        $this->queryBase.=" INSERT INTO " . $this->table ."(".$this->impoKey.")"."VALUES"."("."  ".$this->impoValue."  ".")";
        $this->queryBase.=";";
        return $this;
    }
    public function all(array $field=['*']){
        $this->queryBase.="SELECT ".implode(",",$field);
        return $this;
    }
    public function belongsTo($className , $fields){
        foreach($fields as $key=>$value){
            $catObjj = classFactory::makeObject($className)->all([$value])->from()->where($this->related[$className][0] , $this->related[$className][1]);
            $this->queryBase.= ",(" .$catObjj->queryBase . ") " . $className . $value;

        }
        $this->from();
        return $this;
    }
    public function with($table){
        $this->$table($table::$fillable);
        return $this;

    }
    public function from(){

        
        $this->queryBase .= " FROM " . $this->table ;
        return $this;
    }
    public function find()
    {
        $this->queryBase.="SELECT "."*". " FROM ".$this->table;
        return $this;

    }
    public function delete()
    {
        $this->queryBase .="DELETE " . " FROM " .$this->table;
        return $this;
        
    }
    public function limit($limit)
    {
        $this->queryBase .= " LIMIT " . $limit;
        return $this;
    }
    public function offset($offset)
    {
        $this->queryBase .= " OFFSET " . $offset;
        return $this;
    }
    public function where(string $field , string $value , string $operator = '=')
    {
        $this->queryBase .= " WHERE". " $field $operator $value";
        return $this;
    }
    public function update($data)
    {

        foreach($data as $key=>$value){
            $this->key[]="$key='$value'";
        }
        $this->impoKey=implode(',',$this->key);
        $this->queryBase .=" UPDATE " .$this->table.  " SET " .$this->impoKey;
        return $this;
    }
    public function pagenet($limit){

        $page = $GLOBALS['urlArray'][4];
        $offset = ($page-1)*$limit;
        $this->queryBase .= " LIMIT " . $limit . " OFFSET " .$offset;
        return $this;
    }
    public function get()
    {
        // var_dump($this->queryBase);
        $this->queryBase .=";";
        $result = $this->connection->query($this->queryBase);
        return $result;
    }
}
$model = new model();

































































































// <?php
// class model extends mainDb{
//     public $key;
//     public $value;
//     public $impoKey;
//     public $impoValue;
//     public $queryBase;
//     public $where;
//     public function create($data)
//     {
//         // var_dump($data);
//         foreach($data as $key=>$value)
//         {
//             $this->key[]=$key;
//             $this->value[]="'$value'";
//         }
//         $this->impoKey=implode(',',$this->key);
//         $this->impoValue=implode(',',$this->value);
//         $this->queryBase.=" INSERT INTO " . $this->table ."(".$this->impoKey.")"."VALUES"."("."  ".$this->impoValue."  ".")";
//         $this->queryBase.=";";
//         return $this;
//     }
//     public function all(array $field=['*']){
//         $this->queryBase.="SELECT ".implode(",",$field);
//         // $this->queryBase.=";";
//         // var_dump($this);
//         return $this;
//     }
//     public function belongsTo($className , $fields){
//         // foreach($fields as $key=>$value){
//         //     // var_dump($value);
//         //     $catObjj = classFactory::makeObject($className)->all([$key])->from()->where($value[0] , $value[1]);
//         //     $this->queryBase.= ",(" .$catObjj->queryBase . ") " . $className . $key;

//         // }
//         // $this->from();
//         // return $this;
//         foreach($fields as $key=>$value){
//             // var_dump($value);
//             $catObjj = classFactory::makeObject($className)->all([$value])->from()->where($this->related[$className][0] , $this->related[$className][1]);
//             $this->queryBase.= ",(" .$catObjj->queryBase . ") " . $className . $value;

//         }
//         $this->from();
//         return $this;
//     }
//     // public function with($table , $array=false){
//     //     // var_dump($this->related[$table][0]);
//     //     // var_dump($array);
//     //     foreach($array as $key=>$index){
//     //         $catObj=classFactory::makeObject($table)->all([$index])->from()->where($this->related[$table][0] , $this->related[$table][1]);
//     //         // $catObj
//     //         $this->queryBase.= ",(" .$catObj->queryBase . ") " . $table . $index;
//     //     }
//     //     $this->from();
//     //     return $this;

//     // }
//     public function with($table){
//         // var_dump($this->$table());
//         $this->$table($table::$fillable);
//         return $this;

//     }
//     public function from(){

        
//         $this->queryBase .= " FROM " . $this->table ;
//         return $this;
//     }
//     public function find()
//     {
//         $this->queryBase.="SELECT "."*". " FROM ".$this->table;
//         // $this->queryBase.=";";
//         return $this;

//     }
//     public function delete()
//     {
//         $this->queryBase .="DELETE " . " FROM " .$this->table;
//         return $this;
        
//     }
//     public function limit($limit)
//     {
//         $this->queryBase .= " LIMIT " . $limit;
//         // var_dump($this->queryBase);
//         return $this;
//     }
//     public function offset($offset)
//     {
//         $this->queryBase .= " OFFSET " . $offset;
//         return $this;
//     }
//     public function where(string $field , string $value , string $operator = '=')
//     {
//         $this->queryBase .= " WHERE". " $field $operator $value";
//         // $this->queryBase.=";";
//         // var_dump($this->queryBase);
//         return $this;
//     }
//     public function update($data)
//     {

//         foreach($data as $key=>$value){
//             $this->key[]="$key='$value'";
//         }
//         $this->impoKey=implode(',',$this->key);
//         $this->queryBase .=" UPDATE " .$this->table.  " SET " .$this->impoKey;
//         // $this->queryBase.=";";
//         return $this;
//     }
//     public function pagenet($limit){

//         $page = $GLOBALS['urlArray'][4];
//         $offset = ($page-1)*$limit;
//         $this->queryBase .= " LIMIT " . $limit . " OFFSET " .$offset;
//         return $this;
//     }
//     public function get()
//     {
//         // var_dump($this->queryBase);
//         // echo "<br>";
//         $this->queryBase .=";";
//         $result = $this->connection->query($this->queryBase);
//         // $this->queryBase="";
//         return $result;
//     }
    
    
    

    
    
    
    
    
    
    
    
//     // public function update(){}
//     // public function all(){}
//     // public function delete(){}
//     // public function find(){}
    
    
    
    
    
// }
// $model = new model();