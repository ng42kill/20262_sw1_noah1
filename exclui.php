<?php
include("conecta.php");
include('exibe_a.php');
try {
    $sql = "DELETE from tb_contatos where cd_contato = :id;";
    $stmt = $pdo->prepare($sql);

    $id = $_POST["id"];
    $stmt->bindParam(':id', $id);

    $stmt->execute();

    exibe();
} catch (PDOException $e) {
    echo "Algo deu de errado: " . $e->getMessage();
}
?>