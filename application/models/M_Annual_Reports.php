<?php

class M_Annual_Reports extends MY_Model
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
    public $link;
    public $publication_date;
    public $last_update_date;


    public function get_db_table()
    {
        return 'annual_reports';
    }

    public function get_db_table_pk()
    {
        return 'id';
    }


}