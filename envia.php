<meta charset="UTF-8">
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #ebebebff;
    }
    button{
        padding: 10px;
        margin: 5px auto ;
        border: none;
        border-radius: 4px;
        background-color: #4CAF50;
        color: white;
        font-size: 16px;
        cursor: pointer;
    }
    .card {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
        margin: 10px;
        width: calc(33% - 40px);
        box-sizing: border-box;
    }
</style>
<button onclick="window.location.href='index.php'">Voltar</button>
<?php
    include 'connect.php';
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $cargo = $_POST['cargo'];

    $cursoAluno = $_POST['cursoAluno'];
    $matProf = $_POST['matProf'];

    if($cargo === "Aluno") {
        $matProf = null;
    } else if ($cargo === "Professor") {
        $cursoAluno = null;
    } else {
        $cursoAluno = null;
        $matProf = null;
    }

    $entrada = $_POST['entrada'];
    $dtEntrada = $_POST['dtEntrada'];

    if($entrada === "Incerto") {
        $dtEntrada = null;
    }

    $saida = $_POST['saida'];
    $dtSaida = $_POST['dtSaida'];

    if($saida === "Incerto") {
        $dtSaida = null;
    }

    $observacao = $_POST['observacao'];

    try {
        $stmt = $conn->prepare("INSERT INTO tb_users (nm_user, ds_email, nm_cargo, nm_curso, nm_materia, ds_entrada, dt_entrada, ds_saida, dt_saida, ds_obs) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $email, $cargo, $cursoAluno, $matProf, $entrada, $dtEntrada, $saida, $dtSaida, $observacao]);
        echo "<script>alert('Usuário cadastrado com sucesso!');</script>";
    } catch(PDOException $e) {
        echo "Erro ao cadastrar usuário: " . $e->getMessage();
        echo "<script>alert('Erro ao cadastrar usuário!');</script>";
    }
?>

<div style="margin: 20px; display:flex; width: 100%; flex-wrap: wrap;">
        <?php
            try {
                $stmt = $conn->query("SELECT nm_user, ds_email, nm_cargo, nm_curso, nm_materia, ds_entrada, dt_entrada, ds_saida, dt_saida, ds_obs FROM tb_users");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<div class='card'>Nome: " . htmlspecialchars($row['nm_user']) . "<br>Email: " . htmlspecialchars($row['ds_email']) . "<br>Cargo: " . htmlspecialchars($row['nm_cargo']) . "<br>Curso: " . htmlspecialchars($row['nm_curso']) . "<br>Matéria: " . htmlspecialchars($row['nm_materia']) . "<br>Entrada: " . htmlspecialchars($row['ds_entrada']) . "<br>Data Entrada: " . htmlspecialchars($row['dt_entrada']) . "<br>Saída: " . htmlspecialchars($row['ds_saida']) . "<br>Data Saída: " . htmlspecialchars($row['dt_saida']) . "<br>Observação: " . htmlspecialchars($row['ds_obs']) . "</div>";
                }
            } catch(PDOException $e) {
                echo "Erro ao recuperar usuários: " . $e->getMessage();
            }
        ?>
</div>