<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Annual_Reports extends MY_Controller{

	public function __construct()
    {
        parent::__construct();
        if (!$this->ion_auth->logged_in()) {
            redirect('/', 'refresh');
        }
        $this->load->model('M_Annual_Reports', 'm_annual_reports');
        $config['allowed_types'] = 'jpg|png|jpeg|webp';
        $config['upload_path'] = '../assets/images/annual_reports';
        $this->load->library('upload', $config);
        $this->load->library('image_lib');
        $this->load->helper(array("file", "url", "form"));
    }

    public function index()
    {

        $data['elements'] = $this->m_annual_reports->get_data();
        $data['content'] = 'annual_reports/index';
        $this->load->view('template/layout', $data);
    }

    public function add()
    {

        $data['content'] = 'annual_reports/add';
        $this->load->view('template/layout', $data);
    }

    public function delete()
    {
        $args = func_get_args();
        unlink('../assets/images/annual_reports/' . $args[1]);
        $this->m_annual_reports->id = $args[0];
        echo json_encode($this->m_annual_reports->delete(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function edit()
    {
        $args = func_get_args();
        $this->m_annual_reports->id = $args[0];
        $data['elements'] = $this->m_annual_reports->get_record();
        $data['content'] = 'annual_reports/edit';
        $this->load->view('template/layout', $data);
    }

    public function update()
    {
        echo "updating";
        if (!empty($_FILES['image_banner']['name'])) {
            unlink('../assets/images/annual_reports/' . $this->input->post('image_banner_old'));
            $this->m_annual_reports->image_banner = $this->uploadImage('image_banner');;
        } else {
            $this->m_annual_reports->image_banner = $this->input->post('image_banner_old');
        }


        $this->m_annual_reports->id = $this->input->post('id');
        $this->m_annual_reports->title_en = $this->input->post('title_en');
        $this->m_annual_reports->title_fr = $this->input->post('title_fr');
        $this->m_annual_reports->link = $this->input->post('link');
        $this->m_annual_reports->content_en = $this->input->post('content_en');
        $this->m_annual_reports->content_fr = $this->input->post('content_fr');
        $this->m_annual_reports->summary_en = $this->input->post('summary_en');
        $this->m_annual_reports->summary_fr = $this->input->post('summary_fr');
        $this->m_annual_reports->author = $this->input->post('author');
        $this->m_annual_reports->publication_date = $this->input->post('publication_date');
        $this->m_annual_reports->last_update_date = date("Y-m-d H:i:s");
        $this->m_annual_reports->save();

        echo json_encode("", JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function save()
    {
        if (!empty($_FILES['image_banner']['name'])) {
            $image_banner = $this->uploadImage('image_banner');
            $this->m_annual_reports->image_banner = $image_banner;
        }
        //return ;
        $this->m_annual_reports->title_en = $this->input->post('title_en');
        $this->m_annual_reports->title_fr = $this->input->post('title_fr');
        $this->m_annual_reports->link = $this->input->post('link');
        $this->m_annual_reports->content_en = $this->input->post('content_en');
        $this->m_annual_reports->content_fr = $this->input->post('content_fr');
        $this->m_annual_reports->summary_en = $this->input->post('summary_en');
        $this->m_annual_reports->summary_fr = $this->input->post('summary_fr');
        $this->m_annual_reports->author = $this->input->post('author');
        $this->m_annual_reports->publication_date = date("Y-m-d H:i:s");
        $this->m_annual_reports->last_update_date = date("Y-m-d H:i:s");
        $this->m_annual_reports->save();
        echo json_encode($this->input->post('page'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    private function uploadImage($image_name)
    {
        $this->upload->do_upload($image_name);
        $image_data = $this->upload->data();
        /*echo $image_data["image_width"];
        echo $image_data["image_height"];
        return ;*/
        /*if ($image_data['is_image'] && ($image_data['image_width'] != 360 || $image_data['image_height'] != 184)) {

            $config = array(
                'image_library' => 'gd2',
                'source_image' => $image_data['full_path'],
                'maintain_ratio' => FALSE,
                'width' => 360,
                'height' => 184,
            );

            $this->image_lib->clear();
            $this->image_lib->initialize($config);
            $this->image_lib->resize();
        }*/

        return $image_data['file_name'];
    }

}