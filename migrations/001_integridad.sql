-- Preserve original identities. Explicit references replace an unenforced polymorphic link.
ALTER TABLE medic.historial ADD COLUMN paciente_id integer, ADD COLUMN personal_id integer, ADD COLUMN beneficiario_id integer;
CREATE FUNCTION medic.sync_historial_persona() RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
    IF TG_OP='UPDATE' AND (NEW.fk_id_paciente IS DISTINCT FROM OLD.fk_id_paciente OR (CASE WHEN NEW.tipo IN ('PARTICULAR','ESTUDIANTE') THEN 'PACIENTE' ELSE NEW.tipo END) IS DISTINCT FROM (CASE WHEN OLD.tipo IN ('PARTICULAR','ESTUDIANTE') THEN 'PACIENTE' ELSE OLD.tipo END)) THEN
        RAISE EXCEPTION 'La identidad de un historial no se reasigna a otra persona' USING ERRCODE='23514';
    END IF;
    NEW.paciente_id := NULL; NEW.personal_id := NULL; NEW.beneficiario_id := NULL;
    CASE NEW.tipo
      WHEN 'PARTICULAR','ESTUDIANTE' THEN NEW.paciente_id := NEW.fk_id_paciente;
      WHEN 'ASEGURADO' THEN NEW.personal_id := NEW.fk_id_paciente;
      WHEN 'BENEFICIARIO' THEN NEW.beneficiario_id := NEW.fk_id_paciente;
      ELSE RAISE EXCEPTION 'Tipo de historial no válido' USING ERRCODE='23514';
    END CASE;
    RETURN NEW;
END; $$;
CREATE TRIGGER historial_persona_sync BEFORE INSERT OR UPDATE ON medic.historial FOR EACH ROW EXECUTE FUNCTION medic.sync_historial_persona();
UPDATE medic.historial SET fk_id_paciente=fk_id_paciente;
ALTER TABLE medic.historial
 ADD CONSTRAINT historial_paciente_fk FOREIGN KEY(paciente_id) REFERENCES medic.paciente(id_paciente) ON DELETE RESTRICT ON UPDATE RESTRICT,
 ADD CONSTRAINT historial_personal_fk FOREIGN KEY(personal_id) REFERENCES public.personal(id) ON DELETE RESTRICT ON UPDATE RESTRICT,
 ADD CONSTRAINT historial_beneficiario_fk FOREIGN KEY(beneficiario_id) REFERENCES public.grupo_familiar(id) ON DELETE RESTRICT ON UPDATE RESTRICT,
 ADD CONSTRAINT historial_persona_coherente CHECK (
   (tipo IN ('PARTICULAR','ESTUDIANTE') AND paciente_id IS NOT NULL AND paciente_id=fk_id_paciente AND personal_id IS NULL AND beneficiario_id IS NULL)
   OR (tipo='ASEGURADO' AND personal_id IS NOT NULL AND personal_id=fk_id_paciente AND paciente_id IS NULL AND beneficiario_id IS NULL)
   OR (tipo='BENEFICIARIO' AND beneficiario_id IS NOT NULL AND beneficiario_id=fk_id_paciente AND paciente_id IS NULL AND personal_id IS NULL));
CREATE UNIQUE INDEX historial_persona_unica ON medic.historial ((CASE WHEN tipo IN ('PARTICULAR','ESTUDIANTE') THEN 'PACIENTE' ELSE tipo END),fk_id_paciente);
CREATE INDEX historial_personal_idx ON medic.historial(personal_id);
CREATE INDEX historial_beneficiario_idx ON medic.historial(beneficiario_id);
CREATE INDEX historial_paciente_idx ON medic.historial(paciente_id);
ALTER TABLE medic.consulta_m ADD CONSTRAINT consulta_m_historial_fk FOREIGN KEY(fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT,
 ADD CONSTRAINT consulta_m_profesional_fk FOREIGN KEY(fk_id_medico) REFERENCES public.personal(id) ON DELETE RESTRICT;
ALTER TABLE medic.consulta_o ADD CONSTRAINT consulta_o_historial_fk FOREIGN KEY(fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT,
 ADD CONSTRAINT consulta_o_profesional_fk FOREIGN KEY(fk_id_medico) REFERENCES public.personal(id) ON DELETE RESTRICT;
ALTER TABLE medic.consulta_psi ADD CONSTRAINT consulta_psi_profesional_fk FOREIGN KEY(fk_id_medico) REFERENCES public.personal(id) ON DELETE RESTRICT;
ALTER TABLE medic.consulta_signo_vital ADD CONSTRAINT signo_historial_par UNIQUE(id_signo,fk_id_historial);
ALTER TABLE medic.odontograma ADD CONSTRAINT odontograma_historial_par UNIQUE(id_odonto,fk_id_historial);
ALTER TABLE medic.consulta_m ADD CONSTRAINT consulta_m_signo_historial_fk FOREIGN KEY(fk_id_consulta_sv,fk_id_historial) REFERENCES medic.consulta_signo_vital(id_signo,fk_id_historial) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE medic.consulta_o ADD CONSTRAINT consulta_o_signo_historial_fk FOREIGN KEY(fk_id_consulta_sv,fk_id_historial) REFERENCES medic.consulta_signo_vital(id_signo,fk_id_historial) ON DELETE RESTRICT ON UPDATE RESTRICT,
 ADD CONSTRAINT consulta_o_diente_historial_fk FOREIGN KEY(fk_id_odontograma,fk_id_historial) REFERENCES medic.odontograma(id_odonto,fk_id_historial) ON DELETE RESTRICT ON UPDATE RESTRICT;
-- Deleting a catalog item or a source record must not silently erase clinical information.
ALTER TABLE medic.consulta_psi DROP CONSTRAINT con_psi_fk, DROP CONSTRAINT con_psi_fk1,
 ADD CONSTRAINT con_psi_fk FOREIGN KEY(fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT,
 ADD CONSTRAINT con_psi_fk1 FOREIGN KEY(fk_id_cie10) REFERENCES medic.cie10(id_cie10) ON DELETE RESTRICT;
ALTER TABLE medic.historial_psi DROP CONSTRAINT hpsicologia_fk,
 ADD CONSTRAINT hpsicologia_fk FOREIGN KEY(fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT;
ALTER TABLE medic.odontograma DROP CONSTRAINT odontograma_fk,
 ADD CONSTRAINT odontograma_fk FOREIGN KEY(fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT;
ALTER TABLE medic.responsable DROP CONSTRAINT responsable_fk,
 ADD CONSTRAINT responsable_fk FOREIGN KEY(fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT;
ALTER TABLE medic.familiar DROP CONSTRAINT familiar_fk,
 ADD CONSTRAINT familiar_fk FOREIGN KEY(fk_id_paciente) REFERENCES medic.paciente(id_paciente) ON DELETE RESTRICT;
ALTER TABLE public.users DROP CONSTRAINT users_personal_id_foreign,
 ADD CONSTRAINT users_personal_id_foreign FOREIGN KEY(personal_id) REFERENCES public.personal(id) ON DELETE RESTRICT;
ALTER TABLE medic.antecedente ADD CONSTRAINT antecedente_historial_unico UNIQUE(fk_id_historial);
ALTER TABLE medic.bucal ADD CONSTRAINT bucal_historial_unico UNIQUE(fk_id_historial);
ALTER TABLE medic.responsable ADD CONSTRAINT responsable_historial_unico UNIQUE(fk_id_historial);
ALTER TABLE medic.odontograma ADD CONSTRAINT odontograma_pieza_unica UNIQUE(fk_id_historial,diente);
CREATE UNIQUE INDEX users_correo_normalizado_unico ON public.users(lower(btrim(email)));
CREATE UNIQUE INDEX users_personal_unico ON public.users(personal_id) WHERE personal_id IS NOT NULL;
CREATE UNIQUE INDEX paciente_ci_normalizado_unico ON medic.paciente(upper(btrim(ci)));
-- Missing structural rows contain no invented contact details.
INSERT INTO medic.responsable(fk_id_historial)
 SELECT h.id_historial FROM medic.historial h WHERE h.tipo<>'ASEGURADO' AND NOT EXISTS(SELECT 1 FROM medic.responsable r WHERE r.fk_id_historial=h.id_historial);
-- Imported CI collisions need human review. Prevent new collisions without merging old people.
CREATE FUNCTION public.prevenir_ci_personal_duplicado() RETURNS trigger LANGUAGE plpgsql AS $$
DECLARE clave text;
BEGIN
    clave:=upper(btrim(NEW.ci));
    IF TG_OP='UPDATE' AND clave=upper(btrim(OLD.ci)) THEN RETURN NEW; END IF;
    IF clave='' THEN RAISE EXCEPTION 'El CI del personal no puede estar vacío' USING ERRCODE='23514'; END IF;
    PERFORM pg_advisory_xact_lock(hashtextextended('pconsultorio-personal-ci:'||clave,0));
    IF EXISTS(SELECT 1 FROM public.personal p WHERE upper(btrim(p.ci))=clave AND p.id<>NEW.id) THEN
        RAISE EXCEPTION 'El CI ya está asociado a un funcionario; revise el registro existente' USING ERRCODE='23505';
    END IF;
    RETURN NEW;
END; $$;
CREATE TRIGGER personal_ci_no_nuevos_duplicados BEFORE INSERT OR UPDATE OF ci ON public.personal FOR EACH ROW EXECUTE FUNCTION public.prevenir_ci_personal_duplicado();
CREATE INDEX personal_ci_normalizado_idx ON public.personal(upper(btrim(ci)));
CREATE INDEX consulta_m_historial_idx ON medic.consulta_m(fk_id_historial);
CREATE INDEX consulta_o_historial_idx ON medic.consulta_o(fk_id_historial);
CREATE INDEX consulta_m_profesional_idx ON medic.consulta_m(fk_id_medico);
CREATE INDEX consulta_o_profesional_idx ON medic.consulta_o(fk_id_medico);
CREATE INDEX consulta_psi_profesional_idx ON medic.consulta_psi(fk_id_medico);
