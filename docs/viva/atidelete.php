<?php

include('verifica_login.php');
include('connect.php');

$id = mysqli_real_escape_string($con, $_GET["deleteid"]);

$sql = "SELECT a.id, a.nome, a.data, a.capacidade, a.idlocal, l.nome as local FROM atividade a INNER JOIN LOCAL l ON l.id = a.idlocal WHERE a.id = '$id' ";

$result_atividade = mysqli_query($con, $sql);
$row_atividade = mysqli_fetch_assoc($result_atividade);

if (isset($_POST['segunda-etapa-exclusao'], $_POST["opcao-exclusao"])) {

    $opcao_exclusao = $_POST["opcao-exclusao"];

    if ($opcao_exclusao == "N") {
        header("location: atidelete.php?deleteid=$id");
        exit();
    } else {
        $sql = "delete from atividade where id = $id;";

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
    <link rel="stylesheet" href="./assets/css/atidelete.css">
    <title>Deletar</title>
</head>

<body class=" container min-vh-100 d-flex flex-column bg-subtle-info py-5 ">

    <header class="d-flex align-items-center justify-content-around p-5 mb-5 bg-white  border border-2 rounded-5 border-black ">
        <h2 class="text-center">Deletar Atividade</h2>
    </header>

    <main>
        <div class="p-5 my-4 bg-white  border border-2 rounded-5 border-black
        d-flex flex-column align-items-center">

            <form method="post" class="d-flex flex-column gap-5 align-items-center">
                <div class="d-flex flex-column gap-5 align-items-end">
                    <div class="row g-3 align-items-center">
                        <div class="col-auto ">
                            <label for="nome" class="col-form-label ">NOME: </label>
                        </div>
                        <div class="col-auto">
                            <input value='<?php echo htmlspecialchars($row_atividade['nome']) ?>' type="text" id="nome" name="nome" class="form-control input-customizado" readonly>
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="data" class="col-form-label">DATA:</label>
                        </div>
                        <div class="col-auto">
                            <input value='<?php echo htmlspecialchars($row_atividade['data']) ?>' type="date" id="data" name="data" class="form-control input-customizado" readonly>
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="capacidade" class="col-form-label">CAPACIDADE: </label>
                        </div>
                        <div class="col-auto">
                            <input value='<?php echo htmlspecialchars($row_atividade['capacidade']) ?>' type="number" min="0" step="1" id="capacidade" name="capacidade" class="form-control input-customizado" readonly>
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="local" class="col-form-label">LOCAL: </label>
                        </div>
                        <div class="col-auto">
                            <select class="form-control" id="local" name="local" disabled>

                                <?php
                                $local_nome = htmlspecialchars($row_atividade["local"]);
                                echo "<option> $local_nome  </option>";
                                ?>

                            </select>
                        </div>
                    </div>

                </div>

                <!-- AJUDA COM IA  -->
                <?php if (isset($_POST['primeira-etapa-exclusao'])): ?>

                    <div class="border border-danger border-5 d-flex flex-column align-items-center ">
                        <p class='p-3 mb-3 fg-white bg-danger w-100'>Tem certeza que deseja excluir?</p>

                        <div class="form-field p-3 w-fit">
                            <input class="radio" name="opcao-exclusao" type="radio" id="opcao-exclusao-sim" value="S" />
                            <label for="opcao-exclusao-sim">Sim</label>
                        </div>
                        <div class="form-field p-3">
                            <input class="radio" name="opcao-exclusao" type="radio" id="opcao-exclusao-nao" value="N" checked />
                            <label for="opcao-exclusao-nao">Não</label>
                        </div>
                    </div>
                    <div>
                        <button class="largura-botao btn-solid theme-danger" type="submit" name="segunda-etapa-exclusao">Confirmar</button>
                    </div>

                <?php else: ?>

                    <div>
                        <button class="largura-botao btn-solid theme-danger" type="submit" name="primeira-etapa-exclusao">Excluir</button>
                        <a class="largura-botao btn-solid theme-warning" href="./atiselect.php">Voltar</a>
                    </div>

                <?php endif; ?>

            </form>
        </div>

    </main>
</body>

</html>
