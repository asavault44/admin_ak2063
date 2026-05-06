<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Media_List extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		if(!$this->ion_auth->logged_in())
		{
			redirect('/','refresh');
		}
		$this->load->model('M_Media_List', 'm_modele');
	}

	public function index()
	{
		$data['elements'] = $this->m_modele->get_data();
		$data['content'] = 'media_room/media_list';
		$this->load->view('template/layout',$data);
	}

	public function view()
	{
		$args = func_get_args();
    $this->m_modele->id = $args[0];
		$data['elements'] = $this->m_modele->get_record();
		$data['content'] = 'media_room/view_media_list';
		$this->load->view('template/layout', $data);
	}




}
