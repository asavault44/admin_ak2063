<?php

class M_Job extends MY_Model
{

    public $id;
    public $title_en;
    public $title_fr;
    public $type;
    public $location;
    public $deadline;
    public $job_desc;
    public $publication_date;
    public $last_update_date;


    public function get_db_table()
    {
        return 'job';
    }

    public function get_db_table_pk()
    {
        return 'id';
    }


}
