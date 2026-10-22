-- Anulación de historiales abiertos por error (solo sin atenciones) y desbloqueo de cuentas por el administrador.
ALTER TABLE medic.historial
    ADD COLUMN anulado_at timestamptz,
    ADD COLUMN anulado_por integer,
    ADD COLUMN anulado_motivo text;
ALTER TABLE medic.historial
    ADD CONSTRAINT historial_anulacion_coherente CHECK (
        (anulado_at IS NULL AND anulado_por IS NULL AND anulado_motivo IS NULL)
        OR (anulado_at IS NOT NULL AND anulado_motivo IS NOT NULL AND length(btrim(anulado_motivo)) >= 10)),
    ADD CONSTRAINT historial_anulado_por_fk FOREIGN KEY (anulado_por) REFERENCES public.users (id) ON UPDATE RESTRICT ON DELETE SET NULL;
CREATE INDEX historial_anulado_idx ON medic.historial (anulado_at) WHERE anulado_at IS NOT NULL;

ALTER TABLE public.accesos DROP CONSTRAINT accesos_resultado_check;
ALTER TABLE public.accesos
    ADD CONSTRAINT accesos_resultado_check CHECK (resultado IN ('correcto','fallido','bloqueado','salida','desbloqueado')),
    ADD COLUMN detalle varchar(200);
