<?php
/**
 * Apertura del área de contenido con título y ruta de navegación.
 *
 * @var string $titulo
 * @var array  $migas  ['Texto' => 'ruta' | null]
 */
?>
<div class="page-wrapper">
    <div class="page-breadcrumb">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="page-title"><?= esc($titulo ?? '') ?></h4>
                <?php if (! empty($migas)): ?>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Inicio</a></li>
                            <?php foreach ($migas as $texto => $ruta): ?>
                                <?php if ($ruta): ?>
                                    <li class="breadcrumb-item"><a href="<?= site_url($ruta) ?>"><?= esc($texto) ?></a></li>
                                <?php else: ?>
                                    <li class="breadcrumb-item active" aria-current="page"><?= esc($texto) ?></li>
                                <?php endif ?>
                            <?php endforeach ?>
                        </ol>
                    </nav>
                <?php endif ?>
            </div>
        </div>
    </div>
    <div class="container-fluid">
