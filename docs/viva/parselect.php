<?php

include('verifica_login.php');
include('connect.php');
$sql = 'select * from Participante order by nome;';
$pesq = '';
if (isset($_POST['submit'])) {
    $pesq = $_POST['pesq'];
    $sql = "select * from Participante where
    nome like '%$pesq%' or
    contato like '%$pesq%' or
    datanascimento like '%$pesq%' or
    sexo like '%$pesq%'
    order by nome;";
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
    <link rel="stylesheet" href="./assets/css/menu.css">
    <title>Participante - Experiência Viva</title>
</head>

<body class=" container min-vh-100 d-flex flex-column   bg-subtle-info py-5 ">

    <header class="d-flex align-items-center justify-content-around p-5 mb-5 bg-white  border border-2 rounded-5 border-black ">
        <div style="max-width: 50px">
            <img src="./assets/img/logo/logo600px.jpg" class="img-fluid rounded-circle" />
        </div>
        <div>
            <h1>Participante</h1>
        </div>
        <div>
            <a href="./menu.php" class="btn-solid theme-danger">Sair</a>
        </div>
    </header>

    <main>
        <div class="d-flex align-items-center justify-content-around p-5 my-4 bg-white  border border-2 rounded-5 border-black ">
            <form method="post" class="d-flex w-50 p-0 m-0">
                <div class="input-group ">
                    <label for="pesq" class="input-group-text">
                        <img src="./assets/img/icons/search.svg" alt="Icone Lupa">
                    </label>

                    <input type="text" class="form-control" id="pesq" name="pesq" value="<?php echo $pesq; ?>" placeholder="Pesquisa parcial" />
                </div>

                <button class="m-1  btn-solid theme-success" type="submit" name="submit">Consultar</button>
            </form>

            <a class="m-1  btn-solid theme-primary" href="./parinsert.php">Incluir</a>

            <a class="m-1  btn-solid theme-warning" href="./parselect.php">Limpar</a>
        </div>


        <div class="d-flex align-items-center justify-content-around p-5 my-4 bg-white  border border-2 rounded-5 border-black ">
            <form method="post" class="d-flex w-50 p-0 m-0">
                <div class="input-group ">
                    <label for="pesq" class="input-group-text">
                        <img src="./assets/img/icons/search.svg" alt="Icone Lupa">
                    </label>

                    <input type="text" class="form-control" id="pesq" name="pesq" value="<?php echo $pesq; ?>" placeholder="Pesquisa parcial" />
                </div>

                <div>
                    <input type="date" name="" id="">
                </div>
                <div>
                    <select name="" id="">
                        <option selected value="">TODOS</option>
                        <option value="">MASCULINO</option>
                        <option value="">FEMININO</option>
                    </select>
                </div>

                <button class="m-1  btn-solid theme-success" type="submit" name="submit">Consultar</button>
            </form>

            <a class="m-1  btn-solid theme-primary" href="./parinsert.php">Incluir</a>

            <a class="m-1  btn-solid theme-warning" href="./parselect.php">Limpar</a>
        </div>


        <div class="border border-2 rounded-5 border-black " style="overflow: hidden;">
            <table class="table table-striped p-0 m-0">
                <thead>

                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">NOME</th>
                        <th scope="col">CONTATO</th>
                        <th scope="col">DATA DE NASCIMENTO</th>
                        <th scope="col">SEXO</th>
                        <th scope="col">OPERAÇÃO</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $result = mysqli_query($con, $sql);
                    if ($result) {

                        while ($row = mysqli_fetch_assoc($result)) {

                            $data = date_create($row['datanascimento']);
                            $data_formatada = date_format($data, "d/m/Y");

                            echo "<tr>" .
                                "<th scope='row'>{$row['id']} </td>" .
                                "<td> {$row['nome']} </td>" .
                                "<td> {$row['contato']} </td>" .
                                "<td> {$data_formatada} </td>" .
                                "<td> {$row['sexo']} </td>" .
                                "<td>
                                    <a href='parupdate.php?updateid={$row["id"]}' class='btn-solid theme-warning'>Alterar</a>
                                     <a href='pardelete.php?deleteid={$row["id"]}' class='btn-solid theme-danger'>Excluir</a>
                                </td>"
                                .
                                "</tr>";
                        }
                    }

                    ?>

                </tbody>
            </table>
        </div>
    </main>

</body>

</html>