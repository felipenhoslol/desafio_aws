<!DOCTYPE html>
<html>
<head>
<title>Loja Virtual AWS - Web 1.0</title>
<style>
  /* CSS Estilo Retrô Anos 90 */
  body { 
    font-family: "Times New Roman", Times, serif; 
    background-color: #c0c0c0; /* Cinza clássico Windows 95 */
    color: #000000; 
  }
  h1 { 
    color: #000080; 
    text-decoration: underline; 
  }
  .container { 
    width: 800px; 
    margin: 0 auto; 
    background: #ffffff; 
    border: 3px outset #ffffff; 
    padding: 20px; 
  }
  .produto { 
    border: 2px solid #000000; 
    margin-bottom: 15px; 
    padding: 10px; 
    background: #ffffcc;
  }
  .produto img { 
    border: 2px inset #ffffff; 
    max-width: 200px; 
    height: auto;
    float: left; 
    margin-right: 15px; 
  }
  .preco { 
    color: #ff0000; 
    font-weight: bold; 
    font-size: 1.5em; 
  }
  .status { 
    border: 1px dashed #000; 
    padding: 5px; 
    text-align: center; 
    background: #e0e0e0; 
    margin-bottom: 20px;
  }
  .clear { 
    clear: both; /* Para limpar o float da imagem */
  }
</style>
</head>
<body>

<div class="container">
  <marquee scrollamount="5"><h1>Bem-vindo à Melhor Loja de 3 itens específicos que você já viu!</h1></marquee>

  <div class="status">
    <?php
    // --- INÍCIO DO BACKEND COPIADO DO PDF ---
    $host = "SEU-RDS-ENDPOINT";
    $user = "admin";
    $pass = "SuaSenha123";
    $db = "loja";
    
    $conn = new mysqli($host, $user, $pass, $db);
    
    if ($conn->connect_error) {
        die("Erro de Conexão com o RDS: " . $conn->connect_error);
    }
    echo "Conexão com o Banco de Dados bem-sucedida! <br> Status do Servidor: ONLINE";
    ?>
  </div>

  <hr>

  <?php
    // Busca e exibição dos produtos
    $result = $conn->query("SELECT * FROM produtos ORDER BY id");
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<div class='produto'>";
            echo "<img src='{$row['foto_url']}' alt='{$row['nome']}'>";
            echo "<div>";
            echo "<h2><u>" . $row['nome'] . "</u></h2>";
            echo "<p class='preco'>R$ " . number_format($row['preco'], 2, ',', '.') . "</p>";
            echo "</div>";
            echo "<div class='clear'></div>"; // Garante que a borda abrace a imagem
            echo "</div>";
        }
    } else {
        echo "<p>Nenhum produto encontrado no banco de dados.</p>";
    }
    
    $conn->close();
    // --- FIM DO BACKEND COPIADO DO PDF ---
  ?>

  <hr>
  <center><p><small>Hospedado com muito orgulho na AWS EC2</small></p></center>
</div>

</body>
</html>