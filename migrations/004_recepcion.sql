-- Preserve the original personnel roles and add the reception role for the clinic.
ALTER TABLE public.users DROP CONSTRAINT users_rol_check;
ALTER TABLE public.users ADD CONSTRAINT users_rol_check CHECK (rol IN (
    'Administrador','Comandante','Registro','Revista',
    'Medico General','Pediatra','Odontologo','Psicologo','Enfermera',
    'Administrador Consultorio','Recepcion'
));
