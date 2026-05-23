<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Department_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Mengambil seluruh data dari tabel department
    public function get_all_departments()
    {
        return $this->db->order_by('dept_name', 'ASC')
            ->get('department')
            ->result_array();
    }

    // Menambahkan data department baru
    public function insert_department($data)
    {
        return $this->db->insert('department', $data);
    }

    // Update data departemen berdasarkan ID UUID
    public function update_department($id, $data)
    {
        return $this->db->where('id', $id)
            ->update('department', $data);
    }


    // Menghapus data departemen berdasarkan ID UUID
    public function delete_department($id)
    {
        return $this->db->where('id', $id)
            ->delete('department');
    }
}