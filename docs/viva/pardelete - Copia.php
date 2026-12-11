<?php

include('verifica_login.php');
include('connect.php');

$id = $_GET['deleteid'];

$sql = "select * from colaborador where id = '$id'";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
$nome = $row['nome'];
$email = $row['email'];
$master = $row['master'];

if (isset($_POST['segunda-etapa-exclusao'], $_POST["opcao-exclusao"])) {

    $opcao_exclusao = $_POST["opcao-exclusao"];

    if ($opcao_exclusao == "N") {
        header("location: coldelete.php?deleteid=$id");
        exit();
    } else {
        // APAGANDO DO BANCO
        $sql = "delete from colaborador where id = $id;";

        $result = mysqli_query($con, $sql);
        if ($result) {
            header('Location: colselect.php');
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
    <link rel="stylesheet" href="./assets/css/coldelete.css">
    <title>Excluir</title>
</head>

<body class=" container min-vh-100 d-flex flex-column   bg-subtle-info py-5 ">

    <header class="d-flex align-items-center justify-content-around p-5 mb-5 bg-white  border border-2 rounded-5 border-black ">
        <h2 class="text-center">Excluir usuário</h2>
    </header>

    <main>
        <div class="p-5 my-4 bg-white  border border-2 rounded-5 border-black ">

            <form method="post">
                <div class="d-flex flex-column gap-5 align-items-center  ">
                    <div class="row g-3 align-items-center">
                        <div class="col-auto ">
                            <label for="nome" class="label-customizado col-form-label">NOME: </label>
                        </div>
                        <div class="col-auto">
                            <input readonly type="text" id="nome" name="nome" class="input-customizado form-control" value="<?php echo $nome ?>">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="email" class="label-customizado col-form-label">EMAIL: </label>
                        </div>
                        <div class="col-auto">
                            <input readonly type="email" id="email" name="email" class="input-customizado form-control" value="<?php echo $email ?>">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="senha" class="label-customizado col-form-label">SENHA: </label>
                        </div>
                        <div class="col-auto">
                            <input readonly type="password" id="senha" class="input-customizado form-control">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="master" class="label-customizado col-form-label">MASTER: </label>
                        </div>
                        <div class="col-auto">
                            <select class="form-control" id="master" name="master" disabled>

                                <option <?php if ($master == "S") {
                                            echo "selected";
                                        } ?> value="S">SIM</option>

                                <option <?php if ($master == "N") {
                                            echo "selected";
                                        } ?> value="N">NÃO</option>

                            </select>
                        </div>
                    </div>

                    <!-- AJUDA COM IA  -->
                    <?php if (isset($_POST['primeira-etapa-exclusao'])): ?>

                        <div class="border border-danger border-5 d-flex flex-column align-items-center">
                            <p class='p-3 mb-3 fg-white bg-danger'>Tem certeza que deseja excluir?</p>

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
                            <a class="largura-botao btn-solid theme-warning" href="./colselect.php">Voltar</a>
                        </div>

                    <?php endif; ?>


                </div>
            </form>

        </div>

    </main>

</body>

</html>
