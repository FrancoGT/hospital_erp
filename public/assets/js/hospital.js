/*!
 * Utilidades comunes del Sistema de RRHH (Vue 2 + axios).
 *
 * - axios: baseURL, cabecera AJAX y token CSRF. CodeIgniter regenera el token
 *   en cada POST y lo devuelve en la cabecera X-CSRF-Hash; aquí se guarda en la
 *   <meta> para la siguiente petición.
 * - Hospital: helpers (post, avisos, confirmación, manejo de errores).
 * - Componentes Vue: <modal-form>, <campo-error>, <paginacion>, <estado-tabla>.
 * - Hospital.mixinListado: búsqueda y paginación en cliente.
 */
(function (window, Vue, axios) {
    'use strict';

    var APP = window.APP || { baseUrl: '/' };
    var meta = document.querySelector('meta[name="X-CSRF-TOKEN"]');

    axios.defaults.baseURL = APP.baseUrl;
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common.Accept = 'application/json';

    function guardarToken(respuesta) {
        var nuevo = respuesta && respuesta.headers && respuesta.headers['x-csrf-hash'];
        if (nuevo && meta) {
            meta.setAttribute('content', nuevo);
        }
    }

    axios.interceptors.request.use(function (config) {
        if (meta) {
            config.headers['X-CSRF-TOKEN'] = meta.getAttribute('content');
        }
        return config;
    });

    axios.interceptors.response.use(function (respuesta) {
        guardarToken(respuesta);
        return respuesta;
    }, function (error) {
        guardarToken(error.response);
        if (error.response && error.response.status === 401) {
            window.location.href = APP.baseUrl + 'login';
        }
        return Promise.reject(error);
    });

    var Toast = window.Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true
    });

    var Hospital = {
        /** POST con datos de formulario (CodeIgniter los lee con getPost()). */
        post: function (url, datos) {
            var cuerpo = new URLSearchParams();
            Object.keys(datos || {}).forEach(function (k) {
                var v = datos[k];
                cuerpo.append(k, v === null || v === undefined ? '' : v);
            });
            return axios.post(url, cuerpo);
        },

        aviso: function (texto, icono) {
            return Toast.fire({ icon: icono || 'success', title: texto });
        },

        confirmar: function (titulo, texto) {
            return window.Swal.fire({
                title: titulo,
                text: texto || '',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, continuar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(function (r) { return !!r.isConfirmed; });
        },

        /**
         * Devuelve los errores de validación (respuesta 422) para mostrarlos
         * junto a cada campo; cualquier otro error se muestra en un diálogo.
         */
        errores: function (error) {
            var r = error && error.response;
            if (r && r.status === 422 && r.data && r.data.errores) {
                if (r.data.mensaje) {
                    Hospital.aviso(r.data.mensaje, 'error');
                }
                return r.data.errores;
            }
            var mensaje = 'No se pudo completar la operación. Intente de nuevo.';
            if (r && r.data && r.data.mensaje) {
                mensaje = r.data.mensaje;
            } else if (r && r.status === 403) {
                mensaje = 'La sesión de seguridad caducó. Recargue la página (F5) e intente de nuevo.';
            } else if (r && r.status === 404) {
                mensaje = 'El registro ya no existe. Recargue la página.';
            } else if (!r) {
                mensaje = 'No hay conexión con el servidor.';
            }
            window.Swal.fire({ icon: 'error', title: 'Error', text: mensaje });
            return {};
        },

        normalizar: function (texto) {
            return String(texto === null || texto === undefined ? '' : texto)
                .toLowerCase()
                .normalize('NFD').replace(/[̀-ͯ]/g, '');
        }
    };

    /** Búsqueda y paginación en cliente para las tablas. */
    Hospital.mixinListado = {
        data: function () {
            return { items: [], cargando: true, busqueda: '', pagina: 1, porPagina: 10 };
        },
        computed: {
            filtrados: function () {
                var q = Hospital.normalizar(this.busqueda).trim();
                if (!q) { return this.items; }
                var self = this;
                return this.items.filter(function (item) {
                    return self.textoBusqueda(item).indexOf(q) !== -1;
                });
            },
            visibles: function () {
                var inicio = (this.pagina - 1) * this.porPagina;
                return this.filtrados.slice(inicio, inicio + this.porPagina);
            }
        },
        watch: {
            busqueda: function () { this.pagina = 1; },
            porPagina: function () { this.pagina = 1; }
        },
        methods: {
            /** Sobrescribir para limitar los campos en los que se busca. */
            textoBusqueda: function (item) {
                return Hospital.normalizar(Object.keys(item).map(function (k) { return item[k]; }).join(' '));
            },
            cargarDesde: function (url) {
                var self = this;
                self.cargando = true;
                return axios.get(url).then(function (r) {
                    self.items = r.data;
                    var paginas = Math.max(1, Math.ceil(self.filtrados.length / self.porPagina));
                    if (self.pagina > paginas) { self.pagina = paginas; }
                }).catch(Hospital.errores).then(function () {
                    self.cargando = false;
                });
            }
        }
    };

    Vue.component('campo-error', {
        props: ['error'],
        template: '<div v-if="error" class="invalid-feedback d-block">{{ error }}</div>'
    });

    Vue.component('estado-tabla', {
        props: { cargando: Boolean, vacio: Boolean, columnas: { type: Number, default: 1 }, texto: { type: String, default: 'No hay registros.' } },
        template:
            '<tr v-if="cargando"><td :colspan="columnas" class="text-center text-muted py-5">' +
            '<span class="spinner-border spinner-border-sm mr-2" role="status"></span>Cargando…</td></tr>' +
            '<tr v-else-if="vacio"><td :colspan="columnas" class="text-center text-muted py-5">' +
            '<i class="mdi mdi-inbox font-24 d-block mb-1"></i>{{ texto }}</td></tr>'
    });

    Vue.component('paginacion', {
        props: { pagina: Number, total: Number, porPagina: Number },
        computed: {
            paginas: function () { return Math.max(1, Math.ceil(this.total / this.porPagina)); },
            desde: function () { return this.total ? (this.pagina - 1) * this.porPagina + 1 : 0; },
            hasta: function () { return Math.min(this.total, this.pagina * this.porPagina); },
            numeros: function () {
                var inicio = Math.max(1, Math.min(this.pagina - 2, this.paginas - 4));
                var fin = Math.min(this.paginas, inicio + 4);
                var lista = [];
                for (var i = inicio; i <= fin; i++) { lista.push(i); }
                return lista;
            }
        },
        template:
            '<div class="d-flex flex-wrap justify-content-between align-items-center mt-3">' +
            '  <small class="text-muted">Mostrando {{ desde }}–{{ hasta }} de {{ total }}</small>' +
            '  <ul class="pagination pagination-sm mb-0" v-if="paginas > 1">' +
            '    <li class="page-item" :class="{disabled: pagina === 1}"><a class="page-link" href="#" @click.prevent="$emit(\'cambiar\', pagina - 1)">‹</a></li>' +
            '    <li class="page-item" v-for="n in numeros" :key="n" :class="{active: n === pagina}"><a class="page-link" href="#" @click.prevent="$emit(\'cambiar\', n)">{{ n }}</a></li>' +
            '    <li class="page-item" :class="{disabled: pagina === paginas}"><a class="page-link" href="#" @click.prevent="$emit(\'cambiar\', pagina + 1)">›</a></li>' +
            '  </ul>' +
            '</div>'
    });

    /** Modal de Bootstrap 4 controlado por Vue (sin jQuery). */
    Vue.component('modal-form', {
        props: { visible: Boolean, titulo: String, tamano: { type: String, default: '' } },
        watch: {
            visible: function (v) {
                document.body.classList.toggle('modal-open', v);
                if (v) {
                    var self = this;
                    this.$nextTick(function () {
                        var campo = self.$el && self.$el.querySelector && self.$el.querySelector('input:not([type=hidden]), select, textarea');
                        if (campo) { campo.focus(); }
                    });
                }
            }
        },
        mounted: function () {
            var self = this;
            this._esc = function (e) { if (e.key === 'Escape' && self.visible) { self.$emit('cerrar'); } };
            document.addEventListener('keydown', this._esc);
        },
        beforeDestroy: function () { document.removeEventListener('keydown', this._esc); },
        template:
            '<transition name="modal-fade">' +
            '<div v-if="visible" class="modal d-block hospital-modal" tabindex="-1" role="dialog" @mousedown.self="$emit(\'cerrar\')">' +
            '  <div class="modal-dialog modal-dialog-centered" :class="tamano" role="document">' +
            '    <div class="modal-content">' +
            '      <div class="modal-header"><h5 class="modal-title">{{ titulo }}</h5>' +
            '        <button type="button" class="close" aria-label="Cerrar" @click="$emit(\'cerrar\')"><span aria-hidden="true">&times;</span></button></div>' +
            '      <div class="modal-body"><slot></slot></div>' +
            '      <div class="modal-footer" v-if="$slots.pie"><slot name="pie"></slot></div>' +
            '    </div>' +
            '  </div>' +
            '</div>' +
            '</transition>'
    });

    // Español para moment (la copia local no incluye los idiomas).
    if (window.moment && !window.moment.locales().includes('es')) {
        window.moment.defineLocale('es', {
            months: 'enero_febrero_marzo_abril_mayo_junio_julio_agosto_septiembre_octubre_noviembre_diciembre'.split('_'),
            monthsShort: 'ene_feb_mar_abr_may_jun_jul_ago_sep_oct_nov_dic'.split('_'),
            weekdays: 'domingo_lunes_martes_miércoles_jueves_viernes_sábado'.split('_'),
            weekdaysShort: 'dom_lun_mar_mié_jue_vie_sáb'.split('_'),
            weekdaysMin: 'do_lu_ma_mi_ju_vi_sá'.split('_'),
            week: { dow: 1, doy: 4 }
        });
    }

    window.Hospital = Hospital;
})(window, window.Vue, window.axios);
