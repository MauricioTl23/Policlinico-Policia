-- La cuenta de cada acceso queda vinculada a public.users; si la cuenta se elimina, el registro se conserva sin vínculo.
ALTER TABLE public.accesos
    ADD CONSTRAINT accesos_cuenta_fk FOREIGN KEY (cuenta_id) REFERENCES public.users (id) ON UPDATE RESTRICT ON DELETE SET NULL;
CREATE INDEX accesos_cuenta_id_idx ON public.accesos (cuenta_id) WHERE cuenta_id IS NOT NULL;
