<?php

class M_Blog extends MY_Model
{

    public $id;
    public $title_en;
    public $title_fr;
    public $content_en;
    public $content_fr;
    public $summary_en;
    public $summary_fr;
    public $author;
    public $image_banner;
    public $publication_date;
    public $last_update_date;


    public function get_db_table()
    {
        return 'blog';
    }

    public function get_db_table_pk()
    {
        return 'id';
    }


}
