        </div>
    </main>
    <footer class="app-footer"><span>POLI Salud <span class="footer-dot">·</span> Policonsultorio Policial de Oruro</span><small>Sistema original: Alejandro Fernando Lopez Gutierrez</small></footer>
</div>
<script src="<?=base_url('assets/js/jquery.min.js')?>"></script>
<script src="<?=base_url('assets/js/jquery-ui.js')?>"></script>
<script src="<?=base_url('assets/js/popper.min.js')?>"></script>
<script src="<?=base_url('assets/js/bootstrap.min.js')?>"></script>
<script src="<?=base_url('assets/js/bootstrap-toggle.min.js')?>"></script>
<script src="<?=base_url('assets/js/moment.min.js')?>"></script>
<script src="<?=base_url('assets/js/jquery.dataTables.min.js')?>"></script>
<?php if(isset($js) && !preg_match('/src=[\'\"]\s*[\'\"]/', $js)) { echo $js; } ?>
<script src="<?=base_url('assets/js/clinico.js')?>?v=2"></script>
</body>
</html>
