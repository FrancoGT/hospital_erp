<?php
/**
 * Menú lateral según el rol del usuario (role_id en sesión).
 * Cada sección: título => lista de [texto, ruta, icono].
 */
$menus = [
    '1' => [
        ''           => [['Inicio', 'dashboard', 'mdi mdi-view-dashboard']],
        'Personal'   => [
            ['Trabajadores', 'personal', 'mdi mdi-account-multiple'],
            ['Turnos', 'turno', 'mdi mdi-calendar-clock'],
            ['Asistencia', 'asistencia', 'mdi mdi-clock'],
        ],
        'Catálogos'  => [
            ['Áreas', 'area', 'mdi mdi-hospital-building'],
            ['Departamentos', 'departamento', 'mdi mdi-domain'],
            ['Géneros', 'genero', 'mdi mdi-gender-male-female'],
            ['Grupos sanguíneos', 'grupo_sanguineo', 'mdi mdi-water'],
            ['Tipos de documento', 'tipo_documento', 'mdi mdi-account-card-details'],
        ],
    ],
    '2' => [
        ''         => [['Inicio', 'dashboard', 'mdi mdi-view-dashboard']],
        'Turnos'   => [['Maestro de turnos', 'turno_maestro', 'mdi mdi-calendar-clock']],
    ],
];
$menu = $menus[(string) session('tipo')] ?? $menus['2'];
?>
<aside class="left-sidebar">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav" class="p-t-10">
                <?php foreach ($menu as $seccion => $enlaces): ?>
                    <?php if ($seccion !== ''): ?>
                        <li class="nav-small-cap"><span class="hide-menu"><?= esc($seccion) ?></span></li>
                    <?php endif ?>
                    <?php foreach ($enlaces as [$texto, $ruta, $icono]):
                        $activo = url_is($ruta) || url_is($ruta . '/*'); ?>
                        <li class="sidebar-item<?= $activo ? ' selected' : '' ?>">
                            <a class="sidebar-link waves-effect waves-dark<?= $activo ? ' active' : '' ?>" href="<?= site_url($ruta) ?>">
                                <i class="<?= $icono ?>"></i><span class="hide-menu"><?= esc($texto) ?></span>
                            </a>
                        </li>
                    <?php endforeach ?>
                <?php endforeach ?>
            </ul>
        </nav>
    </div>
</aside>
