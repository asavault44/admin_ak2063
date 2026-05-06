<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Events extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->ion_auth->logged_in()) {
            redirect('/', 'refresh');
        }
        $this->load->model('M_Event', 'm_event');
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['upload_path'] = '../assets/images/events';
        $this->load->library('upload', $config);
        $this->load->library('image_lib');
        $this->load->helper(array("file", "url", "form"));
    }

    public function index()
    {

        $data['elements'] = $this->m_event->get_data();
        $data['content'] = 'events/index';
        $this->load->view('template/layout', $data);
    }

    public function add()
    {

        $data['content'] = 'events/add';
        $this->load->view('template/layout', $data);
    }

    public function view()
    {
        $args = func_get_args();
        $this->m_event->id = $args[0];
        $data['elements'] = $this->m_event->get_record();
        $data['content'] = 'events/view';
        $this->load->view('template/layout', $data);
    }

    public function delete()
    {
        $args = func_get_args();
        unlink('../assets/images/events/' . $args[1]);
        unlink('../assets/images/events/' . $args[2]);
        $this->m_event->id = $args[0];
        echo json_encode($this->m_event->delete(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function edit()
    {
        $args = func_get_args();
        $this->m_event->id = $args[0];
        $data['elements'] = $this->m_event->get_record();
        $data['content'] = 'events/edit';
        $this->load->view('template/layout', $data);
    }

    public function update()
    {

        if (!empty($_FILES['image_banner_en']['name'])) {
            unlink('../assets/images/events/' . $this->input->post('image_banner_en_old'));
            $this->m_event->image_banner_en = $this->uploadImage('image_banner_en');;
        } else {
            $this->m_event->image_banner_en = $this->input->post('image_banner_en_old');
        }

        if (!empty($_FILES['image_banner_fr']['name'])) {
            unlink('../assets/images/events/' . $this->input->post('image_banner_fr_old'));
            $this->m_event->image_banner_fr = $this->uploadImage('image_banner_fr');;
        } else {
            $this->m_event->image_banner_fr = $this->input->post('image_banner_fr_old');
        }


        $this->m_event->id = $this->input->post('id');
        $this->m_event->title_en = $this->input->post('title_en');
        $this->m_event->title_fr = $this->input->post('title_fr');
        $this->m_event->link_media_en = $this->input->post('link_media_en');
        $this->m_event->link_media_fr = $this->input->post('link_media_fr');
        $this->m_event->description_en = $this->input->post('description_en');
        $this->m_event->description_fr = $this->input->post('description_fr');
        $this->m_event->location = $this->input->post('location');
        $this->m_event->event_start_date = date("Y-m-d H:i:s", strtotime($this->input->post('event_start_date')));
        $this->m_event->event_end_date = date("Y-m-d H:i:s", strtotime($this->input->post('event_end_date')));
        $this->m_event->publication_date = $this->input->post('publication_date');
        $this->m_event->category = $this->input->post('category');
        $this->m_event->status = $this->input->post('status');
        $this->m_event->last_update_date = date("Y-m-d H:i:s");
        $this->m_event->save();

        echo json_encode("", JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function save()
    {
        if (!empty($_FILES['image_banner_en']['name'])) {
            $image_banner_en = $this->uploadImage('image_banner_en');
            $this->m_event->image_banner_en = $image_banner_en;
        }

        if (!empty($_FILES['image_banner_fr']['name'])) {
            $image_banner_fr = $this->uploadImage('image_banner_fr');
            $this->m_event->image_banner_fr = $image_banner_fr;
        }

        $this->m_event->publication_date = date("Y-m-d H:i:s");
        $this->m_event->title_en = $this->input->post('title_en');
        $this->m_event->title_fr = $this->input->post('title_fr');
        $this->m_event->link_media_en = $this->input->post('link_media_en');
        $this->m_event->link_media_fr = $this->input->post('link_media_fr');
        $this->m_event->description_en = $this->input->post('description_en');
        $this->m_event->description_fr = $this->input->post('description_fr');
        $this->m_event->category = $this->input->post('category');
        $this->m_event->location = $this->input->post('location');
        $this->m_event->event_start_date = date("Y-m-d H:i:s", strtotime($this->input->post('event_start_date')));
        $this->m_event->event_end_date = date("Y-m-d H:i:s", strtotime($this->input->post('event_end_date')));
        $this->m_event->last_update_date = date("Y-m-d H:i:s");
        $this->m_event->save();
        echo json_encode($this->input->post('page'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    private function uploadImage($image_name)
    {
        $this->upload->do_upload($image_name);
        $image_data = $this->upload->data();

        if ($image_data['is_image'] && ($image_data['width'] != 1924 || $image_data['height'] != 960)) {

            $config = array(
                'image_library' => 'gd2',
                'source_image' => $image_data['full_path'],
                'maintain_ratio' => FALSE,
                'width' => 1924,
                'height' => 960,
            );

            $this->image_lib->clear();
            $this->image_lib->initialize($config);
            $this->image_lib->resize();
        }

        return $image_data['file_name'];
    }
}
