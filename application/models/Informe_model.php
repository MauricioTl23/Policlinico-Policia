<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class informe_model extends CI_Model {

    public function informePsi($fec)
    {

        $lugar=$this->session->userdata('unidad');
        $query1="SELECT grado,nombre,apellido_paterno,apellido_materno,
        date_part('year',age( (fecha_nacimiento))) as edad,genero,
        psi.fecha,cie.codigo,actividad,nivel_int,tipo,
        (select concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno)
        from public.personal p1 where p1.id=psi.fk_id_medico ) as medico

       FROM medic.consulta_psi psi,medic.cie10 cie, medic.historial h, public.personal p
       where EXTRACT(MONTH FROM psi.fecha)= EXTRACT(MONTH FROM CAST(? AS timestamp)) and EXTRACT(year FROM psi.fecha)=EXTRACT (year FROM CAST(? AS timestamp))
       and psi.fk_id_cie10=cie.id_cie10
       and psi.fk_id_historial=h.id_historial
   and p.id=h.fk_id_paciente
   and psi.lugar=?
   AND h.tipo='ASEGURADO'
union
        select '' as grado,nombre,apellido_paterno,apellido_materno,
        date_part('year',age( (fecha_nacimiento))) as edad,genero,
        psi.fecha,cie.codigo,actividad,nivel_int,tipo,
        (select concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno)
        from public.personal p1 where p1.id=psi.fk_id_medico ) as medico
       FROM medic.consulta_psi psi,medic.cie10 cie, medic.historial h, public.grupo_familiar p
       where EXTRACT(MONTH FROM psi.fecha)= EXTRACT(MONTH FROM CAST(? AS timestamp)) and EXTRACT(year FROM psi.fecha)=EXTRACT (year FROM CAST(? AS timestamp))
       and psi.fk_id_cie10=cie.id_cie10
       and psi.fk_id_historial=h.id_historial
   and p.id=h.fk_id_paciente
   and psi.lugar=?

   AND h.tipo='BENEFICIARIO'
   union
            select '' as grado,nombre,apellido_paterno,apellido_materno,
            date_part('year',age( fecha_nacimiento)) as edad,genero,
        psi.fecha,cie.codigo,actividad,nivel_int,tipo,
        (select concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno)
        from public.personal p1 where p1.id=psi.fk_id_medico ) as medico
       FROM medic.consulta_psi psi,medic.cie10 cie, medic.historial h, medic.paciente p
       where EXTRACT(MONTH FROM psi.fecha)= EXTRACT(MONTH FROM CAST(? AS timestamp)) and EXTRACT(year FROM psi.fecha)=EXTRACT (year FROM CAST(? AS timestamp))
       and psi.fk_id_cie10=cie.id_cie10
       and psi.fk_id_historial=h.id_historial
   and p.id_paciente=h.fk_id_paciente
   AND h.tipo='PARTICULAR'
     order by fecha desc
        ";
        $res=$this->db->query($query1,array($fec,$fec,$lugar,$fec,$fec,$lugar,$fec,$fec));
        return $res->result_array();
    }


    public function informeMed($fec1,$tip)
    {
        $lugar=$this->session->userdata('unidad');
        $query1="SELECT grado,ci,nombre,apellido_paterno,apellido_materno,
        date_part('year',age( (fecha_nacimiento))) as edad,(date(now()):: date-fecha_nacimiento::date)/7 as semanas,genero,

        sv.fecha,cie.codigo,resumen,h.tipo,(select concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno)
        from public.personal p1 where p1.id=m.fk_id_medico ) as medico,
        (select unidad from public.destino d where d.personal_id=p.id
         and d.fecha=(select max(d2.fecha) from public.destino d2 where d2.personal_id=p.id)) as unidad
       FROM medic.consulta_m m,medic.consulta_signo_vital sv,medic.cie10 cie, medic.historial h, public.personal p
       where date(sv.fecha)=?
       and m.fk_id_cie10=cie.id_cie10
       and sv.id_signo=m.fk_id_consulta_sv
       and m.fk_id_historial=h.id_historial
        and p.id=h.fk_id_paciente
        and m.lugar=?
        AND h.tipo='ASEGURADO' and m.tipo=?
        union
        select '' as grado,ci,nombre,apellido_paterno,apellido_materno,
        date_part('year',age( (fecha_nacimiento))) as edad,(date(now()):: date-fecha_nacimiento::date)/7 as semanas,genero,
        sv.fecha,cie.codigo,resumen,h.tipo,(select concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno)
        from public.personal p1 where p1.id=m.fk_id_medico ) as medico
        ,'' as unidad
       FROM medic.consulta_m m,medic.consulta_signo_vital sv,medic.cie10 cie, medic.historial h, public.grupo_familiar p
       where date(sv.fecha)=?
       and m.fk_id_cie10=cie.id_cie10
       and sv.id_signo=m.fk_id_consulta_sv
       and m.fk_id_historial=h.id_historial
        and p.id=h.fk_id_paciente
        and m.lugar=?
        AND h.tipo='BENEFICIARIO' and m.tipo=?
        union
            select '' as grado,ci,nombre,apellido_paterno,apellido_materno,
            date_part('year',age( fecha_nacimiento)) as edad,(date(now()):: date-fecha_nacimiento::date)/7 as semanas,genero,
            sv.fecha,cie.codigo,resumen,h.tipo,(select concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno)
        from public.personal p1 where p1.id=m.fk_id_medico ) as medico,'' as unidad
       FROM medic.consulta_m m,medic.consulta_signo_vital sv,medic.cie10 cie, medic.historial h, medic.paciente p
       where date(sv.fecha)=?
       and m.fk_id_cie10=cie.id_cie10
       and sv.id_signo=m.fk_id_consulta_sv
       and m.fk_id_historial=h.id_historial
        and p.id_paciente=h.fk_id_paciente
        and m.lugar=?
        AND h.tipo='PARTICULAR' and m.tipo=?
     order by fecha desc
        ";
        $res=$this->db->query($query1,array($fec1,$lugar,$tip,$fec1,$lugar,$tip,$fec1,$lugar,$tip));
        return $res->result_array();
    }

    public function informeEst($fec,$esbapol)
    {
        $lugar=$this->session->userdata('unidad');
        $query1="SELECT ci,nombre,apellido_paterno,apellido_materno,
            date_part('year',age( fecha_nacimiento)) as edad,genero,
            h.fecha as fecreacion,
            sv.fecha,cie.codigo,objetivo,resumen,h.tipo,(select concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno)
        from public.personal p1 where p1.id=m.fk_id_medico ) as medico
       FROM medic.consulta_m m,medic.consulta_signo_vital sv,medic.cie10 cie, medic.historial h, medic.paciente p
       where EXTRACT(MONTH FROM sv.fecha)= EXTRACT(MONTH FROM CAST(? AS timestamp)) and EXTRACT(year FROM sv.fecha)=EXTRACT (year FROM CAST(? AS timestamp))
       and m.fk_id_cie10=cie.id_cie10
       and sv.id_signo=m.fk_id_consulta_sv
       and m.fk_id_historial=h.id_historial
        and p.id_paciente=h.fk_id_paciente
        and p.lugar=?
        and m.lugar=?
        AND h.tipo='ESTUDIANTE' and m.tipo='MEDICINA GENERAL'
         order by fecha desc
        ";
        $res=$this->db->query($query1,array($fec,$fec,$esbapol,$lugar));


        return ($res->result_array());
    }



    public function informeOdn($fec1)
    {

        $query1="SELECT grado,ci,nombre,apellido_paterno,apellido_materno,
        date_part('year',age( (fecha_nacimiento))) as edad,genero,

        sv.fecha,d.diente,cie.codigo,resumen_t,h.tipo,(select concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno)
        from public.personal p1 where p1.id=o.fk_id_medico ) as medico
        FROM medic.consulta_o o,medic.consulta_signo_vital sv,medic.cie10 cie, medic.historial h, public.personal p,medic.odontograma d
        where date(sv.fecha)=?
        and o.fk_id_cie10=cie.id_cie10
        and sv.id_signo=o.fk_id_consulta_sv
        and o.fk_id_historial=h.id_historial
        and o.fk_id_odontograma=d.id_odonto
        and p.id=h.fk_id_paciente
        AND h.tipo='ASEGURADO'
        union

        select '' as grado,ci,nombre,apellido_paterno,apellido_materno,
        date_part('year',age( (fecha_nacimiento))) as edad,genero,
        sv.fecha,d.diente,cie.codigo,resumen_t,h.tipo,(select concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno)
        from public.personal p1 where p1.id=o.fk_id_medico ) as medico

       FROM medic.consulta_o o,medic.consulta_signo_vital sv,medic.cie10 cie, medic.historial h, public.grupo_familiar p,medic.odontograma d
       where date(sv.fecha)=?
       and o.fk_id_cie10=cie.id_cie10
        and sv.id_signo=o.fk_id_consulta_sv
       and o.fk_id_historial=h.id_historial
       and o.fk_id_odontograma=d.id_odonto
        and p.id=h.fk_id_paciente
        AND h.tipo='BENEFICIARIO'
        union
            select '' as grado,ci,nombre,apellido_paterno,apellido_materno,
            date_part('year',age( fecha_nacimiento)) as edad,genero,
            sv.fecha,d.diente,cie.codigo,resumen_t,h.tipo,(select concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno)
        from public.personal p1 where p1.id=o.fk_id_medico ) as medico
       FROM medic.consulta_o o,medic.consulta_signo_vital sv,medic.cie10 cie, medic.historial h, medic.paciente p,medic.odontograma d
       where date(sv.fecha)=?
       and o.fk_id_cie10=cie.id_cie10
        and sv.id_signo=o.fk_id_consulta_sv
       and o.fk_id_historial=h.id_historial
       and o.fk_id_odontograma=d.id_odonto
   and p.id_paciente=h.fk_id_paciente
   AND h.tipo='PARTICULAR'
     order by fecha desc
        ";
        $res=$this->db->query($query1,array($fec1,$fec1,$fec1));
        return $res->result_array();
    }

}
