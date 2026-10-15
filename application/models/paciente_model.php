<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class paciente_model extends CI_Model {

	public function infoPac(){
		$idh=$this->session->userdata('historial')[0];
		$htipo=$this->session->userdata('historial')[1];
		$idpac=$this->session->userdata('historial')[2];
		if($htipo=='PARTICULAR' || $htipo=='ESTUDIANTE')
		{
			$query="SELECT h.codigo,date(fecha) as fecha ,h.tipo,p.ci,p.nombre,p.apellido_paterno,
			p.apellido_materno,p.genero,p.estado_civil,p.lugar_nacimiento,p.fecha_nacimiento,
			p.telefono,p.celular,p.direccion,p.profesion,p.grupo_sanguineo,p.lugar,'' as grado
			,age(p.fecha_nacimiento) as edad
			FROM medic.historial h,medic.paciente p
			where h.fk_id_paciente = p.id_paciente and h.tipo='$htipo'
			and p.id_paciente=$idpac";
			$paciente=$this->db->query($query);
			return $paciente->result_array()[0];

		}
		elseif($htipo=='ASEGURADO')
		{
			$query="SELECT h.codigo,date(fecha) as fecha,h.tipo,p.id,apellido_paterno,
			 apellido_materno,
  			 nombre,
  			 genero,
  			 grado,
  			 lugar_nacimiento,
  			 fecha_nacimiento,
  		     ci,
  			 estado_civil,
  			 profesion,
  			 telefono,
  			 celular,
  			 grupo_sanguineo,
			   'INTERNO' as lugar,
			   direccion,age(fecha_nacimiento) as edad
			FROM medic.historial h, public.personal p, domicilio d
			where h.fk_id_paciente = p.id and p.id=d.personal_id and h.tipo='$htipo'
			and p.id=$idpac";
						$paciente=$this->db->query($query);
			return $paciente->result_array()[0];
		}
		elseif($htipo=='BENEFICIARIO')
		{
			$query="SELECT h.codigo,date(fecha) as fecha,h.tipo,
			   p.id,apellido_paterno,
			  apellido_materno,
			  nombre,
			  genero,
			  '' as grado,
			  lugar_nacimiento,
			  fecha_nacimiento,
			  ci,
			  genero as estado_civil,
			  ocupacion as profesion,
			  telefono,
			  '0' as celular,
			  grupo_sanguineo,
			   'INTERNO' as lugar,
			  direccion ,age(fecha_nacimiento) as edad
			  FROM medic.historial h, public.grupo_familiar p
			where h.fk_id_paciente = p.id and h.tipo='$htipo'
			and p.id=$idpac";
				$paciente=$this->db->query($query);
			return $paciente->result_array()[0];
		}
		else
			return '';
	}
	public function storeAsegurado($id)
	{
		$this->db->where('id',$id);
		$asegurado = $this->db->get('personal');
		$persona=$asegurado->row_array();
        $apaterno=mb_strtoupper($persona['apellido_paterno'] ?: $persona['nombre'],'UTF-8');

		$historial=['tipo'=>'ASEGURADO',
					'fk_id_paciente'=>$id];
					$query="INSERT INTO medic.historial (codigo,fecha,tipo,fk_id_paciente)
					values ((SELECT case count(*) when 0 then concat(substr(?,1,1),'1')
					else (SELECT concat(substr(codigo,1,1),max((substr(codigo,2,18))::integer +1))
						  from medic.historial
						  where substr(codigo,1,1)=substr(?,1,1) and codigo=(
							  select max(h1.codigo) from medic.historial h1
							   where substr(h1.codigo,1,1)=substr(?,1,1)) group by codigo)
					end
					 from medic.historial h
		where substr(h.codigo,1,1)=substr(?,1,1)),current_timestamp,'ASEGURADO',?)";
        $this->db->query($query,array($apaterno,$apaterno,$apaterno,$apaterno,$id));
		$idh=$this->db->insert_id();
		$this->creardatos($idh);
		return true;

	}

	public function storeBeneficiario($id)
	{
		$this->db->where('id',$id);
		$benef = $this->db->get('grupo_familiar');
		$persona=$benef->row_array();
        $apaterno=mb_strtoupper($persona['apellido_paterno'] ?: $persona['nombre'],'UTF-8');

		$historial=['tipo'=>'BENEFICIARIO',
					'fk_id_paciente'=>$id];
		$query="INSERT INTO medic.historial (codigo,fecha,tipo,fk_id_paciente)
		values ((SELECT case count(*)
		when 0 then concat(substr(?,1,1),'1')
		else (SELECT concat(substr(codigo,1,1),max((substr(codigo,2,18))::integer +1))
	          from medic.historial
			  where substr(codigo,1,1)=substr(?,1,1) and codigo=(
				  select max(h1.codigo) from medic.historial h1
				   where substr(h1.codigo,1,1)=substr(?,1,1)) group by codigo)
        end
		from medic.historial h where substr(h.codigo,1,1)=substr(?,1,1)),current_timestamp,'BENEFICIARIO',?)";
        $this->db->query($query,array($apaterno,$apaterno,$apaterno,$apaterno,$id));
		$idh=$this->db->insert_id();
		$this->creardatos($idh);
		$res=['fk_id_historial'=>$idh];
		$this->db->insert("medic.responsable",$res);
		return true;
	}

	public function storeParticular()
	{
		$apaterno=mb_strtoupper($this->input->post('paterno') ?: $this->input->post('nombre'),'UTF-8');
		$tipo=strtoupper($this->input->post('tipo'));
        $this->db->trans_begin();
        $this->db->query('LOCK TABLE medic.paciente,medic.historial IN SHARE ROW EXCLUSIVE MODE');
        if ($this->db->query('SELECT 1 FROM medic.paciente WHERE upper(trim(ci))=?',array($this->input->post('ci')))->num_rows()) { $this->db->trans_rollback();return false; }

		$particular= [
			'ci'=> strtoupper($this->input->post('ci')),
			'nombre'=>$this->input->post('nombre'),
			'apellido_paterno'=> $this->input->post('paterno'),
			'apellido_materno'=>$this->input->post('materno'),
			'genero'=>strtoupper($this->input->post('genero')),
			'estado_civil'=> strtoupper($this->input->post('civil')),
			'fecha_nacimiento'=>$this->input->post('fechanac'),
			'lugar_nacimiento'=>strtoupper($this->input->post('lugarnac')),
			'profesion'=>strtoupper($this->input->post('profesion')),
			'telefono'=>$this->input->post('telefono'),
			'celular'=>$this->input->post('celular'),
			'direccion'=> strtoupper($this->input->post('direc')),
			'lugar'=>strtoupper($this->input->post('lugar')),
			'grupo_sanguineo'=>strtoupper($this->input->post('sangre'))
        ];
		if($this->db->insert("medic.paciente",$particular))
		{$id=$this->db->insert_id();

		$query="INSERT INTO medic.historial (codigo,fecha,tipo,fk_id_paciente)
		values ((SELECT case count(*) when 0 then concat(substr(?,1,1),'1')
		else (SELECT concat(substr(codigo,1,1),max((substr(codigo,2,18))::integer +1))
	          from medic.historial
			  where substr(codigo,1,1)=substr(?,1,1) and codigo=(
				  select max(h1.codigo) from medic.historial h1
				   where substr(h1.codigo,1,1)=substr(?,1,1)) group by codigo)
        end
 		from medic.historial h
		where substr(h.codigo,1,1)=substr(?,1,1)),current_timestamp,?,?)";
        $this->db->query($query,array($apaterno,$apaterno,$apaterno,$apaterno,$tipo,$id));
		$idh=$this->db->insert_id();
		$this->creardatos($idh);
		$res=['fk_id_historial'=>$idh];
		$this->db->insert("medic.responsable",$res);
        if (!$this->db->trans_status()) { $this->db->trans_rollback();return false; }
        $this->db->trans_commit();return true;
		} else
        { $this->db->trans_rollback();return false; }
	}

	public function updateParticular()
	{

		$id=$this->input->post('idpac');
		$idh=$this->session->userdata('historial')[0];
		$particular= [
			'nombre'=>$this->input->post('nombre'),
			'apellido_materno'=>$this->input->post('materno'),
			'genero'=>strtoupper($this->input->post('genero')),
			'estado_civil'=> strtoupper($this->input->post('civil')),
			'fecha_nacimiento'=>$this->input->post('fechanac'),
			'lugar_nacimiento'=>strtoupper($this->input->post('lugarnac')),
			'profesion'=>strtoupper($this->input->post('profesion')),
			'telefono'=>$this->input->post('telefono'),
			'celular'=>$this->input->post('celular'),
			'direccion'=> strtoupper($this->input->post('direc')),
			'lugar'=>strtoupper($this->input->post('lugar')),
			'grupo_sanguineo'=>strtoupper($this->input->post('sangre'))
		];

		$hist=['tipo'=>strtoupper($this->input->post('tipo'))];
		$this->db->where('id_historial',$idh);
		$this->db->update("medic.historial",$hist);

		$this->db->where('id_paciente',$id);
		return $this->db->update("medic.paciente",$particular);
	}


public function creardatos($idh){
	$antecen=['fk_id_historial'=>"$idh"];
	$this->db->insert("medic.antecedente",$antecen);

	$bucal=['fk_id_historial'=>$idh];
	$this->db->insert("medic.bucal",$bucal);

	$fisico=['fk_id_historial'=>$idh];
	$this->db->insert("medic.fisico",$fisico);
	$od18=[ 'diente'=>'18',
			'detalle'=>'TERCER MOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od17=[ 'diente'=>'17',
			'detalle'=>'SEGUNDO MOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od16=[ 'diente'=>'16',
			'detalle'=>'PRIMER MOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od15=[ 'diente'=>'15',
			'detalle'=>'SEGUNDO PREMOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od14=[ 'diente'=>'14',
			'detalle'=>'PRIMER PREMOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od13=[ 'diente'=>'13',
			'detalle'=>'CANINO SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od12=[ 'diente'=>'12',
			'detalle'=>'INCISIVO LATERAL SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od11=[ 'diente'=>'11',
			'detalle'=>'INCISIVO CENTRAL SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];

	$od21=[ 'diente'=>'21',
			'detalle'=>'INCISIVO SUPERIOR IZQUIERDO',
			'fk_id_historial'=>$idh];
	$od22=[ 'diente'=>'22',
			'detalle'=>'INCISIVO LATERAL SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od23=[ 'diente'=>'23',
			'detalle'=>'CANINO SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od24=[ 'diente'=>'24',
			'detalle'=>'PRIMER PREMOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od25=[ 'diente'=>'25',
			'detalle'=>'SEGUNDO PREMOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od26=[ 'diente'=>'26',
			'detalle'=>'PRIMER MOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od27=[ 'diente'=>'27',
			'detalle'=>'SEGUNDO MOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od28=[ 'diente'=>'28',
			'detalle'=>'TERCER MOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];

	$od48=[ 'diente'=>'48',
			'detalle'=>'TERCER MOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od47=[ 'diente'=>'47',
			'detalle'=>'SEGUNDO MOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od46=[ 'diente'=>'46',
			'detalle'=>'PRIMER MOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od45=[ 'diente'=>'45',
			'detalle'=>'SEGUNDO PREMOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od44=[ 'diente'=>'44',
			'detalle'=>'PRIMER PREMOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od43=[ 'diente'=>'43',
			'detalle'=>'CANINO INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od42=[ 'diente'=>'42',
			'detalle'=>'INCISIVO LATERAL INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od41=[ 'diente'=>'41',
			'detalle'=>'INCISIVO CENTRAL INFERIOR DERECHO',
			'fk_id_historial'=>$idh];

	$od31=[ 'diente'=>'31',
			'detalle'=>'INCISIVO CENTRAL INFERIOR IZQUIERDO',
			'fk_id_historial'=>$idh];
	$od32=[ 'diente'=>'32',
			'detalle'=>'INCISIVO LATERAL INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od33=[ 'diente'=>'33',
			'detalle'=>'CANINO INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od34=[ 'diente'=>'34',
			'detalle'=>'PRIMER PREMOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od35=[ 'diente'=>'35',
			'detalle'=>'SEGUNDO PREMOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od36=[ 'diente'=>'36',
			'detalle'=>'PRIMER MOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od37=[ 'diente'=>'37',
			'detalle'=>'SEGUNDO MOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od38=[ 'diente'=>'38',
			'detalle'=>'TERCER MOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];

	$od55=[ 'diente'=>'55',
			'detalle'=>'SEGUNDO PREMOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od54=[ 'diente'=>'54',
			'detalle'=>'PRIMER PREMOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od53=[ 'diente'=>'53',
			'detalle'=>'CANINO SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od52=[ 'diente'=>'52',
			'detalle'=>'INCISIVO LATERAL SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od51=[ 'diente'=>'51',
			'detalle'=>'INCISIVO CENTRAL SUPERIOR DERECHO',
			'fk_id_historial'=>$idh];

	$od61=[ 'diente'=>'61',
			'detalle'=>'INCISIVO CENTRAL SUPERIOR IZQUIERDO',
			'fk_id_historial'=>$idh];
	$od62=[ 'diente'=>'62',
			'detalle'=>'INCISIVO LATERAL SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od63=[ 'diente'=>'63',
			'detalle'=>'CANINO SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od64=[ 'diente'=>'64',
			'detalle'=>'PRIMER PREMOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od65=[ 'diente'=>'65',
			'detalle'=>'SEGUNDO PREMOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];

	$od85=[ 'diente'=>'85',
			'detalle'=>'SEGUNDO PREMOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od84=[ 'diente'=>'84',
			'detalle'=>'PRIMER PREMOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od83=[ 'diente'=>'83',
			'detalle'=>'CANINO INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od82=[ 'diente'=>'82',
			'detalle'=>'INCISIVO LATERAL INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od81=[ 'diente'=>'81',
			'detalle'=>'INCISIVO CENTRAL INFERIOR DERECHO',
			'fk_id_historial'=>$idh];

	$od71=[ 'diente'=>'71',
			'detalle'=>'INCISIVO CENTRAL INFERIOR IZQUIERDO',
			'fk_id_historial'=>$idh];
	$od72=[ 'diente'=>'72',
			'detalle'=>'INCISIVO LATERAL INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od73=[ 'diente'=>'73',
			'detalle'=>'CANINO INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od74=[ 'diente'=>'74',
			'detalle'=>'PRIMER PREMOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od75=[ 'diente'=>'75',
			'detalle'=>'SEGUNDO PREMOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];

	$this->db->insert("medic.odontograma",$od18);
	$this->db->insert("medic.odontograma",$od17);
	$this->db->insert("medic.odontograma",$od16);
	$this->db->insert("medic.odontograma",$od15);
	$this->db->insert("medic.odontograma",$od14);
	$this->db->insert("medic.odontograma",$od13);
	$this->db->insert("medic.odontograma",$od12);
	$this->db->insert("medic.odontograma",$od11);

	$this->db->insert("medic.odontograma",$od21);
	$this->db->insert("medic.odontograma",$od22);
	$this->db->insert("medic.odontograma",$od23);
	$this->db->insert("medic.odontograma",$od24);
	$this->db->insert("medic.odontograma",$od25);
	$this->db->insert("medic.odontograma",$od26);
	$this->db->insert("medic.odontograma",$od27);
	$this->db->insert("medic.odontograma",$od28);

	$this->db->insert("medic.odontograma",$od48);
	$this->db->insert("medic.odontograma",$od47);
	$this->db->insert("medic.odontograma",$od46);
	$this->db->insert("medic.odontograma",$od45);
	$this->db->insert("medic.odontograma",$od44);
	$this->db->insert("medic.odontograma",$od43);
	$this->db->insert("medic.odontograma",$od42);
	$this->db->insert("medic.odontograma",$od41);

	$this->db->insert("medic.odontograma",$od31);
	$this->db->insert("medic.odontograma",$od32);
	$this->db->insert("medic.odontograma",$od33);
	$this->db->insert("medic.odontograma",$od34);
	$this->db->insert("medic.odontograma",$od35);
	$this->db->insert("medic.odontograma",$od36);
	$this->db->insert("medic.odontograma",$od37);
	$this->db->insert("medic.odontograma",$od38);

	$this->db->insert("medic.odontograma",$od55);
	$this->db->insert("medic.odontograma",$od54);
	$this->db->insert("medic.odontograma",$od53);
	$this->db->insert("medic.odontograma",$od52);
	$this->db->insert("medic.odontograma",$od51);

	$this->db->insert("medic.odontograma",$od61);
	$this->db->insert("medic.odontograma",$od62);
	$this->db->insert("medic.odontograma",$od63);
	$this->db->insert("medic.odontograma",$od64);
	$this->db->insert("medic.odontograma",$od65);

	$this->db->insert("medic.odontograma",$od85);
	$this->db->insert("medic.odontograma",$od84);
	$this->db->insert("medic.odontograma",$od83);
	$this->db->insert("medic.odontograma",$od82);
	$this->db->insert("medic.odontograma",$od81);

	$this->db->insert("medic.odontograma",$od71);
	$this->db->insert("medic.odontograma",$od72);
	$this->db->insert("medic.odontograma",$od73);
	$this->db->insert("medic.odontograma",$od74);
	$this->db->insert("medic.odontograma",$od75);

	return true;
}

}

