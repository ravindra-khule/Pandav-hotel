<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pandav_residency extends CI_Controller {

	
	public function __construct()
	 {
	  parent::__construct();
	  
	  $_SESSION['page_start_time'] = microtime(true);
	 }
	
	
	public function index($page="index" , $param="")
	 {
	  $title = ucfirst(APP_TITLE);
	   if(!file_exists(APPPATH.'views/web/pandav-residency/pages/'.$page.'.php'))
           {
	    show_404();
	   }
	  
	  $data["title"] = $title;
	  
	  $data["page"] = $page;
	  
	  $this->load->view('web/pandav-residency/template/header', $data);
	  $this->load->view('web/pandav-residency/template/main', $data);
	  $this->load->view('web/pandav-residency/template/css-styles', $data);
	  
	  $this->load->view('web/pandav-residency/template/menu', $data);
	  
	  $this->load->view('web/pandav-residency/pages/'.$page, $data);
	  $this->load->view('web/pandav-residency/template/footer', $data);
	  $this->load->view('web/pandav-residency/template/js-scripts', $data);
	 }
	 
	
}
