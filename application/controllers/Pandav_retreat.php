<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pandav_retreat extends CI_Controller {

	
	public function __construct()
	 {
	  parent::__construct();
	  
	  $_SESSION['page_start_time'] = microtime(true);
	 }
	
	
	public function index($page="index" , $param="")
	 {
	  $title = ucfirst(APP_TITLE);
	   if(!file_exists(APPPATH.'views/web/pandav-retreat/pages/'.$page.'.php'))
           {
	    show_404();
	   }
	  
	  $data["title"] = $title;
	  
	  $data["page"] = $page;
	  
	  $this->load->view('web/pandav-retreat/template/header', $data);
	  $this->load->view('web/pandav-retreat/template/main', $data);
	  $this->load->view('web/pandav-retreat/template/css-styles', $data);
	  
	  $this->load->view('web/pandav-retreat/template/menu', $data);
	  
	  $this->load->view('web/pandav-retreat/pages/'.$page, $data);
	  $this->load->view('web/pandav-retreat/template/footer', $data);
	  $this->load->view('web/pandav-retreat/template/js-scripts', $data);
	 }
	 
	
}
