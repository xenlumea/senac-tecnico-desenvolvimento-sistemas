<?php

include('verifica_login.php');
include('connect.php');
$sql = 'select * from colaborador order by nome;';
$pesqnome = '';
if (isset($_POST['submit'])) {
    $pesqnome = $_POST['pesqnome'];
    $sql = "select * from colaborador where
    nome like '%$pesqnome%' or
    email like '%$pesqnome%'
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
    <title>Colaborador - Experiência Viva</title>
</head>

<body class=" container min-vh-100 d-flex flex-column   bg-subtle-info py-5 ">

    <header class="d-flex align-items-center justify-content-around p-5 mb-5 bg-white  border border-2 rounded-5 border-black ">
        <div style="max-width: 50px">
            <img src="./assets/img/logo/logo600px.jpg" class="img-fluid rounded-circle" />
        </div>
        <div>
            <h1>Colaborador</h1>
        </div>
        <div>
            <a href="./menu.php" class="btn-solid theme-danger">Sair</a>
        </div>
    </header>

    <main>
        <div class="d-flex align-items-center justify-content-around p-5 my-4 bg-white  border border-2 rounded-5 border-black ">

            <form method="post" class="d-flex w-50 p-0 m-0">
                <div class="input-group ">
                    <label for="pesqnome" class="input-group-text">
                        <img src="./assets/img/icons/search.svg" alt="Icone Lupa">
                    </label>

                    <input type="text" class="form-control" id="pesqnome" name="pesqnome" value="<?php echo $pesqnome; ?>" placeholder="Pesquisa parcial" />
                </div>

                <button class="m-1  btn-solid theme-success" type="submit" name="submit">Consultar</button>
            </form>

            <a class="m-1  btn-solid theme-primary" href="./colinsert.php">Incluir</a>

            <a class="m-1  btn-solid theme-warning" href="./colselect.php">Limpar</a>

        </div>

        <div class="border border-2 rounded-5 border-black " style="overflow: hidden;">
            <table class="table table-striped p-0 m-0">
                <thead>

                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">NOME</th>
                        <th scope="col">EMAIL</th>
                        <th scope="col">MASTER</th>
                        <th scope="col">OPERAÇÃO</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $result = mysqli_query($con, $sql);
                    if ($result) {

                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>" .
                                "<th scope='row'>{$row['id']} </td>" .
                                "<td> {$row['nome']} </td>" .
                                "<td> {$row['email']} </td>" .
                                "<td> {$row['master']} </td>" .
                                "<td>
                                    <a href='colupdate.php?updateid={$row["id"]}' class='btn-solid theme-warning'>Alterar</a>
                                     <a href='coldelete.php?deleteid={$row["id"]}' class='btn-solid theme-danger'>Excluir</a>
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
