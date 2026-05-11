<?php
//Commit 1

require_once('conexion.php');

$query = $conn->prepare("SELECT * FROM usuarios");
$query->execute();
$usuarios = $query->fetchALL();

?>




<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
      <title>APLICACION_303</title> 
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main class "container">
        <br><br/>
<h1 class="text-center" >APLICACION_303</h1>
<h3 class="text-center">Listado de usuarios</h3>
<br> <br>
<a
name=""
id=""
class="btn btn-primary"
href="crear.php"
role="button"
>Nuevo usuario
            </a>
      <br> <br>      
<div
    class="table-responsive"
>
    <table
        class="table table-bordered"
    >
        <thead>
            <tr>
                <th scope="col">ID </th>
                <th scope="col">Nombre </th>
                <th scope="col"> Correo </th>
                <th scope="col">Telefono</th>
                <th scope="col">Fecha de nacimiento</th>
                <th scope="col">Fecha de registro</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($usuarios as $usuario): ?>
            <tr>
             <td ><?php echo $usuario['ID'];  ?></td>
              <td><?php echo $usuario['Nombre'];  ?></td>
              <td><?php echo $usuario['Correo'];  ?></td>
             <td ><?php echo $usuario['Telefono'];  ?></td>
              <td><?php echo $usuario['Fecha_de_nacimiento']; ?></td>
              <td><?php echo $usuario['Fecha_de_registro']; ?></td>
          <td>
<a
name=""
id=""
class="btn btn-success"
href="editar.php?ID=<?php echo $usuario['ID']; ?>"
role="button"
>Editar
            </a>
            <a
name=""
id=""
class="btn btn-danger"
href="eliminar.php?ID=<?php echo $usuario['ID']; ?>"
role="button"
>Eliminar
            </a>

          </td>
            </td>
            </tr>

         <?php endforeach; ?>
        </tbody>
    </table>
</div>

        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
