<div class="card">
    <div class="card-header bg-success">
        Odontograma 
    </div>
    <div class="card-body">
        <h3 style='text-align:center;'><p>ODONTOGRAMA</p></h3>
        <button class="btn btn-info" id='impodonto' name='impodonto'>Imprimir</button>
    <hr><table class="table table-sm">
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
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d18['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d18['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d18['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d18['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d18['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d18['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d18['superior'];?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d17=$this->odontograma_model->pieza('17');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d17['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d17['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d17['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d17['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d17['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d17['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d17['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d16=$this->odontograma_model->pieza('16');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d16['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d16['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d16['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d16['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d16['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d16['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d16['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d15=$this->odontograma_model->pieza('15');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d15['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d15['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d15['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d15['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d15['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d15['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d15['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d14=$this->odontograma_model->pieza('14');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d14['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d14['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d14['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d14['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d14['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d14['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d14['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d13=$this->odontograma_model->pieza('13');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d13['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d13['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d13['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d13['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d13['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d13['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d13['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d12=$this->odontograma_model->pieza('12');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d12['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d12['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d12['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d12['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d12['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d12['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d12['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d11=$this->odontograma_model->pieza('11');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d11['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d11['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d11['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d11['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d11['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d11['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d11['superior'];?>'></div>
                    </div>      
                </td>
                <td></td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d21=$this->odontograma_model->pieza('21');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d21['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d21['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d21['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d21['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d21['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d21['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d21['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d22=$this->odontograma_model->pieza('22');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d22['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d22['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d22['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d22['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d22['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d22['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d22['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d23=$this->odontograma_model->pieza('23');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d23['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d23['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d23['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d23['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d23['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d23['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d23['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d24=$this->odontograma_model->pieza('24');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d24['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d24['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d24['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d24['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d24['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d24['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d24['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d25=$this->odontograma_model->pieza('25');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d25['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d25['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d25['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d25['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d25['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d25['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d25['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d26=$this->odontograma_model->pieza('26');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d26['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d26['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d26['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d26['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d26['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d26['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d26['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d27=$this->odontograma_model->pieza('27');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d27['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d27['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d27['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d27['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d27['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d27['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d27['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d28=$this->odontograma_model->pieza('28');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d28['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d28['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d28['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d28['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d28['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d28['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d28['superior'];?>'></div>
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
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d48['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d48['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d48['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d48['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d48['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d48['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d48['superior'];?>'></div>
                    </div>
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d47=$this->odontograma_model->pieza('47');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d47['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d47['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d47['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d47['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d47['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d47['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d47['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d46=$this->odontograma_model->pieza('46');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d46['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d46['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d46['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d46['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d46['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d46['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d46['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d45=$this->odontograma_model->pieza('45');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d45['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d45['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d45['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d45['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d45['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d45['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d45['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d44=$this->odontograma_model->pieza('44');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d44['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d44['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d44['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d44['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d44['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d44['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d44['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d43=$this->odontograma_model->pieza('43');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d43['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d43['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d43['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d43['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d43['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d43['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d43['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d42=$this->odontograma_model->pieza('42');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d42['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d42['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d42['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d42['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d42['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d42['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d42['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d41=$this->odontograma_model->pieza('41');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d41['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d41['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d41['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d41['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d41['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d41['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d41['superior'];?>'></div>
                    </div>      
                </td>
                <td></td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d31=$this->odontograma_model->pieza('31');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d31['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d31['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d31['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d31['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d31['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d31['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d31['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d32=$this->odontograma_model->pieza('32');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d32['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d32['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d32['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d32['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d32['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d32['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d32['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d33=$this->odontograma_model->pieza('33');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d33['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d33['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d33['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d33['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d33['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d33['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d33['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d34=$this->odontograma_model->pieza('34');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d34['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d34['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d34['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d34['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d34['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d34['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d34['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d35=$this->odontograma_model->pieza('35');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d35['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d35['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d35['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d35['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d35['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d35['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d35['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d36=$this->odontograma_model->pieza('36');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d36['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d36['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d36['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d36['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d36['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d36['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d36['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d37=$this->odontograma_model->pieza('37');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d37['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d37['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d37['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d37['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d37['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d37['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d37['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d38=$this->odontograma_model->pieza('38');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d38['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d38['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d38['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d38['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d38['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d38['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d38['superior'];?>'></div>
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
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d55['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d55['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d55['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d55['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d55['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d55['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d55['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d54=$this->odontograma_model->pieza('54');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d54['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d54['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d54['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d54['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d54['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d54['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d54['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d53=$this->odontograma_model->pieza('53');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d53['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d53['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d53['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d53['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d53['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d53['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d53['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d52=$this->odontograma_model->pieza('52');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d52['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d52['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d52['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d52['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d52['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d52['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d52['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d51=$this->odontograma_model->pieza('51');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d51['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d51['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d51['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d51['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d51['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d51['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d51['superior'];?>'></div>
                    </div>      
                </td>
                <td></td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d61=$this->odontograma_model->pieza('61');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d61['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d61['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d61['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d61['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d61['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d61['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d61['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d62=$this->odontograma_model->pieza('62');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d62['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d62['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d62['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d62['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d62['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d62['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d62['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d63=$this->odontograma_model->pieza('63');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d63['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d63['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d63['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d63['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d63['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d63['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d63['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d64=$this->odontograma_model->pieza('64');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d64['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d64['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d64['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d64['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d64['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d64['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d64['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d65=$this->odontograma_model->pieza('65');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d65['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d65['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d65['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d65['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d65['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d65['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d65['superior'];?>'></div>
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
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d85['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d85['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d85['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d85['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d85['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d85['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d85['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d84=$this->odontograma_model->pieza('84');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d84['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d84['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d84['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d84['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d84['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d84['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d84['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d83=$this->odontograma_model->pieza('83');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d83['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d83['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d83['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d83['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d83['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d83['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d83['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d82=$this->odontograma_model->pieza('82');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d82['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d82['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d82['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d82['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d82['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d82['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d82['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d81=$this->odontograma_model->pieza('81');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d81['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d81['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d81['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d81['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d81['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d81['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d81['superior'];?>'></div>
                    </div>      
                </td>
                <td></td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d71=$this->odontograma_model->pieza('71');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d71['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d71['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d71['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d71['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d71['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d71['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d71['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d72=$this->odontograma_model->pieza('72');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d72['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d72['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d72['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d72['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d72['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d72['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d72['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d73=$this->odontograma_model->pieza('73');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d73['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d73['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d73['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d73['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d73['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d73['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d73['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d74=$this->odontograma_model->pieza('74');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d74['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d74['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d74['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d74['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d74['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d74['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d74['superior'];?>'></div>
                    </div>      
                </td>
                <td class="borde">
                    <div class="pieza">
                    <?php 
                         $this->load->model('odontograma_model');
                         $d75=$this->odontograma_model->pieza('75');?>
                        <div class="otodo" style='background-image:url("<?=base_url()?>assets/img/<?php echo $d75['estado'];?>")' data-toggle="modal" data-target="#exampleModal" data-idodonto='<?php echo $d75['id_odonto'];?>'></div>
                        <div class="ladosup"  style='border-top: 15px solid <?php echo $d75['arriba'];?>'></div>
                        <div class="ladoder" style='border-right: 13px solid <?php echo $d75['derecha'];?>'></div>
                        <div class="ladoiz" style='border-left: 15px solid <?php echo $d75['izquierda'];?>'></div>
                        <div class="ladoinf" style='border-bottom:13px solid <?php echo $d75['abajo'];?>'></div>
                        <div class="odncentro" style='background-color:  <?php echo $d75['superior'];?>'></div>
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
    </table>

</div>
</div>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Actualizar Estado Pieza Dental</h5>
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
                    <table style='border: solid 1px;width: 100%;'>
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
