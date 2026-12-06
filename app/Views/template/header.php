<?php
/**
 * Cabecera común: <head>, barra superior y apertura del contenido de la página.
 *
 * @var string|null $titulo  Título de la página
 * @var array       $migas   Ruta de navegación: ['Texto' => 'url' | null]
 */
$titulo   = $titulo ?? 'Sistema de RRHH';
$migas    = $migas ?? [];
$nombre   = trim($fullname ?? '') ?: 'Usuario';
$iniciales = mb_strtoupper(mb_substr($name ?? $nombre, 0, 1) . mb_substr(session('apellidos') ?? '', 0, 1));
$roles    = ['1' => 'Administrador', '2' => 'Secretaria', '3' => 'Maestro', '4' => 'Trabajador'];
$v        = static fn (string $ruta): string => base_url($ruta) . '?v=' . @filemtime(FCPATH . $ruta);
?>
<!DOCTYPE html>
<html dir="ltr" lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= csrf_meta() ?>
    <title><?= esc($titulo) ?> · Hospital Honorio Delgado</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon.png') ?>">

    <link href="<?= base_url('dist/css/style.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/libs/fullcalendar/dist/fullcalendar.min.css') ?>" rel="stylesheet">
    <link href="<?= $v('assets/css/hospital.css') ?>" rel="stylesheet">

    <script>window.APP = <?= json_encode(['baseUrl' => rtrim(base_url(), '/') . '/'], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;</script>
    <script src="<?= base_url('assets/libs/jquery/dist/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/popper.js/dist/umd/popper.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/bootstrap/dist/js/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/moment/min/moment.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/fullcalendar/dist/fullcalendar.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.all.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/vue/vue.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/axios/axios.min.js') ?>"></script>
    <script src="<?= $v('assets/js/hospital.js') ?>"></script>
</head>
<body>
<div class="preloader">
    <div class="lds-ripple"><div class="lds-pos"></div><div class="lds-pos"></div></div>
</div>
<div id="main-wrapper">
    <header class="topbar">
        <nav class="navbar top-navbar navbar-expand-md navbar-light">
            <div class="navbar-header">
                <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)" aria-label="Menú">
                    <i class="ti-menu ti-close"></i>
                </a>
                <div class="navbar-brand">
                    <a href="<?= site_url('dashboard') ?>" class="logo" title="Ir al inicio">
                        <span class="marca-escudo logo-icon">
                            <img src="<?= base_url('assets/images/logo-icon.png') ?>" alt="Hospital Regional Honorio Delgado">
                        </span>
                        <span class="marca-texto logo-text">
                            <strong>Honorio Delgado</strong>
                            <small>Sistema de RRHH</small>
                        </span>
                    </a>
                </div>
                <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)" data-toggle="collapse"
                   data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Opciones">
                    <i class="ti-more"></i>
                </a>
            </div>
            <div class="navbar-collapse collapse" id="navbarSupportedContent">
                <ul class="navbar-nav float-left mr-auto">
                    <li class="nav-item d-none d-md-block">
                        <a class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)" data-sidebartype="mini-sidebar" title="Contraer / expandir menú">
                            <i class="mdi mdi-menu font-24"></i>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav float-right">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle waves-effect waves-dark d-flex align-items-center" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="usuario-avatar"><?= esc($iniciales ?: 'U') ?></span>
                            <span class="ml-2 d-none d-sm-inline-block text-left" style="line-height:1.2">
                                <span class="font-medium d-block"><?= esc($nombre) ?></span>
                                <small class="text-muted"><?= esc($roles[(string) ($tipo ?? '')] ?? 'Usuario') ?></small>
                            </span>
                            <i class="mdi mdi-chevron-down ml-1"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right user-dd animated flipInY">
                            <span class="with-arrow"><span class="bg-primary"></span></span>
                            <div class="d-flex no-block align-items-center p-15 bg-primary text-white m-b-10">
                                <span class="usuario-avatar grande"><?= esc($iniciales ?: 'U') ?></span>
                                <div class="m-l-10">
                                    <h4 class="m-b-0 text-white"><?= esc($nombre) ?></h4>
                                    <p class="m-b-0 usuario-rol"><?= esc($email ?? '') ?></p>
                                </div>
                            </div>
                            <a class="dropdown-item" href="<?= site_url('login/logout') ?>">
                                <i class="fa fa-power-off m-r-5 m-l-5"></i> Cerrar sesión
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
