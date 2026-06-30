<div class="row align-items-center mt-7">

<style>

.btn-success{
background:#2E7D32!important;
border-color:#2E7D32!important;
}

.btn-success:hover{
background:#256B28!important;
border-color:#1E5A21!important;
}

.logo-saberes{
max-width:420px;
}

.login-card{
max-width:550px;
width:100%;
margin-left:280px;
}

.contenido-login{

margin-left:220px;

}

</style>


<!-- LOGO -->

<div class="col-lg-6 text-center">

<img
src="uploads/img/logo_saberes.png"
class="img-fluid logo-saberes">

<h1 class="mt-4">

<b>SABERES</b>

</h1>

<h4 class="text-secondary">

Gestión Educativa

</h4>

<p class="text-success fs-5">

Organiza hoy, transforma mañana

</p>

</div>



<!-- LOGIN -->

<div class="col-lg-6">

<div class="card login-card card-outline card-success shadow-lg">

<div class="card-header">

<h2 class="fw-bold mb-0">

Sistema SABERES

</h2>

</div>


<div class="card-body">

<?php
if(isset($_SESSION['user_error']) &&
$_SESSION['user_error']!=null){
?>

<div class="alert alert-danger">

<i class="bi bi-x-circle-fill me-2"></i>

<strong>Error:</strong>

<?php echo $_SESSION['user_error']; ?>

</div>

<?php

$_SESSION['user_error']=null;

}

?>


<p class="login-box-msg">

Ingrese sus credenciales académicas

</p>


<form
action="./?action=processlogin"
method="post">


<div class="input-group mb-3">

<div class="form-floating">

<input

id="loginEmail"

type="text"

name="txtCedula"

class="form-control"

style="height:55px;">

<label>

Usuario

</label>

</div>

<div class="input-group-text">

<span class="bi bi-person-vcard-fill"></span>

</div>

</div>



<div class="input-group mb-3">

<div class="form-floating">

<input

id="loginPassword"

type="password"

name="txtPassword"

class="form-control"

style="height:55px;">

<label>

Contraseña

</label>

</div>

<div class="input-group-text">

<span class="bi bi-lock-fill"></span>

</div>

</div>



<div class="row align-items-center">

<div class="col-md-7">

<div class="form-check">

<input

class="form-check-input"

type="checkbox"

id="recordar">

<label

for="recordar"

class="form-check-label">

Mantener sesión iniciada

</label>

</div>

</div>



<div class="col-md-5">

<div class="d-grid">

<button

type="submit"

name="btn-login"

class="btn btn-success btn-lg">

Ingresar

</button>

</div>

</div>

</div>


</form>


<div class="mt-4">

<p class="mb-2">

<a href="#">

¿Olvidó su contraseña?

</a>

</p>

<p>

<a href="#">

Solicitar acceso institucional

</a>

</p>

</div>

</div>

</div>

</div>

</div>