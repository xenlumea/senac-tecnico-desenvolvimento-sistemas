 <!doctype html>
 <html lang="pt-br">

 <head>
     <meta charset="UTF-8" />
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
     <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
     </script>
     <link rel="stylesheet" href="./assets/css/colinsert.css">
     <title>Inserir</title>
 </head>

 <body class=" container min-vh-100 d-flex flex-column   bg-subtle-info py-5 ">

     <header class="d-flex align-items-center justify-content-around p-5 mb-5 bg-white  border border-2 rounded-5 border-black ">
         <h2 class="text-center">Incluir usuário</h2>

     </header>

     <main>

         <div class="p-5 my-4 bg-white  border border-2 rounded-5 border-black ">

             <form method="post">
                 <div class="d-flex flex-column gap-5 align-items-center  ">
                     <div class="row g-3 align-items-center">
                         <div class="col-auto ">
                             <label for="nome" class="col-form-label ">NOME: </label>
                         </div>
                         <div class="col-auto">
                             <input type="text" id="nome" class="form-control">
                         </div>
                     </div>

                     <div class="row g-3 align-items-center">
                         <div class="col-auto">
                             <label for="email" class="col-form-label">EMAIL: </label>
                         </div>
                         <div class="col-auto">
                             <input type="email" id="email" class="form-control">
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
                             <select class="form-control" id="opcao">
                                 <option>Selecione...</option>
                                 <option value="1">SIM</option>
                                 <option value="2">NÃO</option>

                             </select>
                         </div>
                     </div>
                     <div>
                         <a class="  btn-solid theme-success" href="./colselect.php">Voltar</a>
                         <button class="  btn-solid theme-success" type="submit" name="submit">Adicionar</button>
                     </div>
                 </div>
             </form>

         </div>

     </main>

 </body>

 </html>
