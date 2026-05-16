<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lehar_sa_resort extends CI_Controller {

	
	public function __construct()
	 {
	  parent::__construct();
	  
	  $_SESSION['page_start_time'] = microtime(true);
	 }
	
	
	public function index($page="index" , $param="")
	 {
	  $title = ucfirst(APP_TITLE);
	   if(!file_exists(APPPATH.'views/web/lehar-sa-resort/pages/'.$page.'.php'))
           {
	    show_404();
	   }
	  
	  $data["title"] = $title;
	  
	  $data["page"] = $page;
	  
	  $this->load->view('web/lehar-sa-resort/template/header', $data);
	  $this->load->view('web/lehar-sa-resort/template/main', $data);
	  $this->load->view('web/lehar-sa-resort/template/css-styles', $data);
	  
	  $this->load->view('web/lehar-sa-resort/template/menu', $data);
	  
	  $this->load->view('web/lehar-sa-resort/pages/'.$page, $data);
	  $this->load->view('web/lehar-sa-resort/template/footer', $data);
	  $this->load->view('web/lehar-sa-resort/template/js-scripts', $data);
	 }
	 
	
}
