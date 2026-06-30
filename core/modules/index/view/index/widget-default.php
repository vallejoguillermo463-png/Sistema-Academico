<?php

UserData::verificaSession();

date_default_timezone_set("America/Bogota");

if(session_status()==PHP_SESSION_NONE){
session_start();
}

$roles = "";

if(!empty($_SESSION['roles'])){
$roles = implode(", ",$_SESSION['roles']);
}else{
$roles = "Sin roles asignados";
}

$rolactual = $_SESSION['user_rol'];

?>

<div class="container-fluid">

<div class="row mb-4">

<div class="col-md-12">

<?php

$usuario = $_SESSION['user_apenom'];
$rol = $_SESSION['user_rol'];

?>

<h1 class="display-5 fw-bold text-success">

Bienvenido, <?php echo $usuario; ?>

</h1>

<h4 class="text-secondary">

Sistema de Gestión Educativa Integral

</h4>

<p class="mt-3">

<b>Rol actual:</b>

<?php echo $rol; ?>

</p>

<hr>

</div>

</div>


<div class="row">

<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<i class="bi bi-mortarboard-fill text-success fs-1"></i>

<h2 class="mt-2">

120

</h2>

<p>

Estudiantes

</p>

</div>

</div>

</div>


<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<i class="bi bi-person-workspace text-primary fs-1"></i>

<h2 class="mt-2">

18

</h2>

<p>

Docentes

</p>

</div>

</div>

</div>



<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<i class="bi bi-book-fill text-warning fs-1"></i>

<h2 class="mt-2">

42

</h2>

<p>

Asignaturas

</p>

</div>

</div>

</div>



<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<i class="bi bi-journal-check text-danger fs-1"></i>

<h2 class="mt-2">

95

</h2>

<p>

Matrículas

</p>

</div>

</div>

</div>

</div>


<div class="row mt-4">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header bg-success text-white">

Actividad reciente

</div>

<div class="card-body">

<ul>

<li>Nueva matrícula registrada</li>

<li>Docente actualizado</li>

<li>Asignatura creada</li>

<li>Generación de reportes habilitada</li>

</ul>

</div>

</div>

</div>


<div class="col-md-4">

<div class="card shadow">

<div class="card-header bg-success text-white">

Información del usuario

</div>

<div class="card-body">

<p>

<b>Rol actual:</b>

<?php echo $rolactual; ?>

</p>

<p>

<b>Roles asignados:</b>

<?php echo $roles; ?>

</p>

</div>

</div>

</div>

</div>


<div class="row mt-4">

<div class="col-md-12">

<div class="card shadow">

<div class="card-header bg-success text-white">

Accesos rápidos

</div>

<div class="card-body">

<button class="btn btn-success">

Estudiantes

</button>

<button class="btn btn-primary">

Docentes

</button>

<button class="btn btn-warning">

Asignaturas

</button>

<button class="btn btn-danger">

Matrículas

</button>

<button class="btn btn-secondary">

Reportes

</button>

</div>

</div>

</div>

</div>

</div>
