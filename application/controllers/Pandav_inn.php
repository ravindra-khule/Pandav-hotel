<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pandav_inn extends CI_Controller {

	
	public function __construct()
	 {
	  parent::__construct();
	  
	  $_SESSION['page_start_time'] = microtime(true);
	 }
	
	
	public function index($page="index" , $param="")
	 {
	  $title = ucfirst(APP_TITLE);
	   if(!file_exists(APPPATH.'views/web/pandav-inn/pages/'.$page.'.php'))
           {
	    show_404();
	   }
	  
	  $data["title"] = $title;
	  
	  $data["page"] = $page;
	  
	  $this->load->view('web/pandav-inn/template/header', $data);
	  $this->load->view('web/pandav-inn/template/main', $data);
	  $this->load->view('web/pandav-inn/template/css-styles', $data);
	  
	  $this->load->view('web/pandav-inn/template/menu', $data);
	  
	  $this->load->view('web/pandav-inn/pages/'.$page, $data);
	  $this->load->view('web/pandav-inn/template/footer', $data);
	  $this->load->view('web/pandav-inn/template/js-scripts', $data);
	 }
	 
	
}
