<?php

include('verifica_login.php');
include('connect.php');

$id = $_GET['updateid'];

$sql = "select * from colaborador where id = $id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

$nome = $row['nome'];
$email = $row['email'];
$master = $row['master'];


$erros_array = [];
if (isset($_POST['submit'])) {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $master = $_POST['master'];
    // REGRAS DE VALIDAÇÃO
    // validações  extra inicio

    if (trim($nome) == "") {
        $erros_array[] = "O campo nome não pode estar vazio!";
    }

    $trimmed_email = trim($email);
    if ($trimmed_email == "") {
        $erros_array[] = "O campo email não pode estar vazio!";
    }

    $sql_id_email = "select id, email from colaborador where email = '$trimmed_email'";
    $result_id_email = mysqli_query($con, $sql_id_email);

    if (mysqli_num_rows($result_id_email) > 0) {
        $row = mysqli_fetch_assoc($result_id_email);
        $email_result =  $row['email'];
        $id_result =  $row['id'];

        if ($id_result != $id) {
            $erros_array[] = "O email $email_result já está cadastrado em outro usuário!";
        }
    }
    // validações  extra fim

    if (count($erros_array) == 0) {
        // ATUALIZAÇÃO NO BANCO
        $sql = "update colaborador set nome = '$nome', email = '$email', master = '$master' where id = '$id';";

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
    <link rel="stylesheet" href="./assets/css/colinsert.css">
    <title>Alterar</title>
</head>

<body class=" container min-vh-100 d-flex flex-column   bg-subtle-info py-5 ">

    <header class="d-flex align-items-center justify-content-around p-5 mb-5 bg-white  border border-2 rounded-5 border-black ">
        <h2 class="text-center">Alterar usuário</h2>
    </header>

    <main>
        <div class="p-5 my-4 bg-white  border border-2 rounded-5 border-black  d-flex flex-column align-items-center">

            <form method="post">
                <div class="d-flex flex-column gap-5 align-items-center  ">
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
                            <label for="email" class="col-form-label">EMAIL: </label>
                        </div>
                        <div class="col-auto">
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo $email ?>">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="senha" class="col-form-label">SENHA: </label>
                        </div>
                        <div class="col-auto">
                            <input type="password" id="senha" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="opcao" class="col-form-label">MASTER: </label>
                        </div>
                        <div class="col-auto">
                            <select class="form-control" id="master" name="master">

                                <option <?php if ($master == "S") {
                                            echo "selected";
                                        } ?> value="S">SIM</option>

                                <option <?php if ($master == "N") {
                                            echo "selected";
                                        } ?> value="N">NÃO</option>

                            </select>
                        </div>
                    </div>
                    <div>
                        <button class="largura-botao btn-solid theme-success" type="submit" name="submit">Atualizar</button>
                        <a class="largura-botao btn-solid theme-warning" href="./colselect.php">Voltar</a>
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
