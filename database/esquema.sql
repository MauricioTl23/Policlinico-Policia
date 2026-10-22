--
-- PostgreSQL database dump
--

\restrict POLI_SALUD_BASELINE_20261022

-- Dumped from database version 18.6 (Homebrew)
-- Dumped by pg_dump version 18.6 (Homebrew)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: medic; Type: SCHEMA; Schema: -; Owner: -
--

CREATE SCHEMA medic;


--
-- Name: public; Type: SCHEMA; Schema: -; Owner: -
--

-- *not* creating schema, since initdb creates it


--
-- Name: prohibir_truncado_auditado(); Type: FUNCTION; Schema: medic; Owner: -
--

CREATE FUNCTION medic.prohibir_truncado_auditado() RETURNS trigger
    LANGUAGE plpgsql
    SET search_path TO 'pg_catalog', 'medic'
    AS $$
BEGIN
    RAISE EXCEPTION 'Las tablas auditadas no permiten vaciado masivo sin trazabilidad' USING ERRCODE='42501';
END; $$;


--
-- Name: proteger_bitacora(); Type: FUNCTION; Schema: medic; Owner: -
--

CREATE FUNCTION medic.proteger_bitacora() RETURNS trigger
    LANGUAGE plpgsql
    SET search_path TO 'pg_catalog', 'medic'
    AS $$
BEGIN
    IF TG_OP='INSERT' AND pg_trigger_depth()>1 THEN RETURN NEW; END IF;
    RAISE EXCEPTION 'La bitácora es de solo lectura y solo acepta eventos de los disparadores' USING ERRCODE='42501';
END; $$;


--
-- Name: registrar_evento(); Type: FUNCTION; Schema: medic; Owner: -
--

CREATE FUNCTION medic.registrar_evento() RETURNS trigger
    LANGUAGE plpgsql SECURITY DEFINER
    SET search_path TO 'pg_catalog', 'medic'
    AS $$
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


--
-- Name: sync_historial_persona(); Type: FUNCTION; Schema: medic; Owner: -
--

CREATE FUNCTION medic.sync_historial_persona() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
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


--
-- Name: prevenir_ci_personal_duplicado(); Type: FUNCTION; Schema: public; Owner: -
--

CREATE FUNCTION public.prevenir_ci_personal_duplicado() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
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


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: antecedente; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.antecedente (
    id_antecedente integer NOT NULL,
    alergia character varying(500) DEFAULT 'NO'::character varying,
    asma character varying(500) DEFAULT 'NO'::character varying,
    diabete character varying(500) DEFAULT 'NO'::character varying,
    tuberc character varying(500) DEFAULT 'NO'::character varying,
    hiperten character varying(500) DEFAULT 'NO'::character varying,
    hepatitis character varying(500) DEFAULT 'NO'::character varying,
    enf_gastrica character varying(500) DEFAULT 'NO'::character varying,
    chagas character varying(500) DEFAULT 'NO'::character varying,
    enf_renal character varying(500) DEFAULT 'NO'::character varying,
    hemorragia character varying(500) DEFAULT 'NO'::character varying,
    epilepsia character varying(500) DEFAULT 'NO'::character varying,
    cardiopatia character varying(500) DEFAULT 'NO'::character varying,
    cancer character varying(500) DEFAULT 'NO'::character varying,
    its character varying(500) DEFAULT 'NO'::character varying,
    vih character varying(500) DEFAULT 'NO'::character varying,
    transt_psi character varying(500) DEFAULT 'NO'::character varying,
    itu character varying(500) DEFAULT 'NO'::character varying,
    otro character varying(1000) DEFAULT 'NO'::character varying,
    no_pat character varying(1000) DEFAULT 'NO'::character varying,
    fam_pat character varying(1000) DEFAULT 'NO'::character varying,
    fam_no_pat character varying(1000) DEFAULT 'NO'::character varying,
    fk_id_historial integer NOT NULL
);


--
-- Name: antecedente_idAntecedente_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic."antecedente_idAntecedente_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: antecedente_idAntecedente_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic."antecedente_idAntecedente_seq" OWNED BY medic.antecedente.id_antecedente;


--
-- Name: bitacora; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.bitacora (
    evento bigint NOT NULL,
    fecha timestamp with time zone DEFAULT clock_timestamp() NOT NULL,
    actor jsonb,
    origen text NOT NULL,
    conexion text NOT NULL,
    solicitud text,
    ruta text,
    tabla text NOT NULL,
    registro text NOT NULL,
    historial_referencia text,
    operacion text NOT NULL,
    campos text[] NOT NULL,
    CONSTRAINT bitacora_actor_check CHECK (((actor IS NULL) OR (jsonb_typeof(actor) = 'object'::text))),
    CONSTRAINT bitacora_operacion_check CHECK ((operacion = ANY (ARRAY['INSERT'::text, 'UPDATE'::text, 'DELETE'::text]))),
    CONSTRAINT bitacora_origen_check CHECK ((origen = ANY (ARRAY['WEB'::text, 'TECNICO'::text])))
);


--
-- Name: bitacora_evento_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

ALTER TABLE medic.bitacora ALTER COLUMN evento ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME medic.bitacora_evento_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: bucal; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.bucal (
    id_bucal integer NOT NULL,
    higuiene character varying(20) DEFAULT 'BUENO'::character varying,
    protesis character varying(20) DEFAULT 'NO'::character varying,
    estado_prot character varying(500),
    pat_protesis character varying(500),
    dentario character varying(500),
    mucosa character varying(500),
    glandula character varying(500),
    lengua character varying(500),
    oclusion character varying(500),
    labio character varying(500),
    atm character varying(500),
    otro character varying(1000),
    observacion character varying(1000),
    fk_id_historial integer NOT NULL,
    tartaro character varying(1000) DEFAULT 'NO'::character varying,
    movilidad character varying(1000) DEFAULT 'NO'::character varying,
    periodontal character varying(1000) DEFAULT 'NO'::character varying
);


--
-- Name: bucal_idBucal_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic."bucal_idBucal_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: bucal_idBucal_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic."bucal_idBucal_seq" OWNED BY medic.bucal.id_bucal;


--
-- Name: cie10; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.cie10 (
    id_cie10 integer NOT NULL,
    codigo character varying(10) NOT NULL,
    descripcion character varying(200) NOT NULL
);


--
-- Name: cie10_idCie10_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic."cie10_idCie10_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: cie10_idCie10_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic."cie10_idCie10_seq" OWNED BY medic.cie10.id_cie10;


--
-- Name: consulta_psi; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.consulta_psi (
    id_cons_psi integer NOT NULL,
    fecha timestamp without time zone DEFAULT now() NOT NULL,
    actividad character varying(20) NOT NULL,
    nivel_int character varying(20) NOT NULL,
    observacion character varying(2000) NOT NULL,
    fk_id_historial integer NOT NULL,
    fk_id_cie10 integer NOT NULL,
    fk_id_medico integer NOT NULL,
    lugar character varying(300) NOT NULL
);


--
-- Name: con_psi_id_cons_psi_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic.con_psi_id_cons_psi_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: con_psi_id_cons_psi_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic.con_psi_id_cons_psi_seq OWNED BY medic.consulta_psi.id_cons_psi;


--
-- Name: consulta_m; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.consulta_m (
    id_con_m integer NOT NULL,
    fecha timestamp without time zone DEFAULT now() NOT NULL,
    tipo character varying(50) NOT NULL,
    subjetivo character varying(2500),
    objetivo character varying(2500),
    tratamiento character varying(2500) NOT NULL,
    resumen character varying(2000),
    fk_id_medico integer NOT NULL,
    fk_id_cie10 integer NOT NULL,
    fk_id_consulta_sv integer NOT NULL,
    lugar character varying(300) NOT NULL,
    fk_id_historial integer NOT NULL
);


--
-- Name: consulta_m_id_con_m_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic.consulta_m_id_con_m_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: consulta_m_id_con_m_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic.consulta_m_id_con_m_seq OWNED BY medic.consulta_m.id_con_m;


--
-- Name: consulta_o; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.consulta_o (
    id_consulta_o integer NOT NULL,
    diagnostico character varying(1000) NOT NULL,
    tratamiento character varying(1000) NOT NULL,
    resumen_t character varying(1000),
    fk_id_odontograma integer,
    fk_id_cie10 integer NOT NULL,
    fk_id_medico integer NOT NULL,
    fk_id_consulta_sv integer NOT NULL,
    fecha timestamp without time zone DEFAULT now() NOT NULL,
    lugar character varying(300) NOT NULL,
    fk_id_historial integer NOT NULL
);


--
-- Name: consulta_o_id_consulta_o_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic.consulta_o_id_consulta_o_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: consulta_o_id_consulta_o_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic.consulta_o_id_consulta_o_seq OWNED BY medic.consulta_o.id_consulta_o;


--
-- Name: consulta_signo_vital; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.consulta_signo_vital (
    id_signo integer NOT NULL,
    talla double precision DEFAULT 0,
    peso double precision DEFAULT 0,
    temperatura double precision DEFAULT 0,
    fc character varying(20),
    pa character varying(20),
    fr character varying(20),
    fecha timestamp(0) without time zone DEFAULT now() NOT NULL,
    fk_id_historial integer NOT NULL
);


--
-- Name: familiar; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.familiar (
    id_familiar integer NOT NULL,
    nombre character varying(100) NOT NULL,
    apellido_paterno character varying(50) NOT NULL,
    apellido_materno character varying(50),
    parentesco character varying(30),
    fecha_nacimiento date,
    estado_civil character varying(20),
    ocupacion character varying(100),
    telefono character varying(20),
    direccion character varying(200),
    fk_id_paciente integer NOT NULL
);


--
-- Name: familiar_id_familiar_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic.familiar_id_familiar_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: familiar_id_familiar_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic.familiar_id_familiar_seq OWNED BY medic.familiar.id_familiar;


--
-- Name: fisico; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.fisico (
    id_fisico integer NOT NULL,
    general character varying(2000),
    piel_anexo character varying(2000),
    cabeza_cuello character varying(2000),
    torax character varying(2000),
    pulmon character varying(2000),
    cardio character varying(2000),
    abdomen character varying(2000),
    genitour character varying(2000),
    extremidad character varying(2000),
    conciencia character varying(2000),
    otro character varying(2000),
    fk_id_historial integer NOT NULL
);


--
-- Name: fisico_idFisico_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic."fisico_idFisico_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: fisico_idFisico_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic."fisico_idFisico_seq" OWNED BY medic.fisico.id_fisico;


--
-- Name: historial; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.historial (
    id_historial integer NOT NULL,
    codigo character varying(20) NOT NULL,
    fecha timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    tipo character varying(20) NOT NULL,
    fk_id_paciente integer NOT NULL,
    paciente_id integer,
    personal_id integer,
    beneficiario_id integer,
    anulado_at timestamp with time zone,
    anulado_por integer,
    anulado_motivo text,
    CONSTRAINT historial_anulacion_coherente CHECK ((((anulado_at IS NULL) AND (anulado_por IS NULL) AND (anulado_motivo IS NULL)) OR ((anulado_at IS NOT NULL) AND (anulado_motivo IS NOT NULL) AND (length(btrim(anulado_motivo)) >= 10)))),
    CONSTRAINT historial_persona_coherente CHECK (((((tipo)::text = ANY ((ARRAY['PARTICULAR'::character varying, 'ESTUDIANTE'::character varying])::text[])) AND (paciente_id IS NOT NULL) AND (paciente_id = fk_id_paciente) AND (personal_id IS NULL) AND (beneficiario_id IS NULL)) OR (((tipo)::text = 'ASEGURADO'::text) AND (personal_id IS NOT NULL) AND (personal_id = fk_id_paciente) AND (paciente_id IS NULL) AND (beneficiario_id IS NULL)) OR (((tipo)::text = 'BENEFICIARIO'::text) AND (beneficiario_id IS NOT NULL) AND (beneficiario_id = fk_id_paciente) AND (paciente_id IS NULL) AND (personal_id IS NULL))))
);


--
-- Name: historial_idHistorial_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic."historial_idHistorial_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: historial_idHistorial_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic."historial_idHistorial_seq" OWNED BY medic.historial.id_historial;


--
-- Name: historial_psi; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.historial_psi (
    id_psicologia integer NOT NULL,
    resumen character varying(1500),
    valorado character varying(1500),
    iq character varying(1000),
    depresion character varying(1000),
    ansiedad character varying(1000),
    personalidad character varying(1000),
    habilidad_soc character varying(1000),
    conducta character varying(2000),
    preliminar character varying(2000),
    recomendacion character varying(2000),
    fk_id_historial integer NOT NULL,
    fecha date DEFAULT now() NOT NULL
);


--
-- Name: hpsicologia_id_psicologia_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic.hpsicologia_id_psicologia_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: hpsicologia_id_psicologia_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic.hpsicologia_id_psicologia_seq OWNED BY medic.historial_psi.id_psicologia;


--
-- Name: odontograma; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.odontograma (
    id_odonto integer NOT NULL,
    diente character varying(5) NOT NULL,
    superior character varying(100) DEFAULT 'NORMAL'::character varying NOT NULL,
    arriba character varying(100) DEFAULT 'NORMAL'::character varying NOT NULL,
    abajo character varying(100) DEFAULT 'NORMAL'::character varying NOT NULL,
    izquierda character varying(100) DEFAULT 'NORMAL'::character varying NOT NULL,
    derecha character varying(100) DEFAULT 'NORMAL'::character varying NOT NULL,
    estado character varying(100) DEFAULT 'NORMAL'::character varying NOT NULL,
    fk_id_historial integer NOT NULL,
    detalle character varying(1000) DEFAULT 'diente'::character varying NOT NULL
);


--
-- Name: odontograma_id_odonto_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic.odontograma_id_odonto_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: odontograma_id_odonto_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic.odontograma_id_odonto_seq OWNED BY medic.odontograma.id_odonto;


--
-- Name: paciente; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.paciente (
    id_paciente integer NOT NULL,
    ci character varying(255) NOT NULL,
    nombre character varying(100) NOT NULL,
    apellido_paterno character varying(50) NOT NULL,
    apellido_materno character varying(50) NOT NULL,
    genero character varying(255) NOT NULL,
    estado_civil character varying(100) NOT NULL,
    fecha_nacimiento date NOT NULL,
    lugar_nacimiento character varying(255),
    profesion character varying(150),
    telefono character varying(30),
    celular character varying(30),
    direccion character varying(500),
    lugar character varying(100) NOT NULL,
    grupo_sanguineo character varying(20)
);


--
-- Name: paciente_idPaciente_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic."paciente_idPaciente_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: paciente_idPaciente_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic."paciente_idPaciente_seq" OWNED BY medic.paciente.id_paciente;


--
-- Name: responsable; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.responsable (
    id_responsable integer NOT NULL,
    nombre_completo character varying(200),
    domicilio character varying(200),
    telefono character varying(30),
    fk_id_historial integer NOT NULL,
    celular character varying(30)
);


--
-- Name: responsable_id_responsable_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic.responsable_id_responsable_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: responsable_id_responsable_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic.responsable_id_responsable_seq OWNED BY medic.responsable.id_responsable;


--
-- Name: schema_versions; Type: TABLE; Schema: medic; Owner: -
--

CREATE TABLE medic.schema_versions (
    version text NOT NULL,
    checksum text NOT NULL,
    applied_at timestamp with time zone DEFAULT now() NOT NULL
);


--
-- Name: signo_vital_id_signo_seq; Type: SEQUENCE; Schema: medic; Owner: -
--

CREATE SEQUENCE medic.signo_vital_id_signo_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: signo_vital_id_signo_seq; Type: SEQUENCE OWNED BY; Schema: medic; Owner: -
--

ALTER SEQUENCE medic.signo_vital_id_signo_seq OWNED BY medic.consulta_signo_vital.id_signo;


--
-- Name: accesos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.accesos (
    id bigint NOT NULL,
    fecha timestamp with time zone DEFAULT now() NOT NULL,
    cuenta_texto character varying(255) NOT NULL,
    cuenta_id integer,
    ip character varying(45) NOT NULL,
    resultado character varying(20) NOT NULL,
    navegador character varying(200),
    detalle character varying(200),
    CONSTRAINT accesos_resultado_check CHECK (((resultado)::text = ANY ((ARRAY['correcto'::character varying, 'fallido'::character varying, 'bloqueado'::character varying, 'salida'::character varying, 'desbloqueado'::character varying])::text[])))
);


--
-- Name: accesos_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.accesos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: accesos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.accesos_id_seq OWNED BY public.accesos.id;


--
-- Name: configuracion_memo; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.configuracion_memo (
    id integer NOT NULL,
    referencia character varying(255) NOT NULL,
    contenido text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: configuracion_memo_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.configuracion_memo_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: configuracion_memo_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.configuracion_memo_id_seq OWNED BY public.configuracion_memo.id;


--
-- Name: destino; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.destino (
    id integer NOT NULL,
    fecha timestamp(0) without time zone,
    destino_comando character varying(255) NOT NULL,
    unidad character varying(255) NOT NULL,
    funcion character varying(255) NOT NULL,
    memorandum_id integer,
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: destino_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.destino_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: destino_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.destino_id_seq OWNED BY public.destino.id;


--
-- Name: documentacion; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.documentacion (
    id integer NOT NULL,
    codigo character varying(255) NOT NULL,
    nombre character varying(255) NOT NULL,
    descripcion character varying(1000),
    path character varying(1000) NOT NULL,
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: documentacion_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.documentacion_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: documentacion_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.documentacion_id_seq OWNED BY public.documentacion.id;


--
-- Name: domicilio; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.domicilio (
    id integer NOT NULL,
    direccion character varying(500) NOT NULL,
    numero integer,
    zona character varying(255) NOT NULL,
    descripcion character varying(255),
    punto_de_referencia character varying(255),
    observacion character varying(500),
    latitud character varying(100),
    longitud character varying(100),
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: domicilio_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.domicilio_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: domicilio_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.domicilio_id_seq OWNED BY public.domicilio.id;


--
-- Name: emergencia; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.emergencia (
    id integer NOT NULL,
    nombre_completo character varying(150) NOT NULL,
    parentesco character varying(100),
    celular character varying(30),
    telefono character varying(30),
    domicilio character varying(255),
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: emergencia_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.emergencia_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: emergencia_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.emergencia_id_seq OWNED BY public.emergencia.id;


--
-- Name: equipo_vehiculo; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.equipo_vehiculo (
    id integer NOT NULL,
    descripcion character varying(255) NOT NULL,
    observacion character varying(255),
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: equipo_vehiculo_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.equipo_vehiculo_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: equipo_vehiculo_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.equipo_vehiculo_id_seq OWNED BY public.equipo_vehiculo.id;


--
-- Name: formacion; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.formacion (
    id integer NOT NULL,
    clase character varying(100) NOT NULL,
    instituto character varying(255),
    curso_especializacion character varying(255),
    ano integer NOT NULL,
    memorandum_id integer,
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: formacion_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.formacion_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: formacion_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.formacion_id_seq OWNED BY public.formacion.id;


--
-- Name: grado; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.grado (
    id integer NOT NULL,
    descripcion character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: grado_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.grado_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: grado_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.grado_id_seq OWNED BY public.grado.id;


--
-- Name: grupo_familiar; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.grupo_familiar (
    id integer NOT NULL,
    ci character varying(20),
    nombre character varying(50) NOT NULL,
    apellido_paterno character varying(50),
    apellido_materno character varying(50),
    fecha_nacimiento timestamp(0) without time zone,
    lugar_nacimiento character varying(255),
    telefono character varying(30),
    direccion character varying(255),
    genero character varying(255) NOT NULL,
    parentesco character varying(100),
    grupo_sanguineo character varying(5),
    grado_instruccion character varying(100),
    ocupacion character varying(100),
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT grupo_familiar_genero_check CHECK (((genero)::text = ANY (ARRAY[('MASCULINO'::character varying)::text, ('FEMENINO'::character varying)::text, ('SIN DEFINIR'::character varying)::text])))
);


--
-- Name: grupo_familiar_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.grupo_familiar_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: grupo_familiar_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.grupo_familiar_id_seq OWNED BY public.grupo_familiar.id;


--
-- Name: idioma; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.idioma (
    id integer NOT NULL,
    nombre character varying(100) NOT NULL,
    comprende character varying(50),
    lee_escribe character varying(50),
    habla character varying(50),
    fluidez character varying(100),
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: idioma_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.idioma_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: idioma_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.idioma_id_seq OWNED BY public.idioma.id;


--
-- Name: instruccion; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.instruccion (
    id integer NOT NULL,
    nivel character varying(100) NOT NULL,
    ano_aprobacion integer NOT NULL,
    titulo character varying(100),
    lugar character varying(100) NOT NULL,
    establecimiento character varying(255),
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: instruccion_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.instruccion_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: instruccion_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.instruccion_id_seq OWNED BY public.instruccion.id;


--
-- Name: jubilacion; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jubilacion (
    id integer NOT NULL,
    fecha timestamp(0) without time zone NOT NULL,
    numero_orden character varying(100),
    motivo character varying(255) NOT NULL,
    memorandum_id integer,
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: jubilacion_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jubilacion_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jubilacion_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jubilacion_id_seq OWNED BY public.jubilacion.id;


--
-- Name: memorandum; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.memorandum (
    id integer NOT NULL,
    fecha timestamp(0) without time zone NOT NULL,
    fecha_respuesta timestamp(0) without time zone,
    numero integer NOT NULL,
    ano integer NOT NULL,
    direccion character varying(255) NOT NULL,
    destinatario character varying(150) NOT NULL,
    cargo_destinatario character varying(200) NOT NULL,
    referencia character varying(255) NOT NULL,
    contenido text NOT NULL,
    remitente character varying(150) NOT NULL,
    cargo_remitente character varying(200) NOT NULL,
    estado character varying(255) NOT NULL,
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: memorandum_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.memorandum_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: memorandum_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.memorandum_id_seq OWNED BY public.memorandum.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: password_resets; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_resets (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: personal; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.personal (
    id integer NOT NULL,
    formulario character varying(255) NOT NULL,
    numero_escalafon character varying(255) NOT NULL,
    apellido_paterno character varying(50),
    apellido_materno character varying(50),
    nombre character varying(100) NOT NULL,
    genero character varying(255) NOT NULL,
    grado character varying(255),
    lugar_nacimiento character varying(255) NOT NULL,
    fecha_nacimiento timestamp(0) without time zone,
    ci character varying(255) NOT NULL,
    serie character varying(255) NOT NULL,
    seccion character varying(255) NOT NULL,
    otorgado character varying(100),
    estado_civil character varying(100) NOT NULL,
    profesion character varying(150),
    telefono character varying(30),
    celular character varying(30),
    libreta_militar character varying(100),
    grupo_sanguineo character varying(20),
    fecha_ingreso timestamp(0) without time zone,
    foto character varying(255),
    estado character varying(50),
    fecha_impresion timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT personal_genero_check CHECK (((genero)::text = ANY (ARRAY[('MASCULINO'::character varying)::text, ('FEMENINO'::character varying)::text, ('SIN DEFINIR'::character varying)::text])))
);


--
-- Name: personal_civil; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.personal_civil (
    id integer NOT NULL,
    personal_civil character varying(100) NOT NULL,
    titulo_obtenido character varying(255),
    centro_estudios character varying(255),
    duracion_curso character varying(255),
    ano integer,
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: personal_civil_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.personal_civil_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: personal_civil_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.personal_civil_id_seq OWNED BY public.personal_civil.id;


--
-- Name: personal_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.personal_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: personal_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.personal_id_seq OWNED BY public.personal.id;


--
-- Name: requisito; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.requisito (
    id integer NOT NULL,
    documento character varying(150) NOT NULL,
    tiene boolean NOT NULL,
    personal_id integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: requisito_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.requisito_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: requisito_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.requisito_id_seq OWNED BY public.requisito.id;


--
-- Name: unidad; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.unidad (
    id integer NOT NULL,
    nombre character varying(255) NOT NULL,
    telefono character varying(15),
    direccion character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: unidad_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.unidad_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: unidad_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.unidad_id_seq OWNED BY public.unidad.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id integer NOT NULL,
    email character varying(255) NOT NULL,
    password character varying(255) NOT NULL,
    rol character varying(255) NOT NULL,
    foto character varying(255),
    alta boolean NOT NULL,
    remember_token character varying(100),
    personal_id integer,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT users_rol_check CHECK (((rol)::text = ANY ((ARRAY['Administrador'::character varying, 'Comandante'::character varying, 'Registro'::character varying, 'Revista'::character varying, 'Medico General'::character varying, 'Pediatra'::character varying, 'Odontologo'::character varying, 'Psicologo'::character varying, 'Enfermera'::character varying, 'Administrador Consultorio'::character varying, 'Recepcion'::character varying])::text[])))
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: antecedente id_antecedente; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.antecedente ALTER COLUMN id_antecedente SET DEFAULT nextval('medic."antecedente_idAntecedente_seq"'::regclass);


--
-- Name: bucal id_bucal; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.bucal ALTER COLUMN id_bucal SET DEFAULT nextval('medic."bucal_idBucal_seq"'::regclass);


--
-- Name: cie10 id_cie10; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.cie10 ALTER COLUMN id_cie10 SET DEFAULT nextval('medic."cie10_idCie10_seq"'::regclass);


--
-- Name: consulta_m id_con_m; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_m ALTER COLUMN id_con_m SET DEFAULT nextval('medic.consulta_m_id_con_m_seq'::regclass);


--
-- Name: consulta_o id_consulta_o; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_o ALTER COLUMN id_consulta_o SET DEFAULT nextval('medic.consulta_o_id_consulta_o_seq'::regclass);


--
-- Name: consulta_psi id_cons_psi; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_psi ALTER COLUMN id_cons_psi SET DEFAULT nextval('medic.con_psi_id_cons_psi_seq'::regclass);


--
-- Name: consulta_signo_vital id_signo; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_signo_vital ALTER COLUMN id_signo SET DEFAULT nextval('medic.signo_vital_id_signo_seq'::regclass);


--
-- Name: familiar id_familiar; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.familiar ALTER COLUMN id_familiar SET DEFAULT nextval('medic.familiar_id_familiar_seq'::regclass);


--
-- Name: fisico id_fisico; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.fisico ALTER COLUMN id_fisico SET DEFAULT nextval('medic."fisico_idFisico_seq"'::regclass);


--
-- Name: historial id_historial; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.historial ALTER COLUMN id_historial SET DEFAULT nextval('medic."historial_idHistorial_seq"'::regclass);


--
-- Name: historial_psi id_psicologia; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.historial_psi ALTER COLUMN id_psicologia SET DEFAULT nextval('medic.hpsicologia_id_psicologia_seq'::regclass);


--
-- Name: odontograma id_odonto; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.odontograma ALTER COLUMN id_odonto SET DEFAULT nextval('medic.odontograma_id_odonto_seq'::regclass);


--
-- Name: paciente id_paciente; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.paciente ALTER COLUMN id_paciente SET DEFAULT nextval('medic."paciente_idPaciente_seq"'::regclass);


--
-- Name: responsable id_responsable; Type: DEFAULT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.responsable ALTER COLUMN id_responsable SET DEFAULT nextval('medic.responsable_id_responsable_seq'::regclass);


--
-- Name: accesos id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.accesos ALTER COLUMN id SET DEFAULT nextval('public.accesos_id_seq'::regclass);


--
-- Name: configuracion_memo id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.configuracion_memo ALTER COLUMN id SET DEFAULT nextval('public.configuracion_memo_id_seq'::regclass);


--
-- Name: destino id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.destino ALTER COLUMN id SET DEFAULT nextval('public.destino_id_seq'::regclass);


--
-- Name: documentacion id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documentacion ALTER COLUMN id SET DEFAULT nextval('public.documentacion_id_seq'::regclass);


--
-- Name: domicilio id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.domicilio ALTER COLUMN id SET DEFAULT nextval('public.domicilio_id_seq'::regclass);


--
-- Name: emergencia id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.emergencia ALTER COLUMN id SET DEFAULT nextval('public.emergencia_id_seq'::regclass);


--
-- Name: equipo_vehiculo id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.equipo_vehiculo ALTER COLUMN id SET DEFAULT nextval('public.equipo_vehiculo_id_seq'::regclass);


--
-- Name: formacion id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.formacion ALTER COLUMN id SET DEFAULT nextval('public.formacion_id_seq'::regclass);


--
-- Name: grado id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.grado ALTER COLUMN id SET DEFAULT nextval('public.grado_id_seq'::regclass);


--
-- Name: grupo_familiar id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.grupo_familiar ALTER COLUMN id SET DEFAULT nextval('public.grupo_familiar_id_seq'::regclass);


--
-- Name: idioma id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.idioma ALTER COLUMN id SET DEFAULT nextval('public.idioma_id_seq'::regclass);


--
-- Name: instruccion id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.instruccion ALTER COLUMN id SET DEFAULT nextval('public.instruccion_id_seq'::regclass);


--
-- Name: jubilacion id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jubilacion ALTER COLUMN id SET DEFAULT nextval('public.jubilacion_id_seq'::regclass);


--
-- Name: memorandum id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.memorandum ALTER COLUMN id SET DEFAULT nextval('public.memorandum_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: personal id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal ALTER COLUMN id SET DEFAULT nextval('public.personal_id_seq'::regclass);


--
-- Name: personal_civil id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_civil ALTER COLUMN id SET DEFAULT nextval('public.personal_civil_id_seq'::regclass);


--
-- Name: requisito id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.requisito ALTER COLUMN id SET DEFAULT nextval('public.requisito_id_seq'::regclass);


--
-- Name: unidad id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.unidad ALTER COLUMN id SET DEFAULT nextval('public.unidad_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: antecedente antecedente_historial_unico; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.antecedente
    ADD CONSTRAINT antecedente_historial_unico UNIQUE (fk_id_historial);


--
-- Name: antecedente antecedente_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.antecedente
    ADD CONSTRAINT antecedente_pkey PRIMARY KEY (id_antecedente);


--
-- Name: bitacora bitacora_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.bitacora
    ADD CONSTRAINT bitacora_pkey PRIMARY KEY (evento);


--
-- Name: bucal bucal_historial_unico; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.bucal
    ADD CONSTRAINT bucal_historial_unico UNIQUE (fk_id_historial);


--
-- Name: bucal bucal_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.bucal
    ADD CONSTRAINT bucal_pkey PRIMARY KEY (id_bucal);


--
-- Name: cie10 cie10_codigo_key; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.cie10
    ADD CONSTRAINT cie10_codigo_key UNIQUE (codigo);


--
-- Name: cie10 cie10_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.cie10
    ADD CONSTRAINT cie10_pkey PRIMARY KEY (id_cie10);


--
-- Name: consulta_psi con_psi_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_psi
    ADD CONSTRAINT con_psi_pkey PRIMARY KEY (id_cons_psi);


--
-- Name: consulta_m consulta_m_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_m
    ADD CONSTRAINT consulta_m_pkey PRIMARY KEY (id_con_m);


--
-- Name: consulta_o consulta_o_pkey1; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_o
    ADD CONSTRAINT consulta_o_pkey1 PRIMARY KEY (id_consulta_o);


--
-- Name: familiar familiar_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.familiar
    ADD CONSTRAINT familiar_pkey PRIMARY KEY (id_familiar);


--
-- Name: fisico fisico_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.fisico
    ADD CONSTRAINT fisico_pkey PRIMARY KEY (id_fisico);


--
-- Name: historial historial_codigo_key; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.historial
    ADD CONSTRAINT historial_codigo_key UNIQUE (codigo);


--
-- Name: historial_psi hpsicologia_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.historial_psi
    ADD CONSTRAINT hpsicologia_pkey PRIMARY KEY (id_psicologia);


--
-- Name: historial idHistorial; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.historial
    ADD CONSTRAINT "idHistorial" PRIMARY KEY (id_historial);


--
-- Name: odontograma odontograma_historial_par; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.odontograma
    ADD CONSTRAINT odontograma_historial_par UNIQUE (id_odonto, fk_id_historial);


--
-- Name: odontograma odontograma_pieza_unica; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.odontograma
    ADD CONSTRAINT odontograma_pieza_unica UNIQUE (fk_id_historial, diente);


--
-- Name: odontograma odontograma_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.odontograma
    ADD CONSTRAINT odontograma_pkey PRIMARY KEY (id_odonto);


--
-- Name: paciente paciente_ci_key; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.paciente
    ADD CONSTRAINT paciente_ci_key UNIQUE (ci);


--
-- Name: paciente paciente_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.paciente
    ADD CONSTRAINT paciente_pkey PRIMARY KEY (id_paciente);


--
-- Name: responsable responsable_historial_unico; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.responsable
    ADD CONSTRAINT responsable_historial_unico UNIQUE (fk_id_historial);


--
-- Name: responsable responsable_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.responsable
    ADD CONSTRAINT responsable_pkey PRIMARY KEY (id_responsable);


--
-- Name: schema_versions schema_versions_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.schema_versions
    ADD CONSTRAINT schema_versions_pkey PRIMARY KEY (version);


--
-- Name: consulta_signo_vital signo_historial_par; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_signo_vital
    ADD CONSTRAINT signo_historial_par UNIQUE (id_signo, fk_id_historial);


--
-- Name: consulta_signo_vital signo_vital_pkey; Type: CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_signo_vital
    ADD CONSTRAINT signo_vital_pkey PRIMARY KEY (id_signo);


--
-- Name: accesos accesos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.accesos
    ADD CONSTRAINT accesos_pkey PRIMARY KEY (id);


--
-- Name: configuracion_memo configuracion_memo_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.configuracion_memo
    ADD CONSTRAINT configuracion_memo_pkey PRIMARY KEY (id);


--
-- Name: destino destino_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.destino
    ADD CONSTRAINT destino_pkey PRIMARY KEY (id);


--
-- Name: documentacion documentacion_codigo_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documentacion
    ADD CONSTRAINT documentacion_codigo_unique UNIQUE (codigo);


--
-- Name: documentacion documentacion_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documentacion
    ADD CONSTRAINT documentacion_pkey PRIMARY KEY (id);


--
-- Name: domicilio domicilio_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.domicilio
    ADD CONSTRAINT domicilio_pkey PRIMARY KEY (id);


--
-- Name: emergencia emergencia_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.emergencia
    ADD CONSTRAINT emergencia_pkey PRIMARY KEY (id);


--
-- Name: equipo_vehiculo equipo_vehiculo_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.equipo_vehiculo
    ADD CONSTRAINT equipo_vehiculo_pkey PRIMARY KEY (id);


--
-- Name: formacion formacion_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.formacion
    ADD CONSTRAINT formacion_pkey PRIMARY KEY (id);


--
-- Name: grado grado_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.grado
    ADD CONSTRAINT grado_pkey PRIMARY KEY (id);


--
-- Name: grupo_familiar grupo_familiar_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.grupo_familiar
    ADD CONSTRAINT grupo_familiar_pkey PRIMARY KEY (id);


--
-- Name: idioma idioma_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.idioma
    ADD CONSTRAINT idioma_pkey PRIMARY KEY (id);


--
-- Name: instruccion instruccion_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.instruccion
    ADD CONSTRAINT instruccion_pkey PRIMARY KEY (id);


--
-- Name: jubilacion jubilacion_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jubilacion
    ADD CONSTRAINT jubilacion_pkey PRIMARY KEY (id);


--
-- Name: memorandum memorandum_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.memorandum
    ADD CONSTRAINT memorandum_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: personal_civil personal_civil_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_civil
    ADD CONSTRAINT personal_civil_pkey PRIMARY KEY (id);


--
-- Name: personal personal_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal
    ADD CONSTRAINT personal_pkey PRIMARY KEY (id);


--
-- Name: requisito requisito_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.requisito
    ADD CONSTRAINT requisito_pkey PRIMARY KEY (id);


--
-- Name: unidad unidad_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.unidad
    ADD CONSTRAINT unidad_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: bitacora_actor_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX bitacora_actor_idx ON medic.bitacora USING btree (((actor ->> 'cuenta'::text)), fecha DESC);


--
-- Name: bitacora_fecha_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX bitacora_fecha_idx ON medic.bitacora USING btree (fecha DESC, evento DESC);


--
-- Name: bitacora_historial_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX bitacora_historial_idx ON medic.bitacora USING btree (historial_referencia, fecha DESC);


--
-- Name: bitacora_tabla_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX bitacora_tabla_idx ON medic.bitacora USING btree (tabla, fecha DESC);


--
-- Name: consulta_m_historial_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX consulta_m_historial_idx ON medic.consulta_m USING btree (fk_id_historial);


--
-- Name: consulta_m_profesional_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX consulta_m_profesional_idx ON medic.consulta_m USING btree (fk_id_medico);


--
-- Name: consulta_o_historial_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX consulta_o_historial_idx ON medic.consulta_o USING btree (fk_id_historial);


--
-- Name: consulta_o_profesional_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX consulta_o_profesional_idx ON medic.consulta_o USING btree (fk_id_medico);


--
-- Name: consulta_psi_profesional_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX consulta_psi_profesional_idx ON medic.consulta_psi USING btree (fk_id_medico);


--
-- Name: fisico_fk_id_historial_key; Type: INDEX; Schema: medic; Owner: -
--

CREATE UNIQUE INDEX fisico_fk_id_historial_key ON medic.fisico USING btree (fk_id_historial);


--
-- Name: historial_anulado_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX historial_anulado_idx ON medic.historial USING btree (anulado_at) WHERE (anulado_at IS NOT NULL);


--
-- Name: historial_beneficiario_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX historial_beneficiario_idx ON medic.historial USING btree (beneficiario_id);


--
-- Name: historial_paciente_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX historial_paciente_idx ON medic.historial USING btree (paciente_id);


--
-- Name: historial_persona_unica; Type: INDEX; Schema: medic; Owner: -
--

CREATE UNIQUE INDEX historial_persona_unica ON medic.historial USING btree ((
CASE
    WHEN ((tipo)::text = ANY ((ARRAY['PARTICULAR'::character varying, 'ESTUDIANTE'::character varying])::text[])) THEN 'PACIENTE'::character varying
    ELSE tipo
END), fk_id_paciente);


--
-- Name: historial_personal_idx; Type: INDEX; Schema: medic; Owner: -
--

CREATE INDEX historial_personal_idx ON medic.historial USING btree (personal_id);


--
-- Name: paciente_ci_normalizado_unico; Type: INDEX; Schema: medic; Owner: -
--

CREATE UNIQUE INDEX paciente_ci_normalizado_unico ON medic.paciente USING btree (upper(btrim((ci)::text)));


--
-- Name: accesos_cuenta_id_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX accesos_cuenta_id_idx ON public.accesos USING btree (cuenta_id) WHERE (cuenta_id IS NOT NULL);


--
-- Name: accesos_cuenta_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX accesos_cuenta_idx ON public.accesos USING btree (cuenta_texto, fecha DESC);


--
-- Name: accesos_fecha_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX accesos_fecha_idx ON public.accesos USING btree (fecha DESC);


--
-- Name: accesos_ip_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX accesos_ip_idx ON public.accesos USING btree (ip, fecha DESC);


--
-- Name: destino_memorandum_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX destino_memorandum_idx ON public.destino USING btree (memorandum_id);


--
-- Name: formacion_memorandum_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX formacion_memorandum_idx ON public.formacion USING btree (memorandum_id);


--
-- Name: jubilacion_memorandum_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jubilacion_memorandum_idx ON public.jubilacion USING btree (memorandum_id);


--
-- Name: password_resets_email_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX password_resets_email_index ON public.password_resets USING btree (email);


--
-- Name: personal_ci_normalizado_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX personal_ci_normalizado_idx ON public.personal USING btree (upper(btrim((ci)::text)));


--
-- Name: users_correo_normalizado_unico; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX users_correo_normalizado_unico ON public.users USING btree (lower(btrim((email)::text)));


--
-- Name: users_personal_unico; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX users_personal_unico ON public.users USING btree (personal_id) WHERE (personal_id IS NOT NULL);


--
-- Name: bitacora bitacora_inmutable; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER bitacora_inmutable BEFORE INSERT OR DELETE OR UPDATE ON medic.bitacora FOR EACH ROW EXECUTE FUNCTION medic.proteger_bitacora();


--
-- Name: bitacora bitacora_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER bitacora_no_truncar BEFORE TRUNCATE ON medic.bitacora FOR EACH STATEMENT EXECUTE FUNCTION medic.proteger_bitacora();


--
-- Name: historial historial_persona_sync; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER historial_persona_sync BEFORE INSERT OR UPDATE ON medic.historial FOR EACH ROW EXECUTE FUNCTION medic.sync_historial_persona();


--
-- Name: antecedente trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.antecedente FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_antecedente');


--
-- Name: bucal trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.bucal FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_bucal');


--
-- Name: cie10 trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.cie10 FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_cie10');


--
-- Name: consulta_m trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.consulta_m FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_con_m');


--
-- Name: consulta_o trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.consulta_o FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_consulta_o');


--
-- Name: consulta_psi trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.consulta_psi FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_cons_psi');


--
-- Name: consulta_signo_vital trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.consulta_signo_vital FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_signo');


--
-- Name: familiar trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.familiar FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_familiar');


--
-- Name: fisico trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.fisico FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_fisico');


--
-- Name: historial trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.historial FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_historial');


--
-- Name: historial_psi trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.historial_psi FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_psicologia');


--
-- Name: odontograma trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.odontograma FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_odonto');


--
-- Name: paciente trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.paciente FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_paciente');


--
-- Name: responsable trazabilidad; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON medic.responsable FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id_responsable');


--
-- Name: antecedente trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.antecedente FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: bucal trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.bucal FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: cie10 trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.cie10 FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: consulta_m trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.consulta_m FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: consulta_o trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.consulta_o FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: consulta_psi trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.consulta_psi FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: consulta_signo_vital trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.consulta_signo_vital FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: familiar trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.familiar FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: fisico trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.fisico FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: historial trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.historial FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: historial_psi trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.historial_psi FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: odontograma trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.odontograma FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: paciente trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.paciente FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: responsable trazabilidad_no_truncar; Type: TRIGGER; Schema: medic; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON medic.responsable FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: personal personal_ci_no_nuevos_duplicados; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER personal_ci_no_nuevos_duplicados BEFORE INSERT OR UPDATE OF ci ON public.personal FOR EACH ROW EXECUTE FUNCTION public.prevenir_ci_personal_duplicado();


--
-- Name: destino trazabilidad; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON public.destino FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id');


--
-- Name: domicilio trazabilidad; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON public.domicilio FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id');


--
-- Name: emergencia trazabilidad; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON public.emergencia FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id');


--
-- Name: grupo_familiar trazabilidad; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON public.grupo_familiar FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id');


--
-- Name: personal trazabilidad; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON public.personal FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id');


--
-- Name: users trazabilidad; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad AFTER INSERT OR DELETE OR UPDATE ON public.users FOR EACH ROW EXECUTE FUNCTION medic.registrar_evento('id');


--
-- Name: destino trazabilidad_no_truncar; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON public.destino FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: domicilio trazabilidad_no_truncar; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON public.domicilio FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: emergencia trazabilidad_no_truncar; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON public.emergencia FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: grupo_familiar trazabilidad_no_truncar; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON public.grupo_familiar FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: personal trazabilidad_no_truncar; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON public.personal FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: users trazabilidad_no_truncar; Type: TRIGGER; Schema: public; Owner: -
--

CREATE TRIGGER trazabilidad_no_truncar BEFORE TRUNCATE ON public.users FOR EACH STATEMENT EXECUTE FUNCTION medic.prohibir_truncado_auditado();


--
-- Name: antecedente antecedente_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.antecedente
    ADD CONSTRAINT antecedente_fk FOREIGN KEY (fk_id_historial) REFERENCES medic.historial(id_historial);


--
-- Name: bucal bucal_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.bucal
    ADD CONSTRAINT bucal_fk FOREIGN KEY (fk_id_historial) REFERENCES medic.historial(id_historial);


--
-- Name: consulta_psi con_psi_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_psi
    ADD CONSTRAINT con_psi_fk FOREIGN KEY (fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT;


--
-- Name: consulta_psi con_psi_fk1; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_psi
    ADD CONSTRAINT con_psi_fk1 FOREIGN KEY (fk_id_cie10) REFERENCES medic.cie10(id_cie10) ON DELETE RESTRICT;


--
-- Name: consulta_m consulta_m_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_m
    ADD CONSTRAINT consulta_m_fk FOREIGN KEY (fk_id_consulta_sv) REFERENCES medic.consulta_signo_vital(id_signo);


--
-- Name: consulta_m consulta_m_fk1; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_m
    ADD CONSTRAINT consulta_m_fk1 FOREIGN KEY (fk_id_cie10) REFERENCES medic.cie10(id_cie10);


--
-- Name: consulta_m consulta_m_historial_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_m
    ADD CONSTRAINT consulta_m_historial_fk FOREIGN KEY (fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT;


--
-- Name: consulta_m consulta_m_profesional_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_m
    ADD CONSTRAINT consulta_m_profesional_fk FOREIGN KEY (fk_id_medico) REFERENCES public.personal(id) ON DELETE RESTRICT;


--
-- Name: consulta_m consulta_m_signo_historial_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_m
    ADD CONSTRAINT consulta_m_signo_historial_fk FOREIGN KEY (fk_id_consulta_sv, fk_id_historial) REFERENCES medic.consulta_signo_vital(id_signo, fk_id_historial) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: consulta_o consulta_o_diente_historial_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_o
    ADD CONSTRAINT consulta_o_diente_historial_fk FOREIGN KEY (fk_id_odontograma, fk_id_historial) REFERENCES medic.odontograma(id_odonto, fk_id_historial) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: consulta_o consulta_o_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_o
    ADD CONSTRAINT consulta_o_fk FOREIGN KEY (fk_id_odontograma) REFERENCES medic.odontograma(id_odonto);


--
-- Name: consulta_o consulta_o_fk1; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_o
    ADD CONSTRAINT consulta_o_fk1 FOREIGN KEY (fk_id_cie10) REFERENCES medic.cie10(id_cie10);


--
-- Name: consulta_o consulta_o_fk2; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_o
    ADD CONSTRAINT consulta_o_fk2 FOREIGN KEY (fk_id_consulta_sv) REFERENCES medic.consulta_signo_vital(id_signo);


--
-- Name: consulta_o consulta_o_historial_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_o
    ADD CONSTRAINT consulta_o_historial_fk FOREIGN KEY (fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT;


--
-- Name: consulta_o consulta_o_profesional_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_o
    ADD CONSTRAINT consulta_o_profesional_fk FOREIGN KEY (fk_id_medico) REFERENCES public.personal(id) ON DELETE RESTRICT;


--
-- Name: consulta_o consulta_o_signo_historial_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_o
    ADD CONSTRAINT consulta_o_signo_historial_fk FOREIGN KEY (fk_id_consulta_sv, fk_id_historial) REFERENCES medic.consulta_signo_vital(id_signo, fk_id_historial) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: consulta_psi consulta_psi_profesional_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_psi
    ADD CONSTRAINT consulta_psi_profesional_fk FOREIGN KEY (fk_id_medico) REFERENCES public.personal(id) ON DELETE RESTRICT;


--
-- Name: consulta_signo_vital consulta_signo_vital_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.consulta_signo_vital
    ADD CONSTRAINT consulta_signo_vital_fk FOREIGN KEY (fk_id_historial) REFERENCES medic.historial(id_historial);


--
-- Name: familiar familiar_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.familiar
    ADD CONSTRAINT familiar_fk FOREIGN KEY (fk_id_paciente) REFERENCES medic.paciente(id_paciente) ON DELETE RESTRICT;


--
-- Name: fisico fisico_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.fisico
    ADD CONSTRAINT fisico_fk FOREIGN KEY (fk_id_historial) REFERENCES medic.historial(id_historial);


--
-- Name: historial historial_anulado_por_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.historial
    ADD CONSTRAINT historial_anulado_por_fk FOREIGN KEY (anulado_por) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE SET NULL;


--
-- Name: historial historial_beneficiario_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.historial
    ADD CONSTRAINT historial_beneficiario_fk FOREIGN KEY (beneficiario_id) REFERENCES public.grupo_familiar(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: historial historial_paciente_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.historial
    ADD CONSTRAINT historial_paciente_fk FOREIGN KEY (paciente_id) REFERENCES medic.paciente(id_paciente) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: historial historial_personal_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.historial
    ADD CONSTRAINT historial_personal_fk FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: historial_psi hpsicologia_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.historial_psi
    ADD CONSTRAINT hpsicologia_fk FOREIGN KEY (fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT;


--
-- Name: odontograma odontograma_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.odontograma
    ADD CONSTRAINT odontograma_fk FOREIGN KEY (fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT;


--
-- Name: responsable responsable_fk; Type: FK CONSTRAINT; Schema: medic; Owner: -
--

ALTER TABLE ONLY medic.responsable
    ADD CONSTRAINT responsable_fk FOREIGN KEY (fk_id_historial) REFERENCES medic.historial(id_historial) ON DELETE RESTRICT;


--
-- Name: accesos accesos_cuenta_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.accesos
    ADD CONSTRAINT accesos_cuenta_fk FOREIGN KEY (cuenta_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE SET NULL;


--
-- Name: destino destino_memorandum_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.destino
    ADD CONSTRAINT destino_memorandum_fk FOREIGN KEY (memorandum_id) REFERENCES public.memorandum(id) ON DELETE RESTRICT;


--
-- Name: destino destino_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.destino
    ADD CONSTRAINT destino_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: documentacion documentacion_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documentacion
    ADD CONSTRAINT documentacion_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: domicilio domicilio_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.domicilio
    ADD CONSTRAINT domicilio_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: emergencia emergencia_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.emergencia
    ADD CONSTRAINT emergencia_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: equipo_vehiculo equipo_vehiculo_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.equipo_vehiculo
    ADD CONSTRAINT equipo_vehiculo_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: formacion formacion_memorandum_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.formacion
    ADD CONSTRAINT formacion_memorandum_fk FOREIGN KEY (memorandum_id) REFERENCES public.memorandum(id) ON DELETE RESTRICT;


--
-- Name: formacion formacion_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.formacion
    ADD CONSTRAINT formacion_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: grupo_familiar grupo_familiar_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.grupo_familiar
    ADD CONSTRAINT grupo_familiar_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: idioma idioma_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.idioma
    ADD CONSTRAINT idioma_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: instruccion instruccion_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.instruccion
    ADD CONSTRAINT instruccion_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: jubilacion jubilacion_memorandum_fk; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jubilacion
    ADD CONSTRAINT jubilacion_memorandum_fk FOREIGN KEY (memorandum_id) REFERENCES public.memorandum(id) ON DELETE RESTRICT;


--
-- Name: jubilacion jubilacion_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jubilacion
    ADD CONSTRAINT jubilacion_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: memorandum memorandum_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.memorandum
    ADD CONSTRAINT memorandum_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: personal_civil personal_civil_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_civil
    ADD CONSTRAINT personal_civil_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: requisito requisito_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.requisito
    ADD CONSTRAINT requisito_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE CASCADE;


--
-- Name: users users_personal_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_personal_id_foreign FOREIGN KEY (personal_id) REFERENCES public.personal(id) ON DELETE RESTRICT;


--
-- PostgreSQL database dump complete
--

\unrestrict POLI_SALUD_BASELINE_20261022
