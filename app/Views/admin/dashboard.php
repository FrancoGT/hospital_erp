<?php $esAdmin = (string) ($tipo ?? '') === '1'; ?>
<div id="inicio">
    <div class="bienvenida">
        <h2>Bienvenido(a), <?= esc($name ?? '') ?></h2>
        <p class="mb-0">Hospital Regional Honorio Delgado · Sistema de Recursos Humanos</p>
    </div>

    <div class="row">
        <div class="col-sm-6 col-lg-3" v-for="d in datos" :key="d.clave">
            <a class="card tarjeta-dato text-decoration-none" :href="d.enlace">
                <div class="icono" :style="{background: d.fondo, color: d.color}"><i :class="d.icono"></i></div>
                <div>
                    <div class="valor">
                        <span v-if="cargando" class="spinner-border spinner-border-sm text-muted" role="status"></span>
                        <span v-else v-cloak>{{ resumen[d.clave] }}</span>
                    </div>
                    <div class="etiqueta">{{ d.texto }}</div>
                </div>
            </a>
        </div>
    </div>
</div>
<script>
    new Vue({
        el: '#inicio',
        data: {
            cargando: true,
            resumen: {},
            datos: <?= json_encode($esAdmin ? [
                ['clave' => 'trabajadores', 'texto' => 'Trabajadores activos', 'icono' => 'mdi mdi-account-multiple', 'color' => '#1e6fd9', 'fondo' => '#e3effd', 'enlace' => site_url('personal')],
                ['clave' => 'turnos_hoy', 'texto' => 'Turnos de hoy', 'icono' => 'mdi mdi-calendar-today', 'color' => '#2a9d5c', 'fondo' => '#e2f5ea', 'enlace' => site_url('turno')],
                ['clave' => 'turnos_semana', 'texto' => 'Turnos en 7 días', 'icono' => 'mdi mdi-calendar-range', 'color' => '#e67e22', 'fondo' => '#fdf0e2', 'enlace' => site_url('turno')],
                ['clave' => 'areas', 'texto' => 'Áreas activas', 'icono' => 'mdi mdi-hospital-building', 'color' => '#8e44ad', 'fondo' => '#f3e8f8', 'enlace' => site_url('area')],
            ] : [
                ['clave' => 'trabajadores', 'texto' => 'Trabajadores activos', 'icono' => 'mdi mdi-account-multiple', 'color' => '#1e6fd9', 'fondo' => '#e3effd', 'enlace' => site_url('turno_maestro')],
                ['clave' => 'turnos_hoy', 'texto' => 'Turnos de hoy', 'icono' => 'mdi mdi-calendar-today', 'color' => '#2a9d5c', 'fondo' => '#e2f5ea', 'enlace' => site_url('turno_maestro')],
                ['clave' => 'turnos_semana', 'texto' => 'Turnos en 7 días', 'icono' => 'mdi mdi-calendar-range', 'color' => '#e67e22', 'fondo' => '#fdf0e2', 'enlace' => site_url('turno_maestro')],
            ], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
        },
        created: function () {
            var self = this;
            axios.get('dashboard/resumen').then(function (r) {
                self.resumen = r.data;
            }).catch(Hospital.errores).then(function () {
                self.cargando = false;
            });
        }
    });
</script>
