<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #ebebebff;
    }
    input, select, textarea {
        width: 80%;
        padding: 10px;
        margin: 5px auto ;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    #send{
        width: 84%;
        padding: 10px;
        margin: 5px auto ;
        border: none;
        border-radius: 4px;
        background-color: #4CAF50;
        color: white;
        font-size: 16px;
        cursor: pointer;
    }
    #main {
        width: 400px;
        margin: 50px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .cursoAluno{
        display: none;
    }
    .matProf{
        display: none;
    }
    .dtEntr{
        display: block;
    }
    .dtSaida{
        display: block;
    }
</style>
<body>

<div id="main">
    Levantamento de dados - Etec de Itanhaém<br><br>
    <form method="post" action="envia.php">
        <input type="text" name="nome" placeholder="Nome" required><br>
        <input type="email" name="email" placeholder="Email"><br>
        <br>
        <select name="cargo" onchange="curso()">
            <option value="Secretaria">Secretaria</option>
            <option value="Professor">Professor</option>
            <option value="Aluno">Aluno</option>
        </select><br>

        <div class="cursoAluno">
            <select name="cursoAluno">
                <option value="MIN">MIN</option>
                <option value="MAM">MAM</option>
                <option value="MAD">MAD</option>
            </select>
        <br>
        </div>
        <div class="matProf">
            <select name="matProf">
                <option value="Medio">Médio</option>
                <option value="Tecnico">Técnico</option>
            </select>
        <br>

        </div>
        
        <br>
        <select name="entrada" onchange="toggleDtEntrada()">
            <option value="Data">Escolher data</option>
            <option value="Incerto">Não me recordo</option>
        </select><br>

        <div class="dtEntrada">
            <input type="date" name="dtEntrada"><br>
        </div>

        <br>
        <select name="saida" onchange="toggleDtSaida()">
            <option value="Data">Escolher data</option>
            <option value="Incerto">Não me recordo</option>
        </select><br>

        <div class="dtSaida">
            <input type="date" name="dtSaida"><br>
        </div>

        <br>
        <textarea name="observacao" placeholder="Observação"></textarea><br>
        <br>
        <button id="send" type="submit">Enviar</button>
    </form>
</div>

    <script>
        function curso(){
            const cargoSelect = document.querySelector('select[name="cargo"]');
            const aluno = document.querySelector('.cursoAluno');
            const professor = document.querySelector('.matProf');

            if(cargoSelect.value === "Aluno"){
                aluno.style.display = "block";
                professor.style.display = "none";
   
            } else if(cargoSelect.value === "Professor"){
                aluno.style.display = "none";
                professor.style.display = "block";

            } else {
                aluno.style.display = "none";
                professor.style.display = "none";

            }
        }
         function toggleDtEntrada(){
            const dataSelect = document.querySelector('select[name="entrada"]');
            const dtEntradaDiv = document.querySelector('.dtEntrada');

            if(dataSelect.value === "Data"){
                dtEntradaDiv.style.display = "block";
            } else {
                dtEntradaDiv.style.display = "none";
            }
        }
        
        function toggleDtSaida(){
            const dataSelect = document.querySelector('select[name="saida"]');
            const dtSaidaDiv = document.querySelector('.dtSaida');

            if(dataSelect.value === "Data"){
                dtSaidaDiv.style.display = "block";
            } else {
                dtSaidaDiv.style.display = "none";
            }
        }
    </script>
</body>
</html>