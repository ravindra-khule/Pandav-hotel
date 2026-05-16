<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_m extends CI_Model {


	public function __construct()
	 {
	  $this->load->database();
	 }
	
	
	public function contact_form($insert_arr)
	{
	  $this->db->insert("master_contact", $insert_arr);
	  return $this->db->insert_id();
	} 
	public function add_in_table_by_name($table_name,$insert_data)
	 {
	  $this->db->insert($table_name, $insert_data);
	  return $this->db->insert_id();
	 }
	
	
	
}
