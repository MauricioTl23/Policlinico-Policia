#!/usr/bin/env python3
"""No live data writes: authenticated-stream, media, retention and failure regression."""
from pathlib import Path
import importlib.util,io,json,os,sys,tarfile,tempfile,time,unittest
from unittest.mock import patch
ROOT=Path(__file__).resolve().parent.parent
spec=importlib.util.spec_from_file_location('poli_backup',ROOT/'scripts/backup.py');b=importlib.util.module_from_spec(spec);spec.loader.exec_module(b)
class BackupTests(unittest.TestCase):
 def setUp(self):
  self.temp=tempfile.TemporaryDirectory();self.root=Path(self.temp.name);self.work=self.root/'backup-work';self.work.mkdir();self.local=self.root/'copies';self.local.mkdir();self.usb=self.root/'usb';self.usb.mkdir();self.key=self.root/'key';self.key.write_bytes(os.urandom(32));self.key.chmod(0o600)
  self.c={'php':'/opt/homebrew/opt/php@8.3/bin/php' if os.name!='nt' else 'php','key_file':str(self.key),'local_dir':str(self.local),'local_days':30,'usb_days':90,'minimum_copies':1,'interval_hours':4,'usb':None}
  self.patches=[patch.object(b,'LOCAL',self.root),patch.object(b,'STATE',self.root/'state.json'),patch.object(b,'CONFIG',self.root/'config.json')]
  for p in self.patches:p.start()
 def tearDown(self):
  for p in reversed(self.patches):p.stop()
  self.temp.cleanup()
 def encrypt(self,data=b'datos clinicos \x00 con tildes y comillas'):
  src=self.root/'plain';src.write_bytes(data);out=self.root/'cipher';b.crypto(self.c,'encrypt',src,out);return out
 def reject(self,cipher,c=None):
  output=self.root/'rejected'
  with self.assertRaises(b.BackupError):b.crypto(c or self.c,'decrypt',cipher,output)
  self.assertFalse(output.exists())
 def test_exclusive_lock(self):
  with b.backup_lock(self.root/'lock'):
   with self.assertRaises(b.BackupBusy):
    with b.backup_lock(self.root/'lock'):pass
 def test_lock_reusable_after_release(self):
  with b.backup_lock(self.root/'lock'):pass
  with b.backup_lock(self.root/'lock'):pass
 def test_process_alive(self):self.assertTrue(b.process_alive(os.getpid()));self.assertFalse(b.process_alive(-1))
 def test_scheduled_backup_does_not_touch_usb(self):
  b.private_json(b.STATE,{'local':{'created_at':b.now()},'usb_error':'USB pendiente de configurar.'})
  with patch.object(b,'copy_usb',side_effect=AssertionError('El proceso automático no debe acceder al USB')):
   result=b.run(self.c,{},if_due=True)
  self.assertEqual(result['external_mode'],'manual');self.assertNotIn('usb_error',result)
 def test_roundtrip_binary(self):
  data=os.urandom(10000);cipher=self.encrypt(data);out=self.root/'result';b.crypto(self.c,'decrypt',cipher,out);self.assertEqual(out.read_bytes(),data)
 def test_roundtrip_empty(self):
  cipher=self.encrypt(b'');out=self.root/'result';b.crypto(self.c,'decrypt',cipher,out);self.assertEqual(out.read_bytes(),b'')
 def test_stream_multiple_blocks(self):
  data=os.urandom(3*1048576+13);cipher=self.encrypt(data);out=self.root/'result';b.crypto(self.c,'decrypt',cipher,out);self.assertEqual(b.sha(out),b.sha(self.root/'plain'))
 def test_missing_master_key_not_regenerated(self):
  c=dict(self.c,key_id=b.sha(self.key));b.private_json(b.CONFIG,c);self.key.unlink()
  with self.assertRaises(b.BackupError):b.config()
  self.assertFalse(self.key.exists())
 def test_changed_master_key_rejected(self):
  c=dict(self.c,key_id=b.sha(self.key));b.private_json(b.CONFIG,c);self.key.write_bytes(os.urandom(32))
  with self.assertRaises(b.BackupError):b.config()
 def test_wrong_key(self):
  cipher=self.encrypt();key=self.root/'wrong';key.write_bytes(os.urandom(32));self.reject(cipher,dict(self.c,key_file=str(key)))
 def test_tampered_cipher(self):
  p=self.encrypt();x=bytearray(p.read_bytes());x[45]^=1;p.write_bytes(x);self.reject(p)
 def test_tampered_header(self):
  p=self.encrypt();x=bytearray(p.read_bytes());x[10]^=1;p.write_bytes(x);self.reject(p)
 def test_truncated(self):
  p=self.encrypt();p.write_bytes(p.read_bytes()[:-3]);self.reject(p)
 def test_missing_final(self):
  p=self.encrypt();p.write_bytes(p.read_bytes()[:-21]);self.reject(p)
 def test_appended_data(self):
  p=self.encrypt();p.write_bytes(p.read_bytes()+b'append');self.reject(p)
 def test_invalid_magic(self):
  p=self.encrypt();x=bytearray(p.read_bytes());x[0]=0;p.write_bytes(x);self.reject(p)
 def test_missing_key(self):
  p=self.encrypt();self.key.unlink();self.reject(p)
 def test_output_not_overwritten(self):
  p=self.encrypt();out=self.root/'existing';out.write_bytes(b'important')
  with self.assertRaises(b.BackupError):b.crypto(self.c,'decrypt',p,out)
  self.assertEqual(out.read_bytes(),b'important')
 def pack(self,names):
  archive=self.root/'package'
  with tarfile.open(archive,'w') as tar:
   for name in names:
    data=b'{}';info=tarfile.TarInfo(name);info.size=len(data);tar.addfile(info,io.BytesIO(data))
  return archive
 def test_archive_traversal_rejected(self):
  with self.assertRaises(b.BackupError):b.safe_unpack(self.pack(['database.dump','manifest.json','../escape']),self.root)
 def test_archive_duplicate_rejected(self):
  with self.assertRaises(b.BackupError):b.safe_unpack(self.pack(['database.dump','manifest.json','manifest.json']),self.root)
 def test_archive_required_files(self):
  with self.assertRaises(b.BackupError):b.safe_unpack(self.pack(['manifest.json']),self.root)
 def test_archive_unknown_file(self):
  with self.assertRaises(b.BackupError):b.safe_unpack(self.pack(['database.dump','manifest.json','other']),self.root)
 def test_archive_symlink_rejected(self):
  p=self.pack(['database.dump','manifest.json'])
  with tarfile.open(p,'a') as tar:
   info=tarfile.TarInfo('environment.ini');info.type=tarfile.SYMTYPE;info.linkname='/etc/passwd';tar.addfile(info)
  with self.assertRaises(b.BackupError):b.safe_unpack(p,self.root)
 def test_usb_not_configured(self):
  with self.assertRaises(b.BackupError):b.usb_folder(self.c)
 def test_usb_not_connected(self):
  with self.assertRaises(b.BackupError):b.usb_folder(dict(self.c,usb={'volume':str(self.root/'missing'),'id':'test'}))
 def test_internal_disk_not_usb(self):
  with self.assertRaises(b.BackupError):b.bind_usb(self.c,self.root)
 def managed(self,index=0,age=0):
  name='poli-20261017T120000Z-'+format(index,'08x')+'.pbackup';p=self.local/name;p.write_bytes(b'verified encrypted fixture '+str(index).encode());os.utime(p,(time.time()-age*86400,)*2)
  meta={'filename':name,'created_at':b.now(),'sha256':b.sha(p),'restore_verified_at':b.now()};b.private_json(self.local/(name+'.json'),meta);return p
 def test_usb_copy_checksum(self):
  p=self.managed()
  with patch.object(b,'usb_folder',return_value=self.usb):result=b.copy_usb(self.c)
  self.assertEqual(result['copies'],1);self.assertEqual(b.sha(p),b.sha(self.usb/p.name));self.assertFalse(list(self.usb.glob('*.partial')))
 def test_usb_copy_idempotent(self):
  self.managed()
  with patch.object(b,'usb_folder',return_value=self.usb):b.copy_usb(self.c);b.copy_usb(self.c)
  self.assertEqual(len(list(self.usb.glob('*.pbackup'))),1)
 def test_usb_corrupt_local_not_copied(self):
  p=self.managed();p.write_bytes(b'corrupted')
  with patch.object(b,'usb_folder',return_value=self.usb),self.assertRaises(b.BackupError):b.copy_usb(self.c)
  self.assertFalse(list(self.usb.glob('*.pbackup')))
 def test_usb_copy_failure_retains_local(self):
  p=self.managed();dest=self.root/'not-directory';dest.write_bytes(b'file')
  with patch.object(b,'usb_folder',return_value=dest),self.assertRaises(OSError):b.copy_usb(self.c)
  self.assertTrue(p.exists())
 def test_usb_damaged_copy_replaced(self):
  p=self.managed();(self.usb/p.name).write_bytes(b'corrupt')
  with patch.object(b,'usb_folder',return_value=self.usb):b.copy_usb(self.c)
  self.assertEqual(b.sha(p),b.sha(self.usb/p.name))
 def test_retention_without_usb_keeps_local(self):
  old=self.managed(1,100);self.managed(2)
  b.prune(self.c);self.assertTrue(old.exists())
 def test_retention_verified_external(self):
  old=self.managed(1,45);self.managed(2)
  with patch.object(b,'usb_folder',return_value=self.usb):b.copy_usb(self.c);b.prune(self.c)
  self.assertFalse(old.exists());self.assertTrue((self.usb/old.name).exists())
 def test_retention_does_not_delete_unknown(self):
  unknown=self.local/'unrelated.dump';unknown.write_bytes(b'important');self.managed()
  with patch.object(b,'usb_folder',return_value=self.usb):b.copy_usb(self.c);b.prune(self.c)
  self.assertTrue(unknown.exists())
 def test_failure_preserves_last_good_state(self):
  previous={'filename':'last-good','created_at':None};b.private_json(b.STATE,{'local':previous})
  with patch.object(b.subprocess,'Popen',side_effect=OSError('failure')),self.assertRaises(OSError):b.run(self.c,{})
  state=b.read_json(b.STATE);self.assertEqual(state['local'],previous);self.assertTrue(state['last_error']);self.assertFalse(list(self.work.iterdir()))
 def test_state_atomic_private(self):
  b.private_json(b.STATE,{'value':'new'});self.assertEqual(b.read_json(b.STATE),{'value':'new'})
  if os.name!='nt':self.assertEqual(b.STATE.stat().st_mode&0o777,0o600)
 def test_known_equivalent_check_is_normalized(self):
  base={'schema':'medic','tabla':'historial','conname':'historial_persona_coherente','definition':"CHECK ((ARRAY['PARTICULAR'::character varying, 'ESTUDIANTE'::character varying])::text[])"}
  expected=dict(base,definition="CHECK (ARRAY[('PARTICULAR'::character varying)::text, ('ESTUDIANTE'::character varying)::text])")
  self.assertEqual(b.canonical_constraints([base]),[expected])
 def test_role_constraint_restore_casts_match(self):
  roles=['Administrador','Comandante','Registro','Revista','Medico General','Pediatra','Odontologo','Psicologo','Enfermera','Administrador Consultorio','Recepcion']
  source="CHECK (((rol)::text = ANY ((ARRAY["+", ".join("'"+v+"'::character varying" for v in roles)+"])::text[])))"
  restored="CHECK (((rol)::text = ANY (ARRAY["+", ".join("('"+v+"'::character varying)::text" for v in roles)+"])))"
  base={'schema':'public','tabla':'users','conname':'users_rol_check','definition':source,'convalidated':True}
  self.assertEqual(b.canonical_constraints([base]),b.canonical_constraints([dict(base,definition=restored)]))
  self.assertNotEqual(b.canonical_constraints([base]),b.canonical_constraints([dict(base,definition=restored.replace('Recepcion','Superusuario'))]))
  self.assertNotEqual(b.canonical_constraints([base]),b.canonical_constraints([dict(base,convalidated=False)]))
 def test_other_constraint_not_normalized(self):
  c={'schema':'medic','tabla':'historial','conname':'other','definition':'CHECK (peso > 0)'};self.assertEqual(b.canonical_constraints([c]),[c])
if __name__=='__main__':unittest.main(verbosity=2)
