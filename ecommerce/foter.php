<?php
$result=classFactory::makeObject('foter')->all(['*'])->from()->get();
// var_dump($result);
?>

<?php
while($row=$result->fetch_assoc()){
    ?>
    <div style="width:100%;height:200px;margin-top:400px;">
    <div style="width:10%;height:10px;background-color:rgb(146, 101, 134);float:left;margin-left:5px;margin-top:10px;padding:20px;"><?= $row['name']?></div>
    <div style="width:10%;height:10px;background-color:rgb(199, 133, 182);float:left;margin-left:5px;margin-top:10px;padding:20px;"><?= $row['phone']?></div>
     <div style="width:10%;height:10px;background-color:rgb(146, 101, 134);float:left;margin-left:5px;margin-top:10px;padding:20px;"><?= $row['copyright']?></div>
       
        <a href="http://localhost/rout/deleteFoter/<?php echo $row['id']; ?>">
        <div style="width:5%;height:10px;background-color:rgb(167, 102, 135);float:left;margin-left:10px;margin-top:10px;padding:20px;">حذف</div>
</a>
</div>
<?php
}
?>
