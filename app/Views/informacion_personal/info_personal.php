<div id="personal" class="card">
    <div class="card-body">
        <div class="barra-herramientas">
            <div class="buscador">
                <i class="mdi mdi-magnify"></i>
                <input type="search" class="form-control" v-model="busqueda" placeholder="Buscar por nombre, código, documento, cargo…" aria-label="Buscar">
            </div>
            <a href="<?= site_url('personal/nuevo') ?>" class="btn btn-primary"><i class="mdi mdi-account-plus mr-1"></i>Nuevo trabajador</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover tabla-hospital mb-0">
                <thead>
                <tr>
                    <th>Código</th>
                    <th>Apellidos y nombres</th>
                    <th>Documento</th>
                    <th>Cargo / Área</th>
                    <th>Contacto</th>
                    <th class="text-right">Acciones</th>
                </tr>
                </thead>
                <tbody>
                <tr is="estado-tabla" :cargando="cargando" :vacio="!filtrados.length" :columnas="6"
                    :texto="busqueda ? 'No hay trabajadores que coincidan con la búsqueda.' : 'Aún no hay trabajadores registrados.'"></tr>
                <tr v-for="t in visibles" :key="t.id" v-cloak>
                    <td class="text-muted">{{ t.codigo_persona }}</td>
                    <td class="font-medium">{{ t.apellido_paterno }} {{ t.apellido_materno }}, {{ t.nombres }}</td>
                    <td><span class="badge badge-light">{{ t.tipo_documento }}</span> {{ t.nro_documento }}</td>
                    <td>{{ t.cargo }}<br><small class="text-muted">{{ t.area }}</small></td>
                    <td><small>{{ t.email }}<br>{{ t.celular }}</small></td>
                    <td class="acciones">
                        <a :href="url('turno/gestionar_turno/' + t.id)" class="btn btn-sm btn-outline-success btn-icono" title="Turnos"><i class="mdi mdi-calendar-clock"></i></a>
                        <a :href="url('personal/editar/' + t.id)" class="btn btn-sm btn-outline-primary btn-icono" title="Editar"><i class="mdi mdi-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-icono" title="Dar de baja" @click="eliminar(t)"><i class="mdi mdi-delete"></i></button>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <paginacion v-if="!cargando" :pagina="pagina" :total="filtrados.length" :por-pagina="porPagina" @cambiar="pagina = $event"></paginacion>
    </div>
</div>
<script>
    new Vue({
        el: '#personal',
        mixins: [Hospital.mixinListado],
        created: function () { this.cargar(); },
        methods: {
            url: function (ruta) { return APP.baseUrl + ruta; },
            cargar: function () { return this.cargarDesde('personal/listar'); },
            eliminar: function (t) {
                var self = this;
                Hospital.confirmar('¿Dar de baja a ' + t.nombres + ' ' + t.apellido_paterno + '?', 'Dejará de aparecer en las listas de personal y turnos.').then(function (ok) {
                    if (!ok) { return; }
                    Hospital.post('personal/eliminar/' + t.id).then(function (r) {
                        Hospital.aviso(r.data.mensaje);
                        return self.cargar();
                    }).catch(Hospital.errores);
                });
            }
        }
    });
</script>
