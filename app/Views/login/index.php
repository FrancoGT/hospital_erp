<?php $v = static fn (string $ruta): string => base_url($ruta) . '?v=' . @filemtime(FCPATH . $ruta); ?>
<!DOCTYPE html>
<html dir="ltr" lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= csrf_meta() ?>
    <title>Iniciar sesión · Hospital Honorio Delgado</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon.png') ?>">
    <link href="<?= base_url('dist/css/style.min.css') ?>" rel="stylesheet">
    <link href="<?= $v('assets/css/hospital.css') ?>" rel="stylesheet">
    <script>window.APP = <?= json_encode(['baseUrl' => rtrim(base_url(), '/') . '/'], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;</script>
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.all.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/vue/vue.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/axios/axios.min.js') ?>"></script>
    <script src="<?= $v('assets/js/hospital.js') ?>"></script>
</head>
<body>
<div class="login-fondo">
    <div class="login-caja" id="login">
        <div class="text-center">
            <div class="marca-escudo">
                <img src="<?= base_url('assets/images/logo-icon.png') ?>" alt="Hospital Regional Honorio Delgado">
            </div>
            <h1>Hospital Regional Honorio Delgado</h1>
            <p class="subtitulo">Sistema de Recursos Humanos</p>
        </div>

        <div class="alert alert-danger py-2" role="alert" v-if="mensaje" v-cloak>
            <i class="mdi mdi-alert-circle-outline mr-1"></i>{{ mensaje }}
        </div>

        <form method="POST" action="<?= site_url('login') ?>" @submit.prevent="ingresar" novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="username" class="requerido">Usuario</label>
                <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text"><i class="ti-user"></i></span></div>
                    <input id="username" name="username" type="text" class="form-control form-control-lg" autocomplete="username" autofocus
                           v-model.trim="form.username" :class="{'is-invalid': errores.username}" placeholder="Ingrese su usuario">
                </div>
                <campo-error :error="errores.username"></campo-error>
            </div>
            <div class="form-group">
                <label for="password" class="requerido">Contraseña</label>
                <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text"><i class="ti-lock"></i></span></div>
                    <input id="password" name="password" :type="verPassword ? 'text' : 'password'" class="form-control form-control-lg" autocomplete="current-password"
                           v-model="form.password" :class="{'is-invalid': errores.password}" placeholder="Ingrese su contraseña">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="button" @click="verPassword = !verPassword" :title="verPassword ? 'Ocultar' : 'Mostrar'" tabindex="-1">
                            <i :class="verPassword ? 'mdi mdi-eye-off' : 'mdi mdi-eye'"></i>
                        </button>
                    </div>
                </div>
                <campo-error :error="errores.password"></campo-error>
            </div>
            <button class="btn btn-block btn-lg btn-primary mt-4" type="submit" :disabled="enviando">
                <span v-if="enviando" class="spinner-border spinner-border-sm mr-2" role="status"></span>
                {{ enviando ? 'Ingresando…' : 'Iniciar sesión' }}
            </button>
        </form>
    </div>
</div>
<script>
    new Vue({
        el: '#login',
        data: {
            form: { username: '', password: '' },
            errores: {},
            mensaje: <?= json_encode((string) ($error ?? ''), JSON_HEX_TAG) ?>,
            enviando: false,
            verPassword: false
        },
        methods: {
            ingresar: function () {
                var self = this;
                self.errores = {};
                self.mensaje = '';
                if (!self.form.username) { self.$set(self.errores, 'username', 'Ingrese su usuario.'); }
                if (!self.form.password) { self.$set(self.errores, 'password', 'Ingrese su contraseña.'); }
                if (Object.keys(self.errores).length) { return; }

                self.enviando = true;
                Hospital.post('login', self.form).then(function (r) {
                    window.location.href = r.data.redirect;
                }).catch(function (e) {
                    var d = e.response && e.response.data;
                    if (e.response && e.response.status === 422 && d) {
                        self.errores = d.errores || {};
                        self.mensaje = d.mensaje || '';
                    } else if (e.response && e.response.status === 403) {
                        self.mensaje = 'La sesión de seguridad caducó. Recargue la página e intente de nuevo.';
                    } else {
                        self.mensaje = 'No se pudo conectar con el servidor.';
                    }
                    self.form.password = '';
                    self.enviando = false;
                });
            }
        }
    });
</script>
</body>
</html>
