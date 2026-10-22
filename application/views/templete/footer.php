        </div>
    </main>
    <footer class="app-footer"><span>POLI Salud <span class="footer-dot">·</span> Policonsultorio Policial de Oruro</span><small>Gestión clínica · Salud y bienestar policial</small></footer>
</div>
<script src="<?=asset_url('assets/js/jquery.min.js')?>"></script>
<script src="<?=asset_url('assets/js/seguridad.js')?>"></script>
<script src="<?=asset_url('assets/js/jquery-ui.js')?>"></script>
<script src="<?=asset_url('assets/js/popper.min.js')?>"></script>
<script src="<?=asset_url('assets/js/bootstrap.min.js')?>"></script>
<script src="<?=asset_url('assets/js/bootstrap-toggle.min.js')?>"></script>
<script src="<?=asset_url('assets/js/moment.min.js')?>"></script>
<script src="<?=asset_url('assets/js/jquery.dataTables.min.js')?>"></script>
<?php if(isset($js) && !preg_match('/src=[\'\"]\s*[\'\"]/', $js)) { echo preg_replace_callback('/(assets\/js\/[^\"\']+\.js)([\"\'])/', function($m){ return $m[1].(is_file(FCPATH.$m[1])?'?v='.filemtime(FCPATH.$m[1]):'').$m[2]; }, $js); } ?>
<script src="<?=asset_url('assets/js/clinico.js')?>"></script>
<script src="<?=asset_url('assets/js/inactividad.js')?>"></script>
<script src="<?=asset_url('assets/js/busqueda.js')?>"></script>
<?php if($this->router->class==='Ayuda'): ?><script src="<?=asset_url('assets/js/ayuda.js')?>"></script><?php endif; ?>
<?php $this->load->library('validacion_entrada'); ?>
<script type="application/json" id="entrada-reglas"><?=json_encode($this->validacion_entrada->perfiles(),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE)?></script>
<script src="<?=asset_url('assets/js/validacion-entrada.js')?>"></script>
</body>
</html>
