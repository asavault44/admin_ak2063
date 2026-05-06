<?php

class M_Brochure extends MY_Model
{

    public $id;
    public $title;
    public $position;
    public $language;
    public $year;
    public $link;
    public $image_banner;
    public $publication_date;
    public $last_update_date;


    public function get_db_table()
    {
        return 'brochure';
    }

    public function get_db_table_pk()
    {
        return 'id';
    }

    public function getRankingColumn(){
        return 'position';
    }


}