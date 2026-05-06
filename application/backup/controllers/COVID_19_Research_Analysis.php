<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class COVID_19_Research_Analysis extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_COVID_19_Research_Analysis', 'm_modele');
	}

	public function index($param)
	{
		switch($param)
		{
			case "critical_hotspots":
			$data['title'] = 'Covid-19 Critical Hotspots';
			$data['id_category'] = '1';
			$data['elements'] = $this->m_modele->get_list_resources(1);
			break;

			case "production_systems_disruption":
			$data['title'] = 'Disruption of Production Systems';
			$data['id_category'] = '2';
			$data['elements'] = $this->m_modele->get_list_resources(2);
			break;

			case "food_policy_trends":
			$data['title'] = 'Food Price Trends';
			$data['id_category'] = '3';
			$data['elements'] = $this->m_modele->get_list_resources(3);
			break;

			case "local_policy_response":
			$data['title'] = 'Local Policy Response';
			$data['id_category'] = '4';
			$data['elements'] = $this->m_modele->get_list_resources(4);
			break;
		}
		$data['content'] = 'covid_19_resources/studies_resources';
		$this->load->view('template/layout', $data);
	}

	public function view()
	{
		$args = func_get_args();
    $this->m_modele->id = $args[0];
		$data['elements'] = $this->m_modele->get_record();
		$data['content'] = 'covid_19_resources/view_studies_resource';
		$this->load->view('template/layout', $data);
	}

	public function save()
	{
		$this->m_modele->id_category = $this->input->post('id_category');
		$this->m_modele->publication_date = date("Y-m-d H:i:s");
		$this->m_modele->authors_en = $this->input->post('authors_en');
		$this->m_modele->authors_fr = $this->input->post('authors_fr');
		$this->m_modele->title_en = $this->input->post('title_en');
		$this->m_modele->title_fr = $this->input->post('title_fr');
		$this->m_modele->content_en = $this->input->post('content_en');
		$this->m_modele->content_fr = $this->input->post('content_fr');
		$this->m_modele->last_update_date = date("Y-m-d H:i:s");
		echo json_encode($this->m_modele->save(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}

	public function edit()
	{
		$this->load->view('template/layout');
	}

	public function delete()
	{
		$args = func_get_args();
    $this->m_modele->id = $args[0];
		echo json_encode($this->m_modele->delete(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}


}
