<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Webinars extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		if(!$this->ion_auth->logged_in())
		{
			redirect('/','refresh');
		}
		$this->load->model('M_Webinars', 'm_modele');
	}

	public function index()
	{
		$data['elements'] = $this->m_modele->get_list_webinars();
		$data['content'] = 'covid_19_resources/webinars';
		$this->load->view('template/layout',$data);
	}

	public function view()
	{
		$args = func_get_args();
    $this->m_modele->id = $args[0];
		$data['elements'] = $this->m_modele->get_record();
		$data['content'] = 'covid_19_resources/view_webinar';
		$this->load->view('template/layout', $data);
	}

	public function save()
	{
		$this->m_modele->title_en = $this->input->post('title_en');
		$this->m_modele->title_fr = $this->input->post('title_fr');
		$this->m_modele->id_category = $this->input->post('id_category');
		$this->m_modele->date_webinar = $this->input->post('date_webinar');
		$this->m_modele->description_en = $this->input->post('description_en');
		$this->m_modele->description_fr = $this->input->post('description_fr');
		$this->m_modele->url_embed = $this->input->post('url_embed');
		$this->m_modele->url_embed_fr = $this->input->post('url_embed_fr');
		$this->m_modele->creation_date = date("Y-m-d H:i:s");
		$this->m_modele->last_update_date = date("Y-m-d H:i:s");
		echo json_encode($this->m_modele->save(),JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}

	public function update()
	{
		$this->m_modele->id = $this->input->post('id');
		$this->m_modele->creation_date = $this->input->post('creation_date');
		$this->m_modele->title_en = $this->input->post('title_en');
		$this->m_modele->title_fr = $this->input->post('title_fr');
		$this->m_modele->id_category = $this->input->post('id_category');
		$this->m_modele->date_webinar = $this->input->post('date_webinar');
		$this->m_modele->description_en = $this->input->post('description_en');
		$this->m_modele->description_fr = $this->input->post('description_fr');
		$this->m_modele->url_embed = $this->input->post('url_embed');
		$this->m_modele->url_embed_fr = $this->input->post('url_embed_fr');
		$this->m_modele->last_update_date = date("Y-m-d H:i:s");
		$this->m_modele->save();
	}

	public function delete()
	{
		$args = func_get_args();
    $this->m_modele->id = $args[0];
		echo json_encode($this->m_modele->delete(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}


}
