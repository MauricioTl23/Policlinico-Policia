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
        <a class="btn btn-outline-success nav-link " href="<?= base_url()?>Paciente/listasegurado"><b>Lista de Asegurado</b> </a>
      </li>
      &nbsp;
      <li class="nav-item ">
        <a class="btn btn-outline-success nav-link " href="<?= base_url()?>Paciente/listabeneficiario"><b>Lista de Beneficiario</b> </a>
      </li>
      &nbsp;
      <li class="nav-item ">
        <a class="btn btn-outline-success nav-link " href="<?= base_url()?>Paciente/listaparticular"><b>Lista de Pacientes</b> </a>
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
        echo '<a class="dropdown-item" href="'. base_url().'Informe/informe_ped">PEDIATRIA</a>';
        if($rol=='Odontologo' || $rol=='Administrador Consultorio') 
        echo '<a class="dropdown-item" href="'. base_url().'Informe/informe_odn">ODONTOLOGIA</a>';
        if($rol=='Psicologo' || $rol=='Administrador Consultorio') 
        echo '<a class="dropdown-item" href="'. base_url().'Informe/informe_psi">PSICOLOGIA</a>';
        ?>   
        </div>
      </li>
    </ul>

</div>
</nav>
<div>