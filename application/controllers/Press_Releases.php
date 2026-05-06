<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Press_Releases extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		if(!$this->ion_auth->logged_in())
		{
			redirect('/','refresh');
		}
		$this->load->model('M_Press_Releases', 'm_modele');
		$config['allowed_types']='pdf';
		$config['upload_path']='../press_releases';
		$this->load->library('upload',$config);
		$this->load->library('image_lib');
		$this->load->helper("file");
	}

	public function index()
	{
		$data['elements'] = $this->m_modele->get_data();
		$data['content'] = 'media_room/press_releases';
		$this->load->view('template/layout',$data);
	}

	public function save()
	{
		$this->upload->do_upload('pdf_press_rel_en');
		$upload_data=$this->upload->data();
		$pdf_press_rel_en=   $upload_data['file_name'];

		$this->upload->do_upload('pdf_press_rel_fr');
		$upload_data=$this->upload->data();
		$pdf_press_rel_fr =   $upload_data['file_name'];

		$this->m_modele->title_en = $this->input->post('title_en');
		$this->m_modele->title_fr = $this->input->post('title_fr');
		$this->m_modele->publication_date = date("Y-m-d H:i:s");
		$this->m_modele->pdf_press_rel_en = $pdf_press_rel_en;
		$this->m_modele->pdf_press_rel_fr = $pdf_press_rel_fr;
		$this->m_modele->category = $this->input->post('category');
		$this->m_modele->last_update_date = date("Y-m-d H:i:s");
		$this->m_modele->save();
		echo json_encode($this->input->post('page'),JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}

	public function view()
	{
		$args = func_get_args();
    $this->m_modele->id = $args[0];
		$data['elements'] = $this->m_modele->get_record();
		$data['content'] = 'media_room/view_press_release';
		$this->load->view('template/layout', $data);
	}

	public function delete()
	{
		$args = func_get_args();
		unlink('../press_releases/'.$args[1]);
		unlink('../press_releases/'.$args[2]);
		$this->m_modele->id = $args[0];
		echo json_encode($this->m_modele->delete(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}

	public function edit()
	{
		$args = func_get_args();
    $this->m_modele->id = $args[0];
		$data['elements'] = $this->m_modele->get_record();
		$data['content'] = 'media_room/edit_press_release';
		$this->load->view('template/layout', $data);
	}

	public function update()
	{

		if (!empty($_FILES['pdf_press_rel_en']['name']))
		{
			$this->upload->do_upload('pdf_press_rel_en');
			$upload_data=$this->upload->data();
			$pdf_press_rel_en =   $upload_data['file_name'];
			unlink('../press_releases/'.$this->input->post('pdf_press_rel_en_old'));
			$this->m_modele->pdf_press_rel_en = $pdf_press_rel_en;
		}
		else
		{
			$this->m_modele->pdf_press_rel_en = $this->input->post('pdf_press_rel_en_old');
		}

		if (!empty($_FILES['pdf_press_rel_fr']['name']))
		{
			$this->upload->do_upload('pdf_press_rel_fr');
			$upload_data=$this->upload->data();
			$pdf_press_rel_fr =   $upload_data['file_name'];
			unlink('../press_releases/'.$this->input->post('pdf_press_rel_fr_old'));
			$this->m_modele->pdf_press_rel_fr = $pdf_press_rel_fr;
		}
		else
		{
			$this->m_modele->pdf_press_rel_fr = $this->input->post('pdf_press_rel_fr_old');
		}


		$this->m_modele->id = $this->input->post('id');
		$this->m_modele->title_en = $this->input->post('title_en');
		$this->m_modele->title_fr = $this->input->post('title_fr');
		$this->m_modele->publication_date = $this->input->post('publication_date');
		$this->m_modele->category = $this->input->post('category');
		$this->m_modele->last_update_date = date("Y-m-d H:i:s");
		$this->m_modele->save();

		echo json_encode("",JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}

}
