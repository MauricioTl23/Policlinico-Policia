-- Historical snapshots intentionally do not reference live identities or records:
-- audit evidence must survive a deleted account, contact or source record.
CREATE TABLE medic.bitacora (
    evento bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    fecha timestamptz NOT NULL DEFAULT clock_timestamp(),
    actor jsonb,
    origen text NOT NULL CHECK (origen IN ('WEB','TECNICO')),
    conexion text NOT NULL,
    solicitud text,
    ruta text,
    tabla text NOT NULL,
    registro text NOT NULL,
    historial_referencia text,
    operacion text NOT NULL CHECK (operacion IN ('INSERT','UPDATE','DELETE')),
    campos text[] NOT NULL,
    CHECK (actor IS NULL OR jsonb_typeof(actor)='object')
);
CREATE INDEX bitacora_fecha_idx ON medic.bitacora(fecha DESC,evento DESC);
CREATE INDEX bitacora_actor_idx ON medic.bitacora((actor->>'cuenta'),fecha DESC);
CREATE INDEX bitacora_historial_idx ON medic.bitacora(historial_referencia,fecha DESC);
CREATE INDEX bitacora_tabla_idx ON medic.bitacora(tabla,fecha DESC);

CREATE FUNCTION medic.proteger_bitacora() RETURNS trigger
LANGUAGE plpgsql SET search_path=pg_catalog,medic AS $$
BEGIN
    IF TG_OP='INSERT' AND pg_trigger_depth()>1 THEN RETURN NEW; END IF;
    RAISE EXCEPTION 'La bitácora es de solo lectura y solo acepta eventos de los disparadores' USING ERRCODE='42501';
END; $$;
CREATE TRIGGER bitacora_inmutable BEFORE INSERT OR UPDATE OR DELETE ON medic.bitacora
FOR EACH ROW EXECUTE FUNCTION medic.proteger_bitacora();
CREATE TRIGGER bitacora_no_truncar BEFORE TRUNCATE ON medic.bitacora
FOR EACH STATEMENT EXECUTE FUNCTION medic.proteger_bitacora();

CREATE FUNCTION medic.prohibir_truncado_auditado() RETURNS trigger
LANGUAGE plpgsql SET search_path=pg_catalog,medic AS $$
BEGIN
    RAISE EXCEPTION 'Las tablas auditadas no permiten vaciado masivo sin trazabilidad' USING ERRCODE='42501';
END; $$;

CREATE FUNCTION medic.registrar_evento() RETURNS trigger
LANGUAGE plpgsql SECURITY DEFINER SET search_path=pg_catalog,medic AS $$
DECLARE
    anterior jsonb := '{}'::jsonb;
    posterior jsonb := '{}'::jsonb;
    fila jsonb;
    cambios text[];
    identidad jsonb;
    contexto text;
BEGIN
    IF TG_OP<>'INSERT' THEN anterior:=to_jsonb(OLD); END IF;
    IF TG_OP<>'DELETE' THEN posterior:=to_jsonb(NEW); END IF;
    SELECT array_agg(clave ORDER BY clave) INTO cambios
    FROM (SELECT jsonb_object_keys(anterior || posterior) clave) claves
    WHERE (anterior->clave) IS DISTINCT FROM (posterior->clave);
    IF cambios IS NULL THEN RETURN NULL; END IF;
    -- Keep field names only. Never persist passwords/hashes, clinical narratives,
    -- diagnoses, contact values or complete before/after row images in the audit log.
    fila:=CASE WHEN TG_OP='DELETE' THEN anterior ELSE posterior END;
    contexto:=NULLIF(current_setting('poli.actor',true),'');
    IF contexto IS NOT NULL THEN identidad:=contexto::jsonb; END IF;
    INSERT INTO medic.bitacora(actor,origen,conexion,solicitud,ruta,tabla,registro,historial_referencia,operacion,campos)
    VALUES (identidad,CASE WHEN identidad IS NULL THEN 'TECNICO' ELSE 'WEB' END,session_user,
      NULLIF(current_setting('poli.solicitud',true),''),NULLIF(current_setting('poli.ruta',true),''),
      TG_TABLE_SCHEMA||'.'||TG_TABLE_NAME,COALESCE(fila->>TG_ARGV[0],'sin clave'),
      CASE WHEN TG_TABLE_NAME='historial' THEN fila->>'id_historial' ELSE fila->>'fk_id_historial' END,
      TG_OP,cambios);
    RETURN NULL;
END; $$;
REVOKE ALL ON FUNCTION medic.registrar_evento() FROM PUBLIC;

DO $$
DECLARE item text[];
BEGIN
    FOREACH item SLICE 1 IN ARRAY ARRAY[
      ['medic','paciente','id_paciente'],['medic','historial','id_historial'],
      ['medic','antecedente','id_antecedente'],['medic','fisico','id_fisico'],
      ['medic','bucal','id_bucal'],['medic','odontograma','id_odonto'],
      ['medic','consulta_signo_vital','id_signo'],['medic','consulta_m','id_con_m'],
      ['medic','consulta_o','id_consulta_o'],['medic','consulta_psi','id_cons_psi'],
      ['medic','historial_psi','id_psicologia'],['medic','familiar','id_familiar'],
      ['medic','responsable','id_responsable'],['medic','cie10','id_cie10'],
      ['public','users','id'],['public','personal','id'],['public','destino','id'],
      ['public','domicilio','id'],['public','grupo_familiar','id'],['public','emergencia','id']
    ] LOOP
      EXECUTE format('CREATE TRIGGER trazabilidad AFTER INSERT OR UPDATE OR DELETE ON %I.%I FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento(%L)',item[1],item[2],item[3]);
      EXECUTE format('CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON %I.%I FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado()',item[1],item[2]);
    END LOOP;
END; $$;
