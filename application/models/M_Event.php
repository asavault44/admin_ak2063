<?php

class M_Event extends MY_Model
{

    public $id;
    public $title_en;
    public $title_fr;
    public $category;
    public $description_en;
    public $description_fr;
    public $link_media_en;
    public $image_banner_en;
    public $link_media_fr;
    public $image_banner_fr;
    public $publication_date;
    public $last_update_date;
    public $event_start_date;
    public $event_end_date;
    public $location;
    public $status;


    public function get_db_table()
    {
        return 'events';
    }

    public function get_db_table_pk()
    {
        return 'id';
    }


}
