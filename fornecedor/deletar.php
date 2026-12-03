<?php
     if(isset($_GET["id"])){
                $id=$_GET["id"];
$stmt = $pdo->prepare('delete from usuarios  where id_usu='.$id);
if($stmt->execute()){
    echo "Registro apagado com sucesso!";
     header("Refresh: 5; url=../dashboard.php?pagina=1");
}else{
    echo "Houve um erro!";
}

     }
?>