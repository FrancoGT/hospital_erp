    </div><!-- /.container-fluid -->
    <footer class="footer text-center">
        © <?= date('Y') ?> Hospital Regional Honorio Delgado · Sistema de Recursos Humanos
    </footer>
</div><!-- /.page-wrapper -->
</div><!-- /#main-wrapper -->

<script src="<?= base_url('dist/js/app.min.js') ?>"></script>
<script>
    $(function () {
        $('#main-wrapper').AdminSettings({
            Theme: false,
            Layout: 'vertical',
            LogoBg: 'skin6',
            NavbarBg: 'skin6',
            SidebarType: 'full',
            SidebarColor: 'skin5',
            SidebarPosition: true,
            HeaderPosition: true,
            BoxedLayout: false
        });
    });
</script>
<script src="<?= base_url('assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/extra-libs/sparkline/sparkline.js') ?>"></script>
<script src="<?= base_url('dist/js/waves.js') ?>"></script>
<script src="<?= base_url('dist/js/sidebarmenu.js') ?>"></script>
<script src="<?= base_url('dist/js/custom.min.js') ?>"></script>
<?php if (! empty($flash)): ?>
<script>Hospital.aviso(<?= json_encode($flash['titulo'], JSON_HEX_TAG) ?>, <?= json_encode($flash['icono'], JSON_HEX_TAG) ?>);</script>
<?php endif ?>
</body>
</html>
