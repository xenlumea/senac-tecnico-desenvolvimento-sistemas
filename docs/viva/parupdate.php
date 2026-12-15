<?php

include('verifica_login.php');
include('connect.php');

$id = $_GET['updateid'];

$sql = "select * from participante where id = $id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

$nome = $row['nome'];
$contato = $row['contato'];
$sexo = $row['sexo'];
$data_nascimento_db = $row['datanascimento'];

$erros_array = [];
if (isset($_POST['submit'])) {

    $nome = trim($_POST['nome']);
    $contato = trim($_POST['contato']);
    $sexo = strtoupper($_POST['sexo']);
    $data_nascimento = $_POST['data-nascimento'];

    // REGRAS DE VALIDAÇÃO

    if ($nome == "") {
        $erros_array[] = "O campo nome não pode estar vazio!";
    }

    if ($contato == "") {
        $erros_array[] = "O campo contato não pode estar vazio!";
    }

    if (!in_array($sexo, ["M", "F"])) {
        $erros_array[] = "Selecione uma opção válida para sexo!";
    }

    if ($data_nascimento == "") {
        $erros_array[] = "A data de nascimento não foi informada!";
    } else {
        $data_nascimento_obj = new DateTimeImmutable($data_nascimento);

        $hoje = new DateTimeImmutable();

        if ($data_nascimento_obj > $hoje) {
            $erros_array[] = "A data informada é maior que a data de hoje!";
        } else {
            $idade = $hoje->diff($data_nascimento_obj)->y;
            if ($idade < 18) {
                $erros_array[] = "Não é permitido cadastrar menores de idade. Idade calculada $idade.";
            }
        }
    }

    if (count($erros_array) == 0) {
        // GRAVANDO NO BANCO

        $data_formato_mysql = $data_nascimento_obj->format("Y-m-d");
        $sql = "update participante set nome='$nome',contato='$contato',sexo='$sexo',datanascimento='$data_formato_mysql' where id = $id";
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
    <link rel="stylesheet" href="./assets/css/parupdate.css">
    <title>Alterar</title>
</head>

<body class=" container min-vh-100 d-flex flex-column   bg-subtle-info py-5 ">

    <header class="d-flex align-items-center justify-content-around p-5 mb-5 bg-white  border border-2 rounded-5 border-black ">
        <h2 class="text-center">Alterar participante</h2>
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
                            <input value="<?php echo $nome ?>" type="text" id="nome" name="nome" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="contato" class="col-form-label">CONTATO: </label>
                        </div>
                        <div class="col-auto">
                            <input value="<?php echo $contato ?>" type="text" id="contato" name="contato" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="data-nascimento" class="col-form-label">DATA DE NASCIMENTO:</label>
                        </div>
                        <div class="col-auto">
                            <input value='<?php echo $data_nascimento_db ?>' max="9999-12-31" type="date" id="data-nascimento" name="data-nascimento" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="sexo" class="col-form-label">SEXO: </label>
                        </div>

                        <div class="col-auto">
                            <select class="form-control" id="sexo" name="sexo">
                                <option value="">SELECIONE...</option>
                                <option <?php if ($sexo == "M")
                                            echo "selected" ?> value="M">MASCULINO</option>

                                <option <?php if ($sexo == "F")
                                            echo "selected" ?> value="F">FEMININO</option>
                            </select>

                        </div>
                    </div>

                </div>
                <div>
                    <button class="largura-botao btn-solid theme-success" type="submit" name="submit">Atualizar</button>
                    <a class="largura-botao btn-solid theme-warning" href="./parselect.php">Voltar</a>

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
