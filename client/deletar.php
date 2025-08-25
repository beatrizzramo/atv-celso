<?php
$servername = "localhost"; 
$username = "root";        
$password = "";            
$dbname = "atividade";     

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Falha na conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id = intval($_POST['id']);

  $sql = "DELETE FROM produtos WHERE id = $id";

  if ($conn->query($sql) === TRUE) {
    echo "Produto deletado com sucesso!";
  } else {
    echo "Erro ao deletar: " . $conn->error;
  }
}

$conn->close();
?>
