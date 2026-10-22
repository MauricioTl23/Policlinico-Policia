-- Registro de ingresos al sistema y base del bloqueo temporal por intentos repetidos.
-- No guarda contraseñas. La cuenta escrita se conserva en minúsculas y recortada a 255 caracteres.
CREATE TABLE public.accesos (
    id bigserial PRIMARY KEY,
    fecha timestamptz NOT NULL DEFAULT now(),
    cuenta_texto varchar(255) NOT NULL,
    cuenta_id integer,
    ip varchar(45) NOT NULL,
    resultado varchar(20) NOT NULL CHECK (resultado IN ('correcto','fallido','bloqueado','salida')),
    navegador varchar(200)
);
CREATE INDEX accesos_fecha_idx ON public.accesos (fecha DESC);
CREATE INDEX accesos_cuenta_idx ON public.accesos (cuenta_texto, fecha DESC);
CREATE INDEX accesos_ip_idx ON public.accesos (ip, fecha DESC);
