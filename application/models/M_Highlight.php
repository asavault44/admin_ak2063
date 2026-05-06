<?php

class M_Highlight extends MY_Model
{

    public $id;
    public $title_en;
    public $title_fr;
    public $description_en;
    public $description_fr;
    public $learn_more_link;
    public $registration_link;
    public $download_link;
    public $learn_more_link_fr;
    public $registration_link_fr;
    public $download_link_fr;
    public $image_banner_en;
    public $image_banner_fr;
    public $publication_date;
    public $last_update_date;

    public function get_db_table()
    {
        return 'highlights';
    }

    public function get_db_table_pk()
    {
        return 'id';
    }


}
