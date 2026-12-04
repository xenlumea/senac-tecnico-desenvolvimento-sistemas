<?php
include('verifica_login.php');
?>

<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>
    <link rel="stylesheet" href="./assets/css/menu.css">
    <title>Menu - Experiência Viva</title>
</head>

<body class=" container min-vh-100 d-flex flex-column   bg-subtle-info ">

    <header
        class="d-flex align-items-center justify-content-around p-5 my-5 bg-white  border border-2 rounded-5 border-black ">
        <div style="max-width: 50px">
            <img src="./assets/img/logo/logo600px.jpg" class="img-fluid rounded-circle" />
        </div>
        <div>
            <h1>Colaborador</h1>
        </div>
        <div>
            <a href="./menu.php" class="btn-solid theme-warning">Sair</a>
        </div>
    </header>

    <main>
        <div
            class="d-flex align-items-center justify-content-around p-5 my-4 bg-white  border border-2 rounded-5 border-black ">

            <div class="input-group w-50">
                <label for="pesquisar" class="input-group-text">
                    <img src="./assets/img/icons/search.svg" alt="Icone Lupa">
                </label>

                <input type="text" class="form-control" id="pesquisar" name="pesquisar"
                    placeholder="Pesquisa parcial" />
            </div>

            <button class="m-1  btn-solid theme-success" type="submit" name="submit">Consultar</button>

            <a class="m-1  btn-solid theme-primary" href="./colinsert.php">Incluir</a>

            <a class="m-1  btn-solid theme-warning" href="./colselect.php">Limpar</a>

        </div>

        <div class="border border-2 rounded-5 border-black" style="overflow: hidden;">
            <table class="table table-striped p-0 m-0">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">First</th>
                        <th scope="col">Last</th>
                        <th scope="col">Handle</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Mark</td>
                        <td>Otto</td>
                        <td>@mdo</td>
                    </tr>
                    <tr>
                        <th scope="row">2</th>
                        <td>Jacob</td>
                        <td>Thornton</td>
                        <td>@fat</td>
                    </tr>
                    <tr>
                        <th scope="row">3</th>
                        <td>John</td>
                        <td>Doe</td>
                        <td>@social</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <!--
    <main class=" bg-warning p-5 border border-2 rounded-5 border-black">

        <h3 class="text-center">
            <?php
            echo 'Bem-vindo, ' .  $_SESSION['nome'] . '!';
            ?>
        </h3>

        <div id="link-container" class="container d-flex flex-wrap gap-3 justify-content-evenly border border-1 border-black rounded-5 p-5 bg-subtle-info my-5">
            <a href="" class="border rounded-5 p-5 bg-white ">
                <img class="  img-fluid" src="./assets/img/icons/cracha.png">
                <div class="p-2"> Colaborador </div>
            </a>

            <a href="" class="border border-2  rounded-5 p-5 bg-white ">
                <img class="  img-fluid" src="./assets/img/icons/local.png">
                <div class="p-2"> Local </div>
            </a>

            <a href="" class="border border-2  rounded-5 p-5 bg-white ">
                <img class="  img-fluid" src="./assets/img/icons/atividades.png">
                <div class="p-2"> Atividade </div>
            </a>

            <a href="" class="border border-2  rounded-5 p-5 bg-white ">
                <img class="  img-fluid" src="./assets/img/icons/pessoas.png">
                <div class="p-2"> Participante </div>
            </a>

            <a href="" class="border border-2  rounded-5 p-5 bg-white ">
                <img class="  img-fluid" src="./assets/img/icons/inscricao.png">
                <div class="p-2"> Inscrição </div>
            </a>
        </div>

        <div class="container d-flex  justify-content-center">

            <a href="logout.php" class="btn-solid theme-danger">Logout</a>

        </div>
    </main>
-->
</body>

</html>
