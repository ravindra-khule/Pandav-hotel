<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gourissa extends CI_Controller {

	
	public function __construct()
	 {
	  parent::__construct();
	  
	  $_SESSION['page_start_time'] = microtime(true);
	 }
	
	
	public function index($page="index" , $param="")
	 {
	  $title = ucfirst(APP_TITLE);
	   if(!file_exists(APPPATH.'views/web/gourissa/pages/'.$page.'.php'))
           {
	    show_404();
	   }
	  
	  $data["title"] = $title;
	  
	  $data["page"] = $page;
	  
	  $this->load->view('web/gourissa/template/header', $data);
	  $this->load->view('web/gourissa/template/main', $data);
	  $this->load->view('web/gourissa/template/css-styles', $data);
	  
	  $this->load->view('web/gourissa/template/menu', $data);
	  
	  $this->load->view('web/gourissa/pages/'.$page, $data);
	  $this->load->view('web/gourissa/template/footer', $data);
	  $this->load->view('web/gourissa/template/js-scripts', $data);
	 }
	 
	
}
