<?php
/**
 * Listado + alta/edición en modal para cualquier catálogo.
 *
 * @var string $segmento  Segmento de URL (area, genero…)
 * @var string $titulo    Título en plural
 * @var string $etiqueta  Nombre en singular
 */
?>
<div id="catalogo" class="card">
    <div class="card-body">
        <div class="barra-herramientas">
            <div class="buscador">
                <i class="mdi mdi-magnify"></i>
                <input type="search" class="form-control" v-model="busqueda" placeholder="Buscar <?= esc(mb_strtolower($titulo)) ?>…" aria-label="Buscar">
            </div>
            <button type="button" class="btn btn-primary" @click="nuevo">
                <i class="mdi mdi-plus mr-1"></i>Nuevo
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover tabla-hospital mb-0">
                <thead>
                <tr>
                    <th style="width:90px">Código</th>
                    <th>Nombre</th>
                    <th class="text-right">Acciones</th>
                </tr>
                </thead>
                <tbody>
                <tr is="estado-tabla" :cargando="cargando" :vacio="!filtrados.length" :columnas="3"
                    :texto="busqueda ? 'No hay resultados para la búsqueda.' : 'Aún no hay registros.'"></tr>
                <tr v-for="item in visibles" :key="item.id" v-cloak>
                    <td class="text-muted">{{ item.id }}</td>
                    <td>{{ item.nombre }}</td>
                    <td class="acciones">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-icono" title="Editar" @click="editar(item)"><i class="mdi mdi-pencil"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-icono" title="Dar de baja" @click="eliminar(item)"><i class="mdi mdi-delete"></i></button>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <paginacion v-if="!cargando" :pagina="pagina" :total="filtrados.length" :por-pagina="porPagina" @cambiar="pagina = $event"></paginacion>
    </div>

    <modal-form :visible="modal" :titulo="(form.id ? 'Editar ' : 'Nuevo(a) ') + etiqueta.toLowerCase()" @cerrar="modal = false">
        <form @submit.prevent="guardar" novalidate id="form-catalogo">
            <div class="form-group mb-0">
                <label for="nombre" class="requerido">Nombre</label>
                <input id="nombre" type="text" class="form-control" maxlength="255" autocomplete="off"
                       v-model="form.nombre" :class="{'is-invalid': errores.nombre}">
                <campo-error :error="errores.nombre"></campo-error>
            </div>
        </form>
        <template v-slot:pie>
            <button type="button" class="btn btn-light" @click="modal = false">Cancelar</button>
            <button type="submit" form="form-catalogo" class="btn btn-primary" :disabled="guardando">
                <span v-if="guardando" class="spinner-border spinner-border-sm mr-1" role="status"></span>Guardar
            </button>
        </template>
    </modal-form>
</div>
<script>
    new Vue({
        el: '#catalogo',
        mixins: [Hospital.mixinListado],
        data: {
            segmento: <?= json_encode($segmento) ?>,
            etiqueta: <?= json_encode($etiqueta, JSON_UNESCAPED_UNICODE) ?>,
            modal: false,
            guardando: false,
            form: { id: '', nombre: '' },
            errores: {}
        },
        created: function () { this.cargar(); },
        methods: {
            cargar: function () { return this.cargarDesde(this.segmento + '/listar'); },
            nuevo: function () {
                this.form = { id: '', nombre: '' };
                this.errores = {};
                this.modal = true;
            },
            editar: function (item) {
                this.form = { id: item.id, nombre: item.nombre };
                this.errores = {};
                this.modal = true;
            },
            guardar: function () {
                var self = this;
                self.errores = {};
                if (!self.form.nombre.trim()) {
                    self.$set(self.errores, 'nombre', 'El campo nombre es obligatorio.');
                    return;
                }
                self.guardando = true;
                Hospital.post(self.segmento + '/guardar', self.form).then(function (r) {
                    self.modal = false;
                    Hospital.aviso(r.data.mensaje);
                    return self.cargar();
                }).catch(function (e) {
                    self.errores = Hospital.errores(e);
                }).then(function () {
                    self.guardando = false;
                });
            },
            eliminar: function (item) {
                var self = this;
                Hospital.confirmar('¿Dar de baja "' + item.nombre + '"?', 'Dejará de aparecer en la lista y en los formularios.').then(function (ok) {
                    if (!ok) { return; }
                    Hospital.post(self.segmento + '/eliminar/' + item.id).then(function (r) {
                        Hospital.aviso(r.data.mensaje);
                        return self.cargar();
                    }).catch(Hospital.errores);
                });
            }
        }
    });
</script>
