<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('migration');
    }

    public function index()
    {
        if ($this->migration->current() === FALSE) {
            show_error($this->migration->error_string());
        } else {
            echo "Migration successfully executed. Department, Employee, and Attendance tables have been created in PostgreSQL.";
        }
    }

    public function reset()
    {
        $this->load->database();
        $this->db->query('DROP TABLE IF EXISTS "attendance" CASCADE;');
        $this->db->query('DROP TABLE IF EXISTS "employee" CASCADE;');
        $this->db->query('DROP TABLE IF EXISTS "department" CASCADE;');
        $this->db->query('DROP TYPE IF EXISTS gender_enum CASCADE;');
        $this->db->query('DROP TABLE IF EXISTS "migrations" CASCADE;');

        echo "Database successfully wiped! Click <a href='" . base_url('migrate') . "'>here</a> to rebuild tables.";
    }
}