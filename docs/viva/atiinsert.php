<?php

include('verifica_login.php');
include('connect.php');

$erros_array = [];

$nome = '';
$capacidade = '0';
$local = '';
$data = '';
$hoje = new DateTime();

if (isset($_POST['submit'])) {

    $nome = trim($_POST['nome']);
    $capacidade = trim($_POST['capacidade']);
    $local = $_POST['local'];
    $data = $_POST['data'];

    // REGRAS DE VALIDAÇÃO

    if ($nome == "") {
        $erros_array[] = "O campo nome não pode estar vazio!";
    }

    if (!is_numeric($capacidade)) {
        $erros_array[] = "O campo capacidade deve ser um número inteiro!";
    } else {
        $capacidade = (int) $capacidade;

        if ($capacidade < 1) {
            $erros_array[] = "O campo capacidade deve ser um número maior que 0!";
        }
    }

    if (($local == "")) {
        $erros_array[] = "É necessário selecionar um local!";
    } else {

        $local_escapado = mysqli_real_escape_string($con, $local);
        $result_local = mysqli_query($con, "SELECT id, capacidade FROM LOCAL where id = '$local_escapado'");

        if (mysqli_num_rows($result_local) !== 1) {
            $erros_array[] = "É necessário selecionar um local válido!";
        } else {
            $row = mysqli_fetch_assoc($result_local);
            $local = (int) $row["id"];
            $capacidade_local = (int) $row["capacidade"];
            if ($capacidade > $capacidade_local) {
                $erros_array[] = "A capacidade informada ($capacidade) é maior que a capacidade do local selecionado ($capacidade_local)";
            }
        }
    }

    if ($data == "") {
        $erros_array[] = "A data não foi informada!";
    } else {
        $data = new DateTime($data);
        $hoje = new DateTime();

        $data->setTime(0, 0, 0);
        $hoje->setTime(0, 0, 0);

        if ($data < $hoje) {
            $erros_array[] = "A data informada é anterior a data de hoje!";
        }
    }

    // SQL
    if (count($erros_array) == 0) {
        // GRAVANDO NO BANCO

        $data_formato_mysql = $data->format("Y-m-d");

        $nome_escapado  =   mysqli_real_escape_string($con, $nome);
        $local_escapado  =   mysqli_real_escape_string($con, $local);


        $sql = "insert into atividade (nome, capacidade, data, idlocal) values ('$nome_escapado','$capacidade','$data_formato_mysql', '$local_escapado')";
        $result = mysqli_query($con, $sql);

        if ($result) {
            header('Location: atiselect.php');
            exit();
        } else {
            die($con);
        }
    }
}
?>

<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>
    <link rel="stylesheet" href="./assets/css/atiinsert.css">
    <title>Inserir</title>
</head>

<body class=" container min-vh-100 d-flex flex-column   bg-subtle-info py-5 ">

    <header class="d-flex align-items-center justify-content-around p-5 mb-5 bg-white  border border-2 rounded-5 border-black ">
        <h2 class="text-center">Incluir atividade</h2>
    </header>

    <main>
        <div class="p-5 my-4 bg-white  border border-2 rounded-5 border-black
        d-flex flex-column align-items-center
        ">
            <form method="post" class="d-flex flex-column gap-5 align-items-center">
                <div class="d-flex flex-column gap-5 align-items-end">
                    <div class="row g-3 align-items-center">
                        <div class="col-auto ">
                            <label for="nome" class="col-form-label ">NOME: </label>
                        </div>
                        <div class="col-auto">
                            <input value='<?php echo htmlspecialchars($nome) ?>' type="text" id="nome" name="nome" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="data" class="col-form-label">DATA:</label>
                        </div>
                        <div class="col-auto">
                            <input value='' type="date" min='<?php echo "{$hoje->format('Y-m-d')}"; ?>' max="9999-12-31" id="data" name="data" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="capacidade" class="col-form-label">CAPACIDADE: </label>
                        </div>
                        <div class="col-auto">
                            <input value='<?php echo $capacidade ?>' type="number" min="0" step="1" id="capacidade" name="capacidade" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="local" class="col-form-label">LOCAL: </label>
                        </div>
                        <div class="col-auto">
                            <select class="form-control" id="local" name="local">
                                <option value="" selected>SELECIONE...</option>

                                <?php
                                $result_local = mysqli_query($con, "SELECT * FROM LOCAL");

                                if ($result_local) {
                                    while ($row = mysqli_fetch_assoc($result_local)) {
                                        $local_id = $row['id'];
                                        $local_nome = htmlspecialchars($row['nome']);
                                        $capacidade = $row['capacidade'];
                                        $option = "<option value='$local_id'>$local_id - $local_nome - $capacidade Pessoas</option>";
                                        echo $option;
                                    }
                                }
                                ?>

                            </select>
                        </div>
                    </div>

                </div>
                <div>
                    <button class="largura-botao btn-solid theme-success" type="submit" name="submit">Cadastrar</button>
                    <a class="largura-botao btn-solid theme-warning" href="./atiselect.php">Voltar</a>

                </div>
            </form>

            <?php

            if (count($erros_array) != 0) {

                foreach ($erros_array as $erro) {
                    echo "<p class='p-3 my-3 fg-white bg-danger'>$erro</p>";
                }
                $erros_array = [];
            }
            ?>

        </div>

    </main>

</body>

</html>
