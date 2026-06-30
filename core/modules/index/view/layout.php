<!doctype html>
<html lang="es">

<head>

<meta charset="utf-8">

<title>SABERES | Gestión Educativa</title>

<meta name="viewport"
content="width=device-width, initial-scale=1">

<meta name="title"
content="SABERES | Gestión Educativa">

<meta name="author"
content="Guillermo">

<meta name="description"
content="Sistema de Gestión Educativa SABERES">

<link rel="preload"
href="dist/css/adminlte.css"
as="style">

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css">

<link
rel="stylesheet"
href="dist/css/adminlte.css">

<style>

.brand-text{

font-weight:600;

font-size:18px;

}

.text-saberes{

color:#2E7D32;

font-weight:600;

}

.nav-header{

color:#7CB342 !important;

font-weight:600;

}

.nav-link:hover{

background:#214f25 !important;

}

.app-header{

border-bottom:1px solid #e7e7e7;

}

</style>

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

<nav class="app-header navbar navbar-expand bg-body">

<div class="container-fluid">

<ul class="navbar-nav">

<li class="nav-item">

<a

class="nav-link"

data-lte-toggle="sidebar"

href="#"

role="button">

<i class="bi bi-list"></i>

</a>

</li>

<li class="nav-item d-none d-md-block">

<a class="nav-link">

<b>

SABERES

</b>

<span class="text-success">

| Sistema de Gestión Educativa

</span>

</a>

</li>

</ul>

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<span

class="nav-link text-success fw-semibold">

Organiza hoy, transforma mañana

</span>

</li>

</ul>

</div>

</nav>

<?php if(isset($_SESSION['user_cedula'])){ ?>

<aside class="app-sidebar bg-body-secondary shadow"
data-bs-theme="dark">

<div class="sidebar-brand">

<a href="./index.php"

class="brand-link">

<img

src="uploads/img/logo_saberes.png"

alt="SABERES"

class="brand-image opacity-75 shadow"

>

<span class="brand-text">

SABERES

</span>

</a>

</div>

<div class="sidebar-wrapper">

<nav class="mt-2">

<ul

class="nav sidebar-menu flex-column"

data-lte-toggle="treeview"

role="menu"

data-accordion="false">

<li class="nav-header">

SABERES

</li>

<li class="nav-item menu-open">

<a href="#"

class="nav-link active">

<i class="nav-icon bi bi-house-fill"></i>

<p>

INICIO

<i class="nav-arrow bi bi-chevron-right"></i>

</p>

</a>

<ul class="nav nav-treeview">

<li class="nav-item">

<a href="./?view=index"
class="nav-link">

<i class="bi bi-speedometer2 nav-icon"></i>

<p>Dashboard</p>

</a>

</li>

</ul>

</li>

<li class="nav-item">

<a href="#"

class="nav-link">

<i class="nav-icon bi bi-mortarboard-fill"></i>

<p>

Académico

<i class="nav-arrow bi bi-chevron-right"></i>

</p>

</a>

<ul class="nav nav-treeview">

<li class="nav-item">

<a href="./?view=estudiantes"

class="nav-link">

<i class="bi bi-circle nav-icon"></i>

<p>Estudiantes</p>

</a>

</li>

<li class="nav-item">

<a href="./?view=docentes"

class="nav-link">

<i class="bi bi-circle nav-icon"></i>

<p>Docentes</p>

</a>

</li>

<li class="nav-item">

<a href="./?view=asignaturas"

class="nav-link">

<i class="bi bi-circle nav-icon"></i>

<p>Asignaturas</p>

</a>

</li>

</ul>

</li>

<li class="nav-item">

<a href="#"

class="nav-link">

<i class="nav-icon bi bi-journal-check"></i>

<p>

Matrículas

<i class="nav-arrow bi bi-chevron-right"></i>

</p>

</a>

<ul class="nav nav-treeview">

<li class="nav-item">

<a href="./?view=matriculas"

class="nav-link">

<i class="bi bi-circle nav-icon"></i>

<p>Nueva matrícula</p>

</a>

</li>

<li class="nav-item">

<a href="./?view=historial"

class="nav-link">

<i class="bi bi-circle nav-icon"></i>

<p>Historial</p>

</a>

</li>

</ul>

</li>

<li class="nav-item">

<a href="#"

class="nav-link">

<i class="nav-icon bi bi-bar-chart-fill"></i>

<p>

Reportes

<i class="nav-arrow bi bi-chevron-right"></i>

</p>

</a>

<ul class="nav nav-treeview">

<li class="nav-item">

<a href="./?view=notas"

class="nav-link">

<i class="bi bi-circle nav-icon"></i>

<p>Notas</p>

</a>

</li>

<li class="nav-item">

<a href="./?view=asistencia"

class="nav-link">

<i class="bi bi-circle nav-icon"></i>

<p>Asistencia</p>

</a>

</li>

</ul>

</li>

<li class="nav-header">

CUENTA

</li>

<li class="nav-item">

<a href="./?view=perfil"

class="nav-link">

<i class="nav-icon bi bi-person-circle"></i>

<p>

Perfil

</p>

</a>

</li>

<li class="nav-item">

<a href="./?view=logout"

class="nav-link">

<i class="nav-icon bi bi-box-arrow-right"></i>

<p>

Salir

</p>

</a>

</li>

</ul>

</nav>

</div>

</aside>

<?php } ?>

<main class="app-main">

<div class="app-content-header">

<div class="container-fluid">

<div class="row">

<div class="col-sm-6">

<?php if(isset($_SESSION['user_cedula'])){ ?>

<h3 class="mb-0">

Sistema SABERES

</h3>

</div>

<div class="col-sm-6">

<ol class="breadcrumb float-sm-end">

<li class="breadcrumb-item">

Inicio

</li>

<li class="breadcrumb-item active">

SABERES

</li>

</ol>

</div>

</div>

</div>

</div>

<?php } ?>

<div class="app-content">

<div class="container">

<?php

if(isset($_SESSION['user_cedula'])){

    View::load("index");

}else{

    View::load("login");

}

?>

</div>

</div>

</main>

<!--end::App Main-->

<footer class="app-footer">

<div class="float-end d-none d-sm-inline">

Organiza hoy, transforma mañana

</div>

<strong>

SABERES © 2026

</strong>

Sistema de Gestión Educativa

</footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>

<script src="dist/js/adminlte.js"></script>

<script>

const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';

const Default = {

scrollbarTheme: 'os-theme-light',

scrollbarAutoHide: 'leave',

scrollbarClickScroll: true

};

document.addEventListener("DOMContentLoaded", function(){

const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

if(sidebarWrapper){

OverlayScrollbars(

sidebarWrapper,

Default

);

}

});

</script>

</body>

</html>