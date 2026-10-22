<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Odontograma</h2><p class="record-hint">Toca una pieza dental para actualizar su estado y colorear sus caras.</p></div>
        <form method="post" action="<?=base_url('Impresion/odontograma')?>" style="display:inline"><?=poli_csrf_field()?><button class="btn btn-light" type="submit"><i class="fas fa-file-pdf" aria-hidden="true"></i> Descargar odontograma en PDF</button></form>
    <div class="odonto-legend" aria-label="Cómo leer el odontograma"><span><i class="far fa-hand-pointer" aria-hidden="true"></i> Toca una pieza para editarla</span><span>Arriba: maxilar superior</span><span>Abajo: mandíbula</span></div>
    <div class="odonto-scroll"><table class="table table-sm odonto-board" role="presentation">
            <input type="hidden" name="base" id="base" value='<?=base_url()?>' enabled>
        <tbody >
            <tr>
                <td>18</td>
                <td>17</td>
                <td>16</td>
                <td>15</td>
                <td>14</td>
                <td>13</td>
                <td>12</td>
                <td>11</td>
                <td></td>
                <td>21</td>
                <td>22</td>
                <td>23</td>
                <td>24</td>
                <td>25</td>
                <td>26</td>
                <td>27</td>
                <td>28</td>
            </tr>
            <tr>
            <td class="borde">
                    <div class="pieza">
                        <?php
                         $this->load->model('odontograma_model');
                         $d18=$this->odontograma_model->pieza('18');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 18, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d18['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d18['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d18['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d18['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d18['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d18['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d18['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d17=$this->odontograma_model->pieza('17');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 17, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d17['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d17['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d17['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d17['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d17['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d17['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d17['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d16=$this->odontograma_model->pieza('16');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 16, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d16['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d16['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d16['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d16['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d16['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d16['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d16['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d15=$this->odontograma_model->pieza('15');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 15, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d15['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d15['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d15['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d15['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d15['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d15['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d15['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d14=$this->odontograma_model->pieza('14');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 14, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d14['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d14['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d14['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d14['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d14['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d14['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d14['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d13=$this->odontograma_model->pieza('13');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 13, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d13['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d13['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d13['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d13['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d13['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d13['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d13['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d12=$this->odontograma_model->pieza('12');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 12, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d12['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d12['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d12['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d12['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d12['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d12['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d12['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d11=$this->odontograma_model->pieza('11');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 11, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d11['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d11['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d11['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d11['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d11['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d11['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d11['superior']);?>'></div>
                    </div>
                </td>
                <td></td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d21=$this->odontograma_model->pieza('21');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 21, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d21['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d21['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d21['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d21['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d21['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d21['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d21['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d22=$this->odontograma_model->pieza('22');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 22, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d22['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d22['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d22['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d22['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d22['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d22['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d22['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d23=$this->odontograma_model->pieza('23');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 23, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d23['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d23['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d23['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d23['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d23['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d23['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d23['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d24=$this->odontograma_model->pieza('24');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 24, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d24['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d24['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d24['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d24['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d24['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d24['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d24['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d25=$this->odontograma_model->pieza('25');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 25, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d25['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d25['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d25['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d25['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d25['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d25['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d25['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d26=$this->odontograma_model->pieza('26');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 26, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d26['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d26['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d26['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d26['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d26['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d26['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d26['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d27=$this->odontograma_model->pieza('27');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 27, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d27['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d27['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d27['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d27['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d27['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d27['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d27['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d28=$this->odontograma_model->pieza('28');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 28, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d28['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d28['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d28['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d28['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d28['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d28['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d28['superior']);?>'></div>
                    </div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
            <td class="borde">
                    <div class="pieza">
                        <?php
                         $this->load->model('odontograma_model');
                         $d48=$this->odontograma_model->pieza('48');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 48, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d48['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d48['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d48['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d48['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d48['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d48['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d48['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d47=$this->odontograma_model->pieza('47');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 47, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d47['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d47['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d47['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d47['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d47['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d47['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d47['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d46=$this->odontograma_model->pieza('46');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 46, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d46['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d46['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d46['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d46['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d46['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d46['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d46['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d45=$this->odontograma_model->pieza('45');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 45, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d45['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d45['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d45['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d45['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d45['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d45['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d45['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d44=$this->odontograma_model->pieza('44');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 44, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d44['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d44['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d44['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d44['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d44['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d44['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d44['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d43=$this->odontograma_model->pieza('43');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 43, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d43['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d43['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d43['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d43['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d43['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d43['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d43['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d42=$this->odontograma_model->pieza('42');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 42, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d42['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d42['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d42['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d42['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d42['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d42['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d42['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d41=$this->odontograma_model->pieza('41');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 41, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d41['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d41['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d41['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d41['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d41['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d41['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d41['superior']);?>'></div>
                    </div>
                </td>
                <td></td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d31=$this->odontograma_model->pieza('31');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 31, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d31['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d31['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d31['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d31['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d31['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d31['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d31['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d32=$this->odontograma_model->pieza('32');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 32, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d32['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d32['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d32['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d32['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d32['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d32['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d32['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d33=$this->odontograma_model->pieza('33');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 33, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d33['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d33['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d33['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d33['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d33['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d33['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d33['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d34=$this->odontograma_model->pieza('34');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 34, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d34['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d34['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d34['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d34['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d34['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d34['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d34['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d35=$this->odontograma_model->pieza('35');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 35, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d35['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d35['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d35['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d35['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d35['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d35['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d35['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d36=$this->odontograma_model->pieza('36');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 36, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d36['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d36['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d36['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d36['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d36['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d36['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d36['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d37=$this->odontograma_model->pieza('37');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 37, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d37['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d37['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d37['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d37['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d37['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d37['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d37['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d38=$this->odontograma_model->pieza('38');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 38, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d38['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d38['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d38['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d38['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d38['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d38['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d38['superior']);?>'></div>
                    </div>
                </td>
            </tr>
            <tr>
                <td>48</td>
                <td>47</td>
                <td>46</td>
                <td>45</td>
                <td>44</td>
                <td>43</td>
                <td>42</td>
                <td>41</td>
                <td></td>
                <td>31</td>
                <td>32</td>
                <td>33</td>
                <td>34</td>
                <td>35</td>
                <td>36</td>
                <td>37</td>
                <td>38</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>55</td>
                <td>54</td>
                <td>53</td>
                <td>52</td>
                <td>51</td>
                <td></td>
                <td>61</td>
                <td>62</td>
                <td>63</td>
                <td>64</td>
                <td>65</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d55=$this->odontograma_model->pieza('55');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 55, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d55['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d55['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d55['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d55['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d55['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d55['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d55['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d54=$this->odontograma_model->pieza('54');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 54, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d54['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d54['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d54['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d54['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d54['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d54['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d54['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d53=$this->odontograma_model->pieza('53');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 53, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d53['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d53['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d53['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d53['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d53['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d53['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d53['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d52=$this->odontograma_model->pieza('52');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 52, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d52['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d52['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d52['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d52['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d52['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d52['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d52['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d51=$this->odontograma_model->pieza('51');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 51, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d51['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d51['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d51['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d51['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d51['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d51['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d51['superior']);?>'></div>
                    </div>
                </td>
                <td></td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d61=$this->odontograma_model->pieza('61');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 61, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d61['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d61['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d61['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d61['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d61['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d61['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d61['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d62=$this->odontograma_model->pieza('62');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 62, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d62['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d62['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d62['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d62['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d62['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d62['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d62['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d63=$this->odontograma_model->pieza('63');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 63, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d63['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d63['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d63['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d63['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d63['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d63['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d63['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d64=$this->odontograma_model->pieza('64');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 64, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d64['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d64['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d64['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d64['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d64['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d64['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d64['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d65=$this->odontograma_model->pieza('65');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 65, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d65['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d65['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d65['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d65['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d65['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d65['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d65['superior']);?>'></div>
                    </div>
                </td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d85=$this->odontograma_model->pieza('85');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 85, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d85['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d85['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d85['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d85['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d85['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d85['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d85['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d84=$this->odontograma_model->pieza('84');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 84, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d84['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d84['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d84['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d84['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d84['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d84['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d84['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d83=$this->odontograma_model->pieza('83');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 83, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d83['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d83['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d83['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d83['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d83['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d83['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d83['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d82=$this->odontograma_model->pieza('82');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 82, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d82['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d82['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d82['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d82['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d82['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d82['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d82['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d81=$this->odontograma_model->pieza('81');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 81, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d81['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d81['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d81['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d81['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d81['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d81['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d81['superior']);?>'></div>
                    </div>
                </td>
                <td></td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d71=$this->odontograma_model->pieza('71');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 71, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d71['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d71['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d71['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d71['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d71['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d71['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d71['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d72=$this->odontograma_model->pieza('72');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 72, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d72['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d72['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d72['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d72['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d72['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d72['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d72['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d73=$this->odontograma_model->pieza('73');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 73, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d73['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d73['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d73['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d73['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d73['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d73['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d73['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d74=$this->odontograma_model->pieza('74');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 74, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d74['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d74['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d74['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d74['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d74['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d74['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d74['superior']);?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php
                         $this->load->model('odontograma_model');
                         $d75=$this->odontograma_model->pieza('75');?>
                        <div class="otodo" role="button" tabindex="0" aria-label="Pieza 75, editar estado" style='background-image:url("<?=base_url()?>assets/img/<?php echo html_escape($d75['estado']);?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo html_escape($d75['id_odonto']);?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo html_escape($d75['arriba']);?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo html_escape($d75['derecha']);?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo html_escape($d75['izquierda']);?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo html_escape($d75['abajo']);?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo html_escape($d75['superior']);?>'></div>
                    </div>
                </td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>85</td>
                <td>84</td>
                <td>83</td>
                <td>82</td>
                <td>81</td>
                <td></td>
                <td>71</td>
                <td>72</td>
                <td>73</td>
                <td>74</td>
                <td>75</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table></div>

</div>
</div>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModal-title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModal-title">Actualizar Estado Pieza Dental</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class=" col-md-12">
                    <label for="" id="numdiente" name="numdiente"></label>
                    <label for="" id="detalle" name="detalle"></label>
                </div>
                <form action="<?php echo base_url();?>Odontograma/update" method="post">
<?=poli_csrf_field()?>
                <div class="form-group col-md-8">
                    <label for="estado">Estado de la Pieza Dental</label>
                    <input type="hidden" id='idodont' name='idodont' required>
                    <select  name="estado" id="estado" class="form-control" required>
                        <option value="NORMAL" > NORMAL</option>
                        <option value="CORONA NECESARIA">CORONA NECESARIA</option>
                        <option value="CORONA REALIZADA">CORONA REALIZADA</option>
                        <option value="EXTRACCION NECESARIA">EXTRACCION NECESARIA</option>
                        <option value="EXTRACCION REALIZADA">EXTRACCION REALIZADA</option>
                        <option value="ENDODONCIA NECESARIA">ENDODONCIA NECESARIA</option>
                        <option value="ENDODONCIA REALIZADA">ENDODONCIA REALIZADA</option>
                        <option value="SELLANTE REALIZADO">SELLANTE REALIZADO</option>
                        <option value="SELLANTE NECESARIO">SELLANTE NECESARIO</option>
                        <option value="PROTESIS TOTAL NECESARIA">PROTESIS TOTAL NECESARIA</option>
                        <option value="PROTESIS TOTAL REALIZADA">PROTESIS TOTAL REALIZADA</option>
                        <option value="PROTESIS FIJA REALIZADA I">PROTESIS FIJA REALIZADA I</option>
                        <option value="PROTESIS FIJA REALIZADA F">PROTESIS FIJA REALIZADA F</option>
                        <option value="PROTESIS REALIZADA">PROTESIS REALIZADA</option>
                        <option value="PROTESIS REMOVIBLE REALIZADA I">PROTESIS REMOVIBLE REALIZADA I</option>
                        <option value="PROTESIS REMOVIBLE REALIZADA F">PROTESIS REMOVIBLE REALIZADA F</option>
                        <option value="PROTESIS FIJA NECESARIA I">PROTESIS FIJA NECESARIA I</option>
                        <option value="PROTESIS FIJA NECESARIA F">PROTESIS FIJA NECESARIA F</option>
                        <option value="PROTESIS REMOVIBLE NECESARIA I">PROTESIS REMOVIBLE NECESARIA I</option>
                        <option value="PROTESIS REMOVIBLE NECESARIA F">PROTESIS REMOVIBLE NECESARIA F</option>
                        <option value="PROTESIS NECESARIA">PROTESIS NECESARIA</option>
                    </select>
                </div>
                    <table style='border: solid 1px;width: 100%;' role="presentation">
                        <tr>
                            <td class="borde" rowspan="3">
                                <div class="pieza">
                                    <div class="otodo" id='diente' name='diente'></div>
                                    <div class="ladosup" id='arriba2' name='arriba2'><input type="hidden" name='arriba' id='arriba' ></div>
                                    <div class="ladoder" id='derecha2' name='derecha2'><input type="hidden" name='derecha' id='derecha' ></div>
                                    <div class="ladoiz" id='izquierda2' name='izquierda2'><input type="hidden" name='izquierda' id='izquierda' ></div>
                                    <div class="ladoinf" id='abajo2' name='abajo2'><input type="hidden" name='abajo' id='abajo' ></div>
                                    <div class='odncentro' id='centro2' name='centro2'><input type="hidden" name='centro' id='centro'></div>
                                </div>
                            </td>
                            <td class="borde" rowspan="3"></td>
                            <td class="borde"></td>
                            <td class="borde"><div class='triangulo abajo' id='arriba1' name='arriba1'></div></td>
                            <td class="borde"></td>
                        </tr>
                        <tr>
                            <td class="borde"><div class='triangulo izquierda' id='izquierda1' name='izquierda1'></div></td>
                            <td class="borde"><div class='triangulo centro' id='centro1' name='centro1'></td>
                            <td class="borde"><div class='triangulo derecha' id='derecha1' name='derecha1'></div></td>
                        </tr>
                        <tr>
                            <td class="borde"></td>
                            <td class="borde"><div class='triangulo arriba' id='abajo1' name='abajo1'></div></td>
                            <td class="borde"></td>
                        </tr>

                    </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary">Modificar</button>
            </div>
            </form>
        </div>
    </div>
</div>
