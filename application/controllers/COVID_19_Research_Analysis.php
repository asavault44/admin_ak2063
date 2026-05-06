<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class COVID_19_Research_Analysis extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		if(!$this->ion_auth->logged_in())
		{
			redirect('/','refresh');
		}
		$this->load->model('M_COVID_19_Research_Analysis', 'm_modele');
		$config['allowed_types']='jpg|png|pdf';
		$config['upload_path']='../uploads';
		$this->load->library('upload',$config);
		$this->load->library('image_lib');
		$this->load->helper("file");

	}

	public function index($param)
	{
		switch($param)
		{
			case "production_systems_disruptions":
			$data['title'] = 'Production systems disruptions';
			$data['id_category'] = '1';
			$data['element_intro_methodology'] = $this->m_modele->get_intro_methodology(1);
			$data['elements_bulletins'] = $this->m_modele->get_list_bulletins(1);
			$data['elements_newsletters'] = $this->m_modele->get_list_newsletters(1);
			$data['elements_data_charts_maps'] = $this->m_modele->get_list_data_charts_maps(1);
			break;

			case "vulnerability_hot_spots":
			$data['title'] = 'Vulnerability hot spots';
			$data['id_category'] = '2';
			$data['element_intro_methodology'] = $this->m_modele->get_intro_methodology(2);
			$data['elements_bulletins'] = $this->m_modele->get_list_bulletins(2);
			$data['elements_newsletters'] = $this->m_modele->get_list_newsletters(2);
			$data['elements_data_charts_maps'] = $this->m_modele->get_list_data_charts_maps(2);
			break;

			case "food_price_tracking":
			$data['title'] = 'Food price tracking';
			$data['id_category'] = '3';
			$data['element_intro_methodology'] = $this->m_modele->get_intro_methodology(3);
			$data['elements_bulletins'] = $this->m_modele->get_list_bulletins(3);
			$data['elements_newsletters'] = $this->m_modele->get_list_newsletters(3);
			$data['elements_data_charts_maps'] = $this->m_modele->get_list_data_charts_maps(3);
			break;

			case "macro_effects_of_trade_disruption":
			$data['title'] = 'Macro effects of trade disruption';
			$data['id_category'] = '4';
			$data['element_intro_methodology'] = $this->m_modele->get_intro_methodology(4);
			$data['elements_bulletins'] = $this->m_modele->get_list_bulletins(4);
			$data['elements_newsletters'] = $this->m_modele->get_list_newsletters(4);
			$data['elements_data_charts_maps'] = $this->m_modele->get_list_data_charts_maps(4);
			break;
		}
		$data['category'] = $param;
		$data['content'] = 'covid_19_resources/studies_resources';
		$this->load->view('template/layout', $data);
	}

	public function view()
	{
		$args = func_get_args();
    $this->m_modele->id = $args[0];
		$data['elements'] = $this->m_modele->get_record();;
		$data['content'] = 'covid_19_resources/view_studies_resource';
		$this->load->view('template/layout', $data);
	}


	public function add()
	{
		$args = func_get_args();
		$data['category']= $args[0];
		$data['type']= $args[1];

		switch($data['category'])
		{
			case "production_systems_disruptions":
			$data['title'] = 'Production systems disruptions';
			$data['id_category'] = '1';
			break;

			case "vulnerability_hot_spots":
			$data['title'] = 'Vulnerability hot spots';
			$data['id_category'] = '2';
			break;

			case "food_price_tracking":
			$data['title'] = 'Food price tracking';
			$data['id_category'] = '3';
			break;

			case "macro_effects_of_trade_disruption":
			$data['title'] = 'Macro effects of trade disruption';
			$data['id_category'] = '4';
			break;
		}

		$data['content'] = 'covid_19_resources/add_studies_resource';
		$this->load->view('template/layout', $data);
	}


	public function save()
	{
		$this->upload->do_upload('illustration');
		$upload_data=$this->upload->data();
		$illustration_filename =   $upload_data['file_name'];

		$this->upload->do_upload('illustration_filename_thumb');
		$upload_data=$this->upload->data();
		$illustration_filename_thumb =$upload_data['file_name'];

		$this->upload->do_upload('illustration_fr');
		$upload_data=$this->upload->data();
		$illustration_filename_fr =$upload_data['file_name'];

		$this->upload->do_upload('illustration_filename_thumb_fr');
		$upload_data=$this->upload->data();
		$illustration_filename_thumb_fr =   $upload_data['file_name'];

		$this->upload->do_upload('pdf_file_en');
		$upload_data=$this->upload->data();
		$pdf_file_en =   $upload_data['file_name'];

		$this->upload->do_upload('pdf_file_fr');
		$upload_data=$this->upload->data();
		$pdf_file_fr =   $upload_data['file_name'];



		$this->m_modele->id_category = $this->input->post('id_category');
		$this->m_modele->publication_date = date("Y-m-d H:i:s");
		$this->m_modele->authors_en = $this->input->post('authors_en');
		$this->m_modele->authors_fr = $this->input->post('authors_fr');
		$this->m_modele->title_en = $this->input->post('title_en');
		$this->m_modele->type = $this->input->post('type');
		$this->m_modele->pdf_file_en = $pdf_file_en;
		$this->m_modele->pdf_file_fr = $pdf_file_fr;
		$this->m_modele->title_fr = $this->input->post('title_fr');
		$this->m_modele->content_en = $this->input->post('content_en');
		$this->m_modele->content_fr = $this->input->post('content_fr');
		$this->m_modele->illustration_filename = $illustration_filename;
		$this->m_modele->illustration_filename_fr = $illustration_filename_fr;
		$this->m_modele->illustration_filename_thumb = $illustration_filename_thumb;
		$this->m_modele->illustration_filename_thumb_fr = $illustration_filename_thumb_fr;
		$this->m_modele->last_update_date = date("Y-m-d H:i:s");
		$this->m_modele->save();
		echo json_encode($this->input->post('page'),JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}

	public function edit()
	{
		$args = func_get_args();
    $this->m_modele->id = $args[0];
		$data['elements'] = $this->m_modele->get_record();
		$data['content'] = 'covid_19_resources/edit_studies_resource';
		$this->load->view('template/layout', $data);
	}

	public function update()
	{
		if (!empty($_FILES['illustration']['name']))
		{
			$this->upload->do_upload('illustration');
			$upload_data=$this->upload->data();
			$illustration_filename =   $upload_data['file_name'];
			$this->m_modele->illustration_filename = $illustration_filename;
		}
		else
		{
			$this->m_modele->illustration_filename = $this->input->post('illustration_old');
		}

		if (!empty($_FILES['illustration_fr']['name']))
		{
			$this->upload->do_upload('illustration_fr');
			$upload_data=$this->upload->data();
			$illustration_filename_fr =   $upload_data['file_name'];
			$this->m_modele->illustration_filename_fr = $illustration_filename_fr;
		}
		else
		{
			$this->m_modele->illustration_filename_fr = $this->input->post('illustration_old_fr');
		}

		if (!empty($_FILES['pdf_file_en']['name']))
		{
			$this->upload->do_upload('pdf_file_en');
			$upload_data=$this->upload->data();
			$pdf_file_en =   $upload_data['file_name'];
			$this->m_modele->pdf_file_en = $pdf_file_en;
		}
		else
		{
			$this->m_modele->pdf_file_en = $this->input->post('pdf_file_en_old');
		}

		if (!empty($_FILES['pdf_file_fr']['name']))
		{
			$this->upload->do_upload('pdf_file_fr');
			$upload_data=$this->upload->data();
			$pdf_file_fr =   $upload_data['file_name'];
			$this->m_modele->pdf_file_fr = $pdf_file_fr;
		}
		else
		{
			$this->m_modele->pdf_file_fr = $this->input->post('pdf_file_fr_old');
		}

		if (!empty($_FILES['illustration_filename_thumb']['name']))
		{
			$this->upload->do_upload('illustration_filename_thumb');
			$upload_data=$this->upload->data();
			$illustration_filename_thumb =   $upload_data['file_name'];
			$this->m_modele->illustration_filename_thumb = $illustration_filename_thumb;
		}
		else
		{
			$this->m_modele->illustration_filename_thumb = $this->input->post('illustration_filename_thumb_old');
		}

		if (!empty($_FILES['illustration_filename_thumb_fr']['name']))
		{
			$this->upload->do_upload('illustration_filename_thumb_fr');
			$upload_data=$this->upload->data();
			$illustration_filename_thumb_fr =  $upload_data['file_name'];
			$this->m_modele->illustration_filename_thumb_fr = $illustration_filename_thumb_fr;
		}
		else
		{
			$this->m_modele->illustration_filename_thumb_fr = $this->input->post('illustration_filename_thumb_fr_old');
		}

		$this->m_modele->id = $this->input->post('id');
		$this->m_modele->publication_date = $this->input->post('publication_date');
		$this->m_modele->id_category = $this->input->post('id_category');
		$this->m_modele->authors_en = $this->input->post('authors_en');
		$this->m_modele->authors_fr = $this->input->post('authors_fr');
		$this->m_modele->title_en = $this->input->post('title_en');
		$this->m_modele->title_fr =$this->input->post('title_fr');
		$this->m_modele->type = $this->input->post('type');
		$this->m_modele->content_en = $this->input->post('content_en');
		$this->m_modele->content_fr = $this->input->post('content_fr');
		$this->m_modele->last_update_date = date("Y-m-d H:i:s");
		$this->m_modele->save();
		switch($this->input->post('id_category'))
		{
			case "1":
			$page= 'production_systems_disruptions';
			break;

			case "2":
			$page= 'vulnerability_hot_spots';
			break;

			case "3":
			$page= 'food_price_tracking';
			break;

			case "4":
			$page= 'macro_effects_of_trade_disruption';
			break;
		}
		echo json_encode($page,JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}

	public function delete()
	{
		$args = func_get_args();
		unlink('../uploads/'.$args[1]);
		unlink('../uploads/'.$args[2]);
		unlink('../uploads/'.$args[3]);
		unlink('../uploads/'.$args[4]);
		$this->m_modele->id = $args[0];
		echo json_encode($this->m_modele->delete(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}


}
