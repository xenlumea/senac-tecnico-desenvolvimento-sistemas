<?php

include('verifica_login.php');
include('connect.php');

$id = $_GET['updateid'];

$sql = "select * from local where id = $id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
$nome = $row['nome'];
$capacidade = $row['capacidade'];

$erros_array = [];
if (isset($_POST['submit'])) {

    $nome = trim($_POST['nome']);
    $capacidade = trim($_POST['capacidade']);

    // REGRAS DE VALIDAÇÃO
    // validações extra inicio

    if ($nome === "") {
        $erros_array[] = "O campo nome não pode estar vazio!";
    }

    if (!is_numeric($capacidade)) {
        $erros_array[] = "O campo capacidade deve ser um número inteiro!";
    }

    $capacidade = (int) $capacidade;

    if ($capacidade < 1) {
        $erros_array[] = "O campo capacidade deve ser um número maior que 0!";
    }
    // validações  extra fim

    if (count($erros_array) == 0) {
        // ATUALIZAÇÃO NO BANCO
        $sql = "update local set nome = '$nome', capacidade = '$capacidade' where id = '$id';";

        $result = mysqli_query($con, $sql);
        if ($result) {
            header('Location: locselect.php');
            exit();
        } else {
            die($con);
        }
    } else {
        $nome = $row['nome'];
        $capacidade = $row['capacidade'];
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
    <link rel="stylesheet" href="./assets/css/locupdate.css">
    <title>Alterar</title>
</head>

<body class=" container min-vh-100 d-flex flex-column   bg-subtle-info py-5 ">

    <header class="d-flex align-items-center justify-content-around p-5 mb-5 bg-white  border border-2 rounded-5 border-black ">
        <h2 class="text-center">Alterar Local</h2>
    </header>

    <main>
        <div class="p-5 my-4 bg-white  border border-2 rounded-5 border-black  d-flex flex-column align-items-center">
            <form method="post">
                <div class="d-flex flex-column gap-5 align-items-end">

                    <div class="row g-3 align-items-center">
                        <div class="col-auto ">
                            <label for="nome" class="col-form-label ">NOME: </label>
                        </div>
                        <div class="col-auto">
                            <input type="text" id="nome" name="nome" class="form-control" value="<?php echo $nome ?>">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="capacidade" class="col-form-label">CAPACIDADE: </label>
                        </div>
                        <div class="col-auto">
                            <input type="text" id="capacidade" name="capacidade" class="form-control" value="<?php echo $capacidade ?>">
                        </div>
                    </div>

                    <div class="w-100 text-center">
                        <button class="largura-botao btn-solid theme-success" type="submit" name="submit">Cadastrar</button>
                        <a class="largura-botao btn-solid theme-warning" href="./locselect.php">Voltar</a>
                    </div>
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
