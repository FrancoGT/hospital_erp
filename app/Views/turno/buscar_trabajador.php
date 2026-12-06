<div id="turnos" class="card">
    <div class="card-body">
        <div class="barra-herramientas">
            <div class="buscador">
                <i class="mdi mdi-magnify"></i>
                <input type="search" class="form-control" v-model="busqueda" placeholder="Buscar trabajador por nombre, código o documento…" aria-label="Buscar">
            </div>
            <small class="text-muted">Elija un trabajador para asignar o modificar sus turnos.</small>
        </div>
        <div class="table-responsive">
            <table class="table table-hover tabla-hospital mb-0">
                <thead>
                <tr>
                    <th>Código</th>
                    <th>Trabajador</th>
                    <th>Documento</th>
                    <th>Cargo / Área</th>
                    <th class="text-right">Turnos</th>
                </tr>
                </thead>
                <tbody>
                <tr is="estado-tabla" :cargando="cargando" :vacio="!filtrados.length" :columnas="5"
                    :texto="busqueda ? 'No hay trabajadores que coincidan con la búsqueda.' : 'No hay trabajadores registrados.'"></tr>
                <tr v-for="t in visibles" :key="t.id" v-cloak>
                    <td class="text-muted">{{ t.codigo_persona }}</td>
                    <td class="font-medium">{{ t.apellido_paterno }} {{ t.apellido_materno }}, {{ t.nombres }}</td>
                    <td><span class="badge badge-light">{{ t.tipo_documento }}</span> {{ t.nro_documento }}</td>
                    <td>{{ t.cargo }}<br><small class="text-muted">{{ t.area }}</small></td>
                    <td class="acciones">
                        <a :href="url('turno/gestionar_turno/' + t.id)" class="btn btn-sm btn-success">
                            <i class="mdi mdi-calendar-clock mr-1"></i>Gestionar
                        </a>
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
        el: '#turnos',
        mixins: [Hospital.mixinListado],
        created: function () { this.cargarDesde('personal/listar'); },
        methods: {
            url: function (ruta) { return APP.baseUrl + ruta; }
        }
    });
</script>
