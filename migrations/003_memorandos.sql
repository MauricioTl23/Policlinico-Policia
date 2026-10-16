-- Optional references in the imported personnel module must point to existing memoranda.
ALTER TABLE public.destino ADD CONSTRAINT destino_memorandum_fk FOREIGN KEY(memorandum_id) REFERENCES public.memorandum(id) ON DELETE RESTRICT;
ALTER TABLE public.formacion ADD CONSTRAINT formacion_memorandum_fk FOREIGN KEY(memorandum_id) REFERENCES public.memorandum(id) ON DELETE RESTRICT;
ALTER TABLE public.jubilacion ADD CONSTRAINT jubilacion_memorandum_fk FOREIGN KEY(memorandum_id) REFERENCES public.memorandum(id) ON DELETE RESTRICT;
CREATE INDEX destino_memorandum_idx ON public.destino(memorandum_id);
CREATE INDEX formacion_memorandum_idx ON public.formacion(memorandum_id);
CREATE INDEX jubilacion_memorandum_idx ON public.jubilacion(memorandum_id);
