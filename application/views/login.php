<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173b3a">
    <title>Ingreso al Sistema · POLI Salud</title>
    <link rel="icon" href="<?=base_url('assets/img/logodirec.ico')?>">
    <link rel="stylesheet" href="<?=base_url('assets/css/bootstrap.min.css')?>">
    <link rel="stylesheet" href="<?=base_url('assets/css/all.css')?>">
    <link rel="stylesheet" href="<?=base_url('assets/css/clinico.css')?>?v=2">
</head>
<body class="login-page">
<main class="login-layout">
    <section class="login-story" aria-label="Policonsultorio Policial">
        <a class="app-brand" href="<?=base_url()?>"><span class="brand-symbol" aria-hidden="true"><i class="fas fa-plus"></i></span><span><strong>POLI<span class="brand-light">salud</span></strong><small>POLICONSULTORIO POLICIAL</small></span></a>
        <div class="login-story-content"><span class="story-label"><span class="unit-dot"></span> AL SERVICIO DE NUESTRA FAMILIA POLICIAL</span><h1>Más cerca.<br>Mejor cuidado.</h1><p>Un espacio para acompañar cada atención y mantener la historia de salud de nuestros pacientes siempre a mano.</p><div class="story-graphic" aria-hidden="true"><span class="graphic-ring ring-one"></span><span class="graphic-ring ring-two"></span><span class="graphic-ring ring-three"></span><span class="graphic-core"><i class="fas fa-heartbeat"></i></span><span class="graphic-note note-one"><i class="fas fa-check"></i> Continuidad en la atención</span><span class="graphic-note note-two"><i class="fas fa-file-medical"></i> Cada historia importa</span></div></div>
        <div class="story-footer"><span>Dirección Departamental de Salud y Bienestar Social</span><strong>Oruro, Bolivia</strong></div>
    </section>
    <section class="login-panel" aria-label="Acceso al sistema">
        <div class="login-form-wrap"><span class="login-welcome-icon" aria-hidden="true"><i class="fas fa-stethoscope"></i></span><p class="eyebrow">BIENVENIDO A POLI SALUD</p><h2>Tu jornada empieza aquí.</h2><p class="login-intro">Ingresa con tu cuenta para continuar con la atención.</p>
            <?php if(!empty($login_error)): ?><div class="login-error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span><?=html_escape($login_error)?></span></div><?php endif; ?>
            <form id="login-form" action="<?=base_url('Login/consultar')?>" method="post">
<?=poli_csrf_field()?>
                <div class="form-group"><label for="user">Cuenta de usuario</label><div class="input-with-icon"><i class="far fa-user" aria-hidden="true"></i><input type="text" name="user" id="user" class="form-control" required autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="Tu cuenta asignada"></div></div>
                <div class="form-group"><label for="pass">Contraseña</label><div class="input-with-icon password-input"><i class="fas fa-lock" aria-hidden="true"></i><input type="password" name="pass" id="pass" class="form-control" required autocomplete="current-password" placeholder="Ingresa tu contraseña"><button type="button" class="password-toggle" aria-label="Mostrar contraseña" aria-pressed="false"><i class="far fa-eye" aria-hidden="true"></i></button></div></div>
                <button type="submit" class="btn btn-primary login-submit">Ingresar al sistema <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
            </form>
            <details class="login-help"><summary><i class="far fa-question-circle" aria-hidden="true"></i> ¿Necesitas ayuda para ingresar?</summary><p>Utiliza la cuenta que te asignó la administración del policonsultorio. Si no recuerdas tus datos o tu acceso está inactivo, comunícate con la persona responsable del sistema.</p></details>
            <div class="login-privacy"><i class="fas fa-shield-alt" aria-hidden="true"></i><p>Acceso exclusivo para personal autorizado.<br>Cuida la privacidad de la información de cada paciente.</p></div>
        </div>
        <div class="login-panel-footer">Policonsultorio Policial “Virgen de Copacabana”<span>Oruro · Bolivia</span></div>
    </section>
</main>
<script src="<?=base_url('assets/js/login-ui.js')?>?v=2"></script>
</body>
</html>
