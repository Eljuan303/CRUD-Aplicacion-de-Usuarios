<?php

require_once('conexion.php');

$ID = $_GET['ID'];

if($_SERVER ['REQUEST_METHOD'] === 'POST'){

$Nombre=($_POST['Nombre']??'');
$Correo=($_POST['Correo']??'');
$Telefono=($_POST['Telefono']??'');
$Fecha_de_nacimiento=($_POST['Fecha_de_nacimiento']??'');

$query = $conn->prepare("UPDATE usuarios SET Nombre=:Nombre, Correo=:Correo, Telefono=:Telefono, Fecha_de_nacimiento=:Fecha_de_nacimiento WHERE ID=:ID");

$query-> bindParam(':Nombre', $Nombre);
$query-> bindParam(':Correo', $Correo);
$query-> bindParam(':Telefono', $Telefono);
$query-> bindParam(':Fecha_de_nacimiento', $Fecha_de_nacimiento);
$query-> bindParam(':ID', $ID);

$query->execute();

header ('Location:index.php');

exit;

}

?>




<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
 <title class="text-center">APLICACION_303</title> 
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
        <br><br>
<h1 class="text-center">APLICACION_303</h1>
<h3 class="text-center">Edición de usuarios</h3>
<br> <br>
<form action="" method="post">

<div class="mb-3">
    <label for="Nombres" class="form-label">Nombre</label>
    <input
        type="text"
        class="form-control"
        name="Nombre"
        id="Nombre"
        aria-describedby="helpId"
        placeholder="Digíte su nombre completo" required
    />
</div>

<div class="mb-3">
    <label for="Correo" class="form-label">Correo</label>
    <input
        type="text"
        class="form-control"
        name="Correo"
        id="Correo"
        aria-describedby="helpId"
        placeholder="Digíte su correo electrónico" required
    />    
</div>

<div class="mb-3">
    <label for="Telefono" class="form-label">Teléfono</label>
    <input
        type="text"
        class="form-control"
        name="Telefono"
        id="Telefono"
        aria-describedby="helpId"
        placeholder="Diíte su número telefónico" required
    />    
</div>

<div class="mb-3">
    <label for="Fecha_de_nacimiento" class="form-label">Fecha de nacimiento</label>
    <input
        type="text"
        class="form-control"
        name="Fecha_de_nacimiento"
        id="Fecha_de_nacimiento"
        aria-describedby="helpId"
        placeholder="Digíte su fecha de nacimiento" required
    />    
</div>

<div>

<button
    type="submit"
    class="btn btn-primary"
>
Actualizar
</button>

<a
    name=""
    id=""
    class="btn btn-danger"
    href="index.php"
    role="button"
    >Cancelar</a
>


</div>


</form>
      <br> <br>      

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