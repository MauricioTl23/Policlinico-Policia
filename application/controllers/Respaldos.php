<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Respaldos extends MY_Controller
{
 public function index(){
  $this->load->helper('respaldos');$data=['backup'=>poli_backup_status()];
  $this->load->view('templete/header');$this->load->view('respaldos',$data);$this->load->view('templete/footer');
 }
}
