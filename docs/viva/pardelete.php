<?php

include('verifica_login.php');
include('connect.php');

$id = $_GET['deleteid'];

$sql = "select * from participante where id = $id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

$nome = $row['nome'];
$contato = $row['contato'];
$sexo = $row['sexo'];
$data_nascimento_db = $row['datanascimento'];

if (isset($_POST['segunda-etapa-exclusao'], $_POST["opcao-exclusao"])) {

    $opcao_exclusao = $_POST["opcao-exclusao"];

    if ($opcao_exclusao == "N") {
        header("location: pardelete.php?deleteid=$id");
        exit();
    } else {
        // APAGANDO DO BANCO

        $sql = "delete from participante where id = $id;";

        $result = mysqli_query($con, $sql);
        if ($result) {
            header('Location: parselect.php');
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
    <link rel="stylesheet" href="./assets/css/pardelete.css">
    <title>Deletar</title>
</head>

<body class=" container min-vh-100 d-flex flex-column bg-subtle-info py-5 ">

    <header class="d-flex align-items-center justify-content-around p-5 mb-5 bg-white  border border-2 rounded-5 border-black ">
        <h2 class="text-center">Deletar Participante</h2>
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
                            <input readonly value="<?php echo $nome ?>" type="text" id="nome" name="nome" class="form-control input-campo">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="contato" class="col-form-label">CONTATO: </label>
                        </div>
                        <div class="col-auto">
                            <input readonly value="<?php echo $contato ?>" type="text" id="contato" name="contato" class="form-control input-campo">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="data-nascimento" class="col-form-label">DATA DE NASCIMENTO:</label>
                        </div>
                        <div class="col-auto">
                            <input readonly value='<?php echo $data_nascimento_db ?>' type="date" id="data-nascimento" name="data-nascimento" class="form-control input-campo">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="sexo" class="col-form-label">SEXO: </label>
                        </div>

                        <div class="col-auto">
                            <select class="form-control" id="sexo" name="sexo" disabled>
                                <option value="">SELECIONE...</option>
                                <option <?php if ($sexo == "M")
                                            echo "selected" ?> value="M">MASCULINO</option>

                                <option <?php if ($sexo == "F")
                                            echo "selected" ?> value="F">FEMININO</option>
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
                        <a class="largura-botao btn-solid theme-warning" href="./locselect.php">Voltar</a>
                    </div>

                <?php endif; ?>

            </form>
        </div>

    </main>
</body>

</html>
