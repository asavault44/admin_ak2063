<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Highlights extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->ion_auth->logged_in()) {
            redirect('/', 'refresh');
        }
        $this->load->model('M_Highlight', 'm_highlight');
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['upload_path'] = '../assets/images/highlights';
        $this->load->library('upload', $config);
        $this->load->library('image_lib');
        $this->load->helper(array("file", "url", "form"));
    }

    public function index()
    {

        $data['elements'] = $this->m_highlight->get_data();
        $data['content'] = 'highlights/index';
        $this->load->view('template/layout', $data);
    }

    public function view()
    {
        $args = func_get_args();
        $this->m_highlight->id = $args[0];
        $data['elements'] = $this->m_highlight->get_record();
        $data['content'] = 'highlights/view';
        $this->load->view('template/layout', $data);
    }

    public function delete()
    {
        $args = func_get_args();
        unlink('../assets/images/highlights/' . $args[1]);
        unlink('../assets/images/highlights/' . $args[2]);
        $this->m_highlight->id = $args[0];
        echo json_encode($this->m_highlight->delete(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function edit()
    {
        $args = func_get_args();
        $this->m_highlight->id = $args[0];
        $data['elements'] = $this->m_highlight->get_record();
        $data['content'] = 'highlights/edit';
        $this->load->view('template/layout', $data);
    }

    public function update()
    {

        if (!empty($_FILES['image_banner_en']['name'])) {
            unlink('../assets/images/highlights/' . $this->input->post('image_banner_en_old'));
            $this->m_highlight->image_banner_en = $this->uploadImage('image_banner_en');;
        } else {
            $this->m_highlight->image_banner_en = $this->input->post('image_banner_en_old');
        }

        if (!empty($_FILES['image_banner_fr']['name'])) {
            unlink('../assets/images/highlights/' . $this->input->post('image_banner_fr_old'));
            $this->m_highlight->image_banner_fr = $this->uploadImage('image_banner_fr');;
        } else {
            $this->m_highlight->image_banner_fr = $this->input->post('image_banner_fr_old');
        }

        $this->m_highlight->id = $this->input->post('id');
        $this->m_highlight->title_en = $this->input->post('title_en');
        $this->m_highlight->title_fr = $this->input->post('title_fr');
        $this->m_highlight->description_en = $this->input->post('description_en');
        $this->m_highlight->description_fr = $this->input->post('description_fr');
        $this->m_highlight->learn_more_link = $this->input->post('learn_more_link');
        $this->m_highlight->registration_link = $this->input->post('registration_link');
        $this->m_highlight->download_link = $this->input->post('download_link');
        $this->m_highlight->learn_more_link_fr = $this->input->post('learn_more_link_fr');
        $this->m_highlight->registration_link_fr = $this->input->post('registration_link_fr');
        $this->m_highlight->download_link_fr = $this->input->post('download_link_fr');
        $this->m_highlight->publication_date = $this->input->post('publication_date');;
        $this->m_highlight->last_update_date = date("Y-m-d H:i:s");
        $this->m_highlight->save();

        echo json_encode("", JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function save()
    {

        if (!empty($_FILES['image_banner_en']['name'])) {
            $image_banner_en = $this->uploadImage('image_banner_en');
            $this->m_highlight->image_banner_en = $image_banner_en;
        }

        if (!empty($_FILES['image_banner_fr']['name'])) {
            $image_banner_fr = $this->uploadImage('image_banner_fr');
            $this->m_highlight->image_banner_fr = $image_banner_fr;
        }

        $this->m_highlight->title_en = $this->input->post('title_en');
        $this->m_highlight->title_fr = $this->input->post('title_fr');
        $this->m_highlight->description_en = $this->input->post('description_en');
        $this->m_highlight->description_fr = $this->input->post('description_fr');
        $this->m_highlight->learn_more_link = $this->input->post('learn_more_link');
        $this->m_highlight->registration_link = $this->input->post('registration_link');
        $this->m_highlight->download_link = $this->input->post('download_link');
        $this->m_highlight->learn_more_link_fr = $this->input->post('learn_more_link_fr');
        $this->m_highlight->registration_link_fr = $this->input->post('registration_link_fr');
        $this->m_highlight->download_link_fr = $this->input->post('download_link_fr');
        $this->m_highlight->publication_date = date("Y-m-d H:i:s");
        $this->m_highlight->last_update_date = date("Y-m-d H:i:s");
        $this->m_highlight->save();
        echo json_encode($this->input->post('page'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    private function uploadImage($image_name)
    {
        $this->upload->do_upload($image_name);
        $image_data = $this->upload->data();

        if ($image_data['is_image'] && ($image_data['width'] != 282 || $image_data['height'] != 394)) {

            $config = array(
                'image_library' => 'gd2',
                'source_image' => $image_data['full_path'],
                'maintain_ratio' => FALSE,
                'width' => 282,
                'height' => 394,
            );

            $this->image_lib->clear();
            $this->image_lib->initialize($config);
            $this->image_lib->resize();
        }

        return $image_data['file_name'];
    }
}
