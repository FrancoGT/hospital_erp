<?php
/**
 * Gestión de turnos de un trabajador (Vue + FullCalendar 3).
 *
 * @var object $trabajador
 * @var list<string> $horarios  Horarios disponibles (los dobles llevan " | ")
 */
$t = $trabajador;
$ficha = [
    'Código'               => $t->codigo_persona,
    'Documento'            => $t->tipo_documento . ' ' . $t->nro_documento,
    'Cargo'                => $t->cargo,
    'Área'                 => $t->area,
    'Departamento laboral' => $t->departamento_laboral,
    'Actividad'            => $t->actividad,
    'Tipo de programación' => $t->tipo_programacion,
    'Nivel remunerativo'   => $t->nivel_remunativo,
];
?>
<div id="gestion-turnos" class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <span class="usuario-avatar mr-3" style="width:52px;height:52px;font-size:20px">
                        <?= esc(mb_strtoupper(mb_substr($t->nombres, 0, 1) . mb_substr($t->apellido_paterno, 0, 1))) ?>
                    </span>
                    <div>
                        <h5 class="mb-0"><?= esc($t->nombres) ?></h5>
                        <small class="text-muted"><?= esc($t->apellido_paterno . ' ' . $t->apellido_materno) ?></small>
                    </div>
                </div>
                <dl class="ficha mb-0">
                    <?php foreach ($ficha as $etiqueta => $valor): ?>
                        <dt><?= esc($etiqueta) ?></dt>
                        <dd><?= esc($valor !== '' ? $valor : '—') ?></dd>
                    <?php endforeach ?>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="barra-herramientas">
                    <ul class="nav nav-pills">
                        <li class="nav-item"><a class="nav-link" :class="{active: vista === 'lista'}" href="#" @click.prevent="vista = 'lista'"><i class="mdi mdi-format-list-bulleted mr-1"></i>Lista</a></li>
                        <li class="nav-item"><a class="nav-link" :class="{active: vista === 'calendario'}" href="#" @click.prevent="mostrarCalendario"><i class="mdi mdi-calendar mr-1"></i>Calendario</a></li>
                    </ul>
                    <button type="button" class="btn btn-primary" @click="nuevo()"><i class="mdi mdi-plus mr-1"></i>Asignar turno</button>
                </div>

                <div v-show="vista === 'lista'">
                    <div class="table-responsive">
                        <table class="table table-hover tabla-hospital mb-0">
                            <thead>
                            <tr><th>Fecha</th><th>Horario</th><th>Tipo</th><th class="text-right">Acciones</th></tr>
                            </thead>
                            <tbody>
                            <tr is="estado-tabla" :cargando="cargando" :vacio="!turnos.length" :columnas="4" texto="Este trabajador aún no tiene turnos asignados."></tr>
                            <tr v-for="tu in turnos" :key="tu.id" v-cloak>
                                <td><span class="font-medium">{{ fecha(tu.dia_turno) }}</span></td>
                                <td>{{ tu.hora_entrada }} – {{ tu.hora_salida }}</td>
                                <td><span class="badge badge-info badge-turno" v-if="tu.tipo">{{ tu.tipo }}</span><span class="text-muted" v-else>—</span></td>
                                <td class="acciones">
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-icono" title="Editar" @click="editar(tu)"><i class="mdi mdi-pencil"></i></button>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-icono" title="Dar de baja" @click="eliminar(tu)"><i class="mdi mdi-delete"></i></button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div v-show="vista === 'calendario'">
                    <p class="text-muted small mb-2"><i class="mdi mdi-information-outline"></i> Haga clic en un día para asignar un turno o en un turno para editarlo.</p>
                    <div ref="calendario"></div>
                </div>
            </div>
        </div>
    </div>

    <modal-form :visible="modal" :titulo="form.id_turno ? 'Editar turno' : 'Asignar turno'" @cerrar="modal = false">
        <form id="form-turno" @submit.prevent="guardar" novalidate>
            <div class="form-group">
                <label for="dia_turno" class="requerido">Fecha</label>
                <input id="dia_turno" type="date" class="form-control" v-model="form.dia_turno" :class="{'is-invalid': errores.dia_turno}">
                <campo-error :error="errores.dia_turno"></campo-error>
            </div>
            <div class="form-group mb-0">
                <label for="info_horario" class="requerido">Horario</label>
                <select id="info_horario" class="custom-select" v-model="form.info_horario" :class="{'is-invalid': errores.info_horario}">
                    <option value="">Seleccione…</option>
                    <option v-for="h in horariosDisponibles" :key="h" :value="h">{{ h }}{{ h.indexOf('|') !== -1 ? '  (dos turnos)' : '' }}</option>
                </select>
                <campo-error :error="errores.info_horario"></campo-error>
                <small class="form-text text-muted" v-if="!form.id_turno">Los horarios dobles crean dos turnos el mismo día.</small>
            </div>
        </form>
        <template v-slot:pie>
            <button type="button" class="btn btn-light" @click="modal = false">Cancelar</button>
            <button type="submit" form="form-turno" class="btn btn-primary" :disabled="guardando">
                <span v-if="guardando" class="spinner-border spinner-border-sm mr-1" role="status"></span>Guardar
            </button>
        </template>
    </modal-form>
</div>
<script>
    new Vue({
        el: '#gestion-turnos',
        data: {
            trabajadorId: <?= (int) $t->id ?>,
            horarios: <?= json_encode($horarios, JSON_UNESCAPED_UNICODE) ?>,
            turnos: [],
            cargando: true,
            vista: 'lista',
            calendarioListo: false,
            modal: false,
            guardando: false,
            form: { id_turno: '', dia_turno: '', info_horario: '' },
            errores: {}
        },
        computed: {
            /** Al editar solo se permiten horarios simples (un turno = un tramo). */
            horariosDisponibles: function () {
                if (!this.form.id_turno) { return this.horarios; }
                return this.horarios.filter(function (h) { return h.indexOf('|') === -1; });
            }
        },
        created: function () { this.cargar(); },
        methods: {
            cargar: function () {
                var self = this;
                self.cargando = true;
                return axios.get('turno/listar/' + self.trabajadorId).then(function (r) {
                    self.turnos = r.data;
                    if (self.calendarioListo) { $(self.$refs.calendario).fullCalendar('refetchEvents'); }
                }).catch(Hospital.errores).then(function () { self.cargando = false; });
            },
            fecha: function (iso) {
                return moment(iso, 'YYYY-MM-DD').format('ddd DD/MM/YYYY');
            },
            nuevo: function (dia) {
                this.form = { id_turno: '', dia_turno: dia || moment().format('YYYY-MM-DD'), info_horario: '' };
                this.errores = {};
                this.modal = true;
            },
            editar: function (tu) {
                this.form = { id_turno: tu.id, dia_turno: tu.dia_turno, info_horario: tu.info_horario };
                this.errores = {};
                this.modal = true;
            },
            guardar: function () {
                var self = this;
                var editando = !!self.form.id_turno;
                var url = editando ? 'turno/actualizar_turno_asistencial' : 'turno/guardar_turno_asistencial';
                var datos = editando
                    ? { id_turno: self.form.id_turno, dia_turno: self.form.dia_turno, info_horario: self.form.info_horario }
                    : { id: self.trabajadorId, dia_turno: self.form.dia_turno, info_horario: self.form.info_horario };
                self.guardando = true;
                self.errores = {};
                Hospital.post(url, datos).then(function (r) {
                    self.modal = false;
                    Hospital.aviso(r.data.mensaje);
                    return self.cargar();
                }).catch(function (e) {
                    self.errores = Hospital.errores(e);
                }).then(function () { self.guardando = false; });
            },
            eliminar: function (tu) {
                var self = this;
                Hospital.confirmar('¿Dar de baja el turno del ' + self.fecha(tu.dia_turno) + '?', tu.info_horario).then(function (ok) {
                    if (!ok) { return; }
                    Hospital.post('turno/eliminar_turno_asistencial/' + tu.id).then(function (r) {
                        Hospital.aviso(r.data.mensaje);
                        return self.cargar();
                    }).catch(Hospital.errores);
                });
            },
            mostrarCalendario: function () {
                var self = this;
                self.vista = 'calendario';
                self.$nextTick(function () {
                    var $cal = $(self.$refs.calendario);
                    if (self.calendarioListo) { $cal.fullCalendar('render'); return; }
                    self.calendarioListo = true;
                    $cal.fullCalendar({
                        header: { left: 'prev,next today', center: 'title', right: 'month,listMonth' },
                        buttonText: { today: 'Hoy', month: 'Mes', list: 'Lista' },
                        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                        dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                        dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                        firstDay: 1,
                        height: 'auto',
                        noEventsMessage: 'Sin turnos en este periodo',
                        events: APP.baseUrl + 'turno/json_events_asistencial/' + self.trabajadorId,
                        dayClick: function (dia) { self.nuevo(dia.format('YYYY-MM-DD')); },
                        eventClick: function (evento) {
                            var tu = self.turnos.filter(function (x) { return String(x.id) === String(evento.id); })[0];
                            if (tu) { self.editar(tu); }
                        }
                    });
                });
            }
        }
    });
</script>
