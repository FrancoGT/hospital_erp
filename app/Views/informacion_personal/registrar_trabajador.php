<?php
/**
 * Alta / edición de trabajador (Vue). Los datos se cargan y guardan con axios.
 *
 * @var int|null $id        Trabajador a editar (null = nuevo)
 * @var array    $opciones  Opciones fijas de los selectores
 */

// Campo => [etiqueta, tipo, columnas, requerido]
// Tipos: text, email, date, money, select, radio, sino
$secciones = [
    ['Datos personales', 'mdi mdi-account-card-details', [
        'codigo_persona'   => ['Código de persona', 'text', 3, true],
        'apellido_paterno' => ['Apellido paterno', 'text', 3, true],
        'apellido_materno' => ['Apellido materno', 'text', 3, true],
        'nombres'          => ['Nombres', 'text', 3, true],
        'tipo_documento'   => ['Tipo de documento', 'select', 3, true],
        'nro_documento'    => ['N.º de documento', 'text', 3, true],
        'fecha_nacimiento' => ['Fecha de nacimiento', 'date', 3, true],
        'estado_civil'     => ['Estado civil', 'select', 3, true],
        'grupo_sanguineo'  => ['Grupo sanguíneo', 'select', 3, true],
        'sexo'             => ['Sexo', 'radio', 9, true],
    ]],
    ['Contacto y domicilio', 'mdi mdi-phone', [
        'email'               => ['Correo electrónico', 'email', 4, true],
        'celular'             => ['Celular', 'text', 4, true],
        'telefono_referencia' => ['Teléfono de referencia', 'text', 4, true],
        'departamento'        => ['Departamento', 'select', 4, false],
        'provincia'           => ['Provincia', 'select', 4, false],
    ]],
    ['Información laboral', 'mdi mdi-briefcase', [
        'fecha_ingreso'        => ['Fecha de ingreso', 'date', 3, true],
        'tipo_programacion'    => ['Tipo de programación', 'select', 3, true],
        'regimen'              => ['Régimen', 'select', 3, true],
        'condicion_laboral'    => ['Condición laboral', 'select', 3, true],
        'cargo'                => ['Cargo', 'select', 4, true],
        'actividad'            => ['Actividad', 'select', 4, true],
        'componente'           => ['Componente', 'select', 4, true],
        'departamento_laboral' => ['Departamento laboral', 'select', 4, true],
        'area'                 => ['Área', 'select', 4, true],
        'tipo_laboral'         => ['Tipo laboral', 'select', 4, true],
        'nivel_remunativo'     => ['Nivel remunerativo', 'select', 3, true],
        'remuneracion'         => ['Remuneración', 'money', 3, true],
        'jefe_guardia'         => ['¿Jefe de guardia?', 'sino', 3, true],
        'especialista'         => ['¿Especialista?', 'sino', 3, true],
    ]],
];

// Selectores cuyas opciones vienen de los catálogos (petición asíncrona).
$catalogos = [
    'tipo_documento'       => 'tipo_documento/get_json_tipos_documento',
    'grupo_sanguineo'      => 'grupo_sanguineo/get_json_grupos_sanguineos',
    'departamento_laboral' => 'departamento/get_json_dep',
    'area'                 => 'area/get_json_areas',
    'sexo'                 => 'genero/get_json_generos',
];

$campos = [];
foreach ($secciones as [, , $lista]) {
    foreach ($lista as $campo => [$etiqueta, $tipo]) {
        $campos[$campo] = $tipo === 'sino' ? '0' : '';
    }
}
?>
<div id="trabajador">
    <div class="card" v-if="cargando">
        <div class="card-body text-center text-muted py-5">
            <span class="spinner-border spinner-border-sm mr-2" role="status"></span>Cargando formulario…
        </div>
    </div>

    <form v-else v-cloak @submit.prevent="guardar" novalidate>
        <?php foreach ($secciones as [$tituloSeccion, $icono, $lista]): ?>
            <div class="seccion-form">
                <h6><i class="<?= $icono ?>"></i><?= esc($tituloSeccion) ?></h6>
                <div class="row">
                    <?php foreach ($lista as $campo => [$etiqueta, $tipo, $cols, $requerido]):
                        $clase = 'col-md-6 col-lg-' . $cols . ' form-group'; ?>
                        <div class="<?= $clase ?>">
                            <?php if ($tipo === 'radio' || $tipo === 'sino'): ?>
                                <label class="d-block<?= $requerido ? ' requerido' : '' ?>"><?= esc($etiqueta) ?></label>
                                <div class="opciones-radio">
                                    <?php if ($tipo === 'sino'): ?>
                                        <div class="custom-control custom-radio" v-for="o in [{v: '1', t: 'Sí'}, {v: '0', t: 'No'}]" :key="o.v">
                                            <input type="radio" class="custom-control-input" :id="'<?= $campo ?>_' + o.v" :value="o.v" v-model="form.<?= $campo ?>">
                                            <label class="custom-control-label" :for="'<?= $campo ?>_' + o.v">{{ o.t }}</label>
                                        </div>
                                    <?php else: ?>
                                        <div class="custom-control custom-radio" v-for="(o, i) in opcionesDe('<?= $campo ?>')" :key="o">
                                            <input type="radio" class="custom-control-input" :id="'<?= $campo ?>_' + i" :value="o" v-model="form.<?= $campo ?>">
                                            <label class="custom-control-label" :for="'<?= $campo ?>_' + i">{{ o }}</label>
                                        </div>
                                    <?php endif ?>
                                </div>
                            <?php else: ?>
                                <label for="<?= $campo ?>"<?= $requerido ? ' class="requerido"' : '' ?>><?= esc($etiqueta) ?></label>
                                <?php if ($tipo === 'select'): ?>
                                    <select id="<?= $campo ?>" class="custom-select" v-model="form.<?= $campo ?>" :class="{'is-invalid': errores.<?= $campo ?>}">
                                        <option value=""><?= $requerido ? 'Seleccione…' : '— Ninguno —' ?></option>
                                        <option v-for="o in opcionesDe('<?= $campo ?>')" :key="o" :value="o">{{ o }}</option>
                                    </select>
                                <?php elseif ($tipo === 'money'): ?>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text">S/</span></div>
                                        <input id="<?= $campo ?>" type="number" min="0" step="0.01" class="form-control" v-model="form.<?= $campo ?>" :class="{'is-invalid': errores.<?= $campo ?>}">
                                    </div>
                                <?php else: ?>
                                    <input id="<?= $campo ?>" type="<?= $tipo ?>" class="form-control" autocomplete="off" v-model.trim="form.<?= $campo ?>" :class="{'is-invalid': errores.<?= $campo ?>}">
                                <?php endif ?>
                            <?php endif ?>
                            <campo-error :error="errores.<?= $campo ?>"></campo-error>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        <?php endforeach ?>

        <div class="card">
            <div class="card-body acciones-form">
                <a href="<?= site_url('personal') ?>" class="btn btn-light">Cancelar</a>
                <button type="submit" class="btn btn-primary" :disabled="guardando">
                    <span v-if="guardando" class="spinner-border spinner-border-sm mr-1" role="status"></span>
                    <i v-else class="mdi mdi-content-save mr-1"></i>{{ form.id ? 'Guardar cambios' : 'Registrar trabajador' }}
                </button>
            </div>
        </div>
    </form>
</div>
<script>
    new Vue({
        el: '#trabajador',
        data: {
            cargando: true,
            guardando: false,
            id: <?= json_encode($id) ?>,
            form: <?= json_encode(['id' => ''] + $campos) ?>,
            opciones: <?= json_encode($opciones, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>,
            errores: {}
        },
        created: function () {
            var self = this;
            var catalogos = <?= json_encode($catalogos, JSON_UNESCAPED_SLASHES) ?>;
            var peticiones = Object.keys(catalogos).map(function (campo) {
                return axios.get(catalogos[campo]).then(function (r) {
                    self.$set(self.opciones, campo, r.data.map(function (o) { return o.text; }));
                });
            });
            if (self.id) {
                peticiones.push(axios.get('personal/datos/' + self.id).then(function (r) {
                    Object.keys(self.form).forEach(function (k) {
                        if (r.data[k] !== undefined && r.data[k] !== null) { self.form[k] = String(r.data[k]); }
                    });
                }));
            }
            Promise.all(peticiones).catch(Hospital.errores).then(function () { self.cargando = false; });
        },
        methods: {
            /** Opciones del selector, incluyendo el valor guardado si ya no está en la lista. */
            opcionesDe: function (campo) {
                var lista = (this.opciones[campo] || []).slice();
                var actual = this.form[campo];
                if (actual && lista.indexOf(actual) === -1) { lista.push(actual); }
                return lista;
            },
            guardar: function () {
                var self = this;
                self.guardando = true;
                self.errores = {};
                Hospital.post('personal/guardar_trabajador', self.form).then(function (r) {
                    window.location.href = r.data.redirect;
                }).catch(function (e) {
                    self.errores = Hospital.errores(e);
                    self.guardando = false;
                    self.$nextTick(function () {
                        var error = document.querySelector('#trabajador .invalid-feedback');
                        if (error) { error.parentNode.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
                    });
                });
            }
        }
    });
</script>
