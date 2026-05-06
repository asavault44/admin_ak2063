<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Webinars extends MY_Controller {


	public function index()
	{
		$data = array();
		$this->load->view('template/layout',false);
	}


}
