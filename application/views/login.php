<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="<?php  echo base_url('assets/css');?>/bootstrap.min.css" rel="stylesheet">
    <link href="<?php  echo base_url('assets/css');?>/login.css" rel="stylesheet">
    <link rel="icon" href="<?=base_url('assets/img')?>/logodirec.ico" type="image/ico">
    <title>Ingreso al Policonsultorio Policial</title>
</head>
<body>
    <div id="login">
        <h3 class="text-center text-white pt-5"> Policonsultorio Policial</h3>
        <div class="container">
            <div id="login-row" class="row justify-content-center align-items-center">
                <div id="login-column" class="col-md-6">
                    <div id="login-box" class="col-md-12">
                        <form id="login-form" class="form" action="<?=base_url()?>Login/consultar" method="post">
                            <h3 class="text-center text-dark">Ingreso al Sistema Policonsultorio</h3>
                            <div class="form-group">
                                <label for="user" class="text-drak">Cuenta:</label><br>
                                <input type="text" name="user" id="user" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="pass" class="text-dark">Contraseña:</label><br>
                                <input type="password" name="pass" id="pass" class="form-control" required autocomplete='off'>
                            </div>
             
                            <div class="form-group">
                                <input type="submit" name="submit" class="btn btn-success btn-md" value="Ingresar">
                            </div>
          
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script src="<?=base_url('assets/js');?>/jquery.min.js"></script>
  <script src="<?=base_url('assets/js');?>/jquery-ui.js"></script>
  <script src="<?=base_url('assets/js');?>/popper.min.js"></script>
  <script src="<?=base_url('assets/js');?>/bootstrap.min.js"></script>
</html>