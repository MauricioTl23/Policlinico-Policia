<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="<?= base_url('assets/css');?>/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css');?>/estilos.css" rel="stylesheet">
    <link rel="stylesheet" href="<?=base_url('assets/css');?>/bootstrap-toggle.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?=base_url('assets/css');?>/all.css">
    <link rel="stylesheet" href="<?=base_url('assets/css');?>/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?=base_url('assets/css');?>/odonto.css">
    <link rel="icon" href="<?=base_url('assets/img')?>/logodirec.ico" type="image/ico">
    <title>Consultorio Policial</title>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-success">
<a class="navbar-brand" href="#"><i class="fas fa-laptop-medical"></i> POLI - CONSULTORIO POLICIAL</a>
  <div class=" navbar-collapse" >
    <ul class="navbar-nav mr-auto">
      <li class="nav-item ">
      </li>
      <li class="nav-item">
      </li>

    </ul>
    <span class="navbar-text">
        <a href=""><i class="fas fa-user-md"></i> <?= $this->session->userdata('completo');?></a>
        <a href="<?= base_url()?>Login/salir"><i class="fas fa-sign-out-alt"></i> Salir</a>
    </span>
  </div>
</nav>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark" >
<div class="col-md-2">
    <input class="form-control" id="bmenu" name="bmenu" type="checkbox" data-toggle="toggle" data-on="> MENU" data-off="< Menu" data-onstyle="success" data-offstyle="success" checked>
  </div>
  <div class="navbar-collapse" >
    <ul class="navbar-nav mr-auto">
    <li class="nav-item ">
        <a class="btn btn-outline-success nav-link" href="<?= base_url()?>Paciente/listasegurado"><b>Lista de Asegurado</b> </a>
      </li>
      &nbsp;
      <li class="nav-item ">
        <a class="btn btn-outline-success nav-link" href="<?= base_url()?>Paciente/listabeneficiario"><b>Lista de Beneficiario</b> </a>
      </li>
      &nbsp;
      <li class="nav-item ">
        <a class="btn btn-outline-success nav-link" href="<?= base_url()?>Paciente/listaparticular"><b>Lista de Pacientes</b> </a>
      </li>
      &nbsp;
      <li class="nav-item dropdown">
        <a class="btn btn-outline-success nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          INFORME DE ATENCION
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
        <?php $rol=$this->session->userdata('rol');
        if($rol=='Medico General' || $rol=='Administrador Consultorio') 
        {echo '<a class="dropdown-item" href="'.base_url().'Informe/informe_med">MEDICINA GENERAL</a>';
         echo '<a class="dropdown-item" href="'.base_url().'Informe/informe_est">ESTUDIANTES</a>';
        }
        if($rol=='Pediatra' || $rol=='Administrador Consultorio') 
        echo '<a class="dropdown-item" href="'.base_url().'Informe/informe_ped">PEDIATRIA</a>';
        if($rol=='Odontologo' || $rol=='Administrador Consultorio') 
        echo '<a class="dropdown-item" href="'.base_url().'Informe/informe_odn">ODONTOLOGIA</a>';
        if($rol=='Psicologo' || $rol=='Administrador Consultorio') 
        echo '<a class="dropdown-item" href="'.base_url().'Informe/informe_psi">PSICOLOGIA</a>';
        ?>          
        </div>
      </li>
    </ul>

</div>
</nav>

<div class="row">
    <div class="col-sm-1 col-md-2 col-sm-12" id="menucolor" name="menucolor">
        <ul id="accordion1" class="nav nav-pills flex-column">
            <li class="nav-item">
                <a class="nav-link" href="" id="inicio"><i class="fas fa-home"></i> Inicio</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#item-2" data-parent="#accordion1" id="paciente"><i class="fas fa-notes-medical"></i> Datos Historial Clinico</a>
                <div id="item-2" class="collapse">
                    <ul class="nav flex-column ml-3">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url()?>Menu/datosPaciente/<?= $this->session->userdata('historial')[0]?>"><i class="far fa-file-alt"></i> Datos Personal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url()?>Responsable"><i class="fas fa-user-tie"></i> Responsable</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url()?>Antecedente" ><i class="far fa-file-alt"></i> Antecedentes</a>     
                        </li>
    
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url()?>Familiar"  id="mfamiliar"><i class="fas fa-users"></i> Familiares</a>
            </li>
            <?php $rol=$this->session->userdata('rol');
                if($rol=='Medico General' || $rol=='Administrador Consultorio') 
                echo '
            <li class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#item-3" data-parent="#accordion1" id="medico"><i class="fas fa-user-md"></i> Medicina General</a>
                <div id="item-3" class="collapse">
                    <ul class="nav flex-column ml-3">
                        <li class="nav-item">
                            <a class="nav-link" href="'.base_url().'Fisico"><i class="far fa-file-alt"></i> Examen Fisico</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="'.base_url().'ConsultaM"><i class="fas fa-file-medical-alt"></i> Consultas</a>
                        </li>
    
                    </ul>
                </div>
            </li>';
            ?>
            <?php $rol=$this->session->userdata('rol');
                if($rol=='Pediatra' || $rol=='Administrador Consultorio') 
                echo' 
                <li class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#item-4" data-parent="#accordion1" id="pediatra"><i class="fas fa-user-md"></i> Pediatra</a>
                <div id="item-4" class="collapse">
                    <ul class="nav flex-column ml-3">
                        <li class="nav-item">
                            <a class="nav-link" href="'.base_url().'Fisico"><i class="far fa-file-alt"></i> Examen Fisico</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="'.base_url().'ConsultaM/pediatria"><i class="fas fa-file-medical-alt"></i> Consultas</a>
                        </li>
                        
                    </ul>
                </div>
            </li>';
            ?>
            <?php $rol=$this->session->userdata('rol');
                if($rol=='Odontologo' || $rol=='Administrador Consultorio') 
                echo' 
            <li class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#item-5" data-parent="#accordion1" id="odontologo"><i class="fas fa-tooth"></i> Odontologia</a>
                <div id="item-5" class="collapse">
                    <ul class="nav flex-column ml-3">
                        <li class="nav-item">
                            <a class="nav-link" href="'.base_url().'Bucal"><i class="far fa-file-alt"></i> Examen Bucal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="'.base_url().'Odontograma"><i class="fas fa-teeth-open"></i> Odontograma</a>
                        </li>                         
                        <li class="nav-item">
                            <a class="nav-link" href="'.base_url().'ConsultaO"><i class="fas fa-file-medical-alt"></i> Consultas</a>
                        </li>
                    </ul>
                </div>
            </li>';
            ?>
            <?php $rol=$this->session->userdata('rol');
                if($rol=='Psicologo') 
                echo' 
            <li class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#item-6" data-parent="#accordion1" id="psicologo"><i class="fas fa-brain"></i> Psicologia</a>
                <div id="item-6" class="collapse">
                    <ul class="nav flex-column ml-3">
                        <li class="nav-item">
                            <a class="nav-link" href="'.base_url().'Hpsicologia"><i class="far fa-file-alt"></i> Hoja Psicologia</a>
                        </li>                      
                        <li class="nav-item">
                            <a class="nav-link" href="'.base_url().'ConsultaP"><i class="fas fa-file-medical-alt"></i> Consultas</a>
                        </li>    
                        
                    </ul>
                </div>
            </li>';
            if($rol!='Psicologo')
           echo '
            <li class="nav-item">
                <a class="nav-link" href="'.base_url().'Impresion"  id="impresion"><i class="fas fa-print"></i> Imprimir</a>
            </li>';
            ?>
        </ul>
    </div>

    <div class='col-md-10'>