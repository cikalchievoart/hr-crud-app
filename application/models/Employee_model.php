<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // mengambil seluruh data karyawan dari tabel employee dengan melakukan LEFT JOIN 
    public function get_all_employees($dept_id = null)
    {
        $this->db->select('employee.*, department.dept_name');
        $this->db->from('employee');
        $this->db->join('department', 'employee.dept_id = department.id', 'left');

        if (!empty($dept_id)) {
            $this->db->where('employee.dept_id', $dept_id);
        }

        $this->db->order_by('employee.full_name', 'ASC');
        return $this->db->get()->result_array();
    }

    // mengambil data detail karyawan dari id
    public function get_employee_by_id($id)
    {
        $this->db->select('employee.*, department.dept_name');
        $this->db->from('employee');
        $this->db->join('department', 'employee.dept_id = department.id', 'left');
        $this->db->where('employee.id', $id);
        return $this->db->get()->row_array();
    }

    // Menambahkan data karyawan
    public function insert_employee($data)
    {
        return $this->db->insert('employee', $data);
    }

    // Update data karyawan berdasarkan id UUID
    public function update_employee($id, $data)
    {
        return $this->db->where('id', $id)
            ->update('employee', $data);
    }

    // Menghapus data karyawan
    public function delete_employee($id)
    {
        return $this->db->where('id', $id)
            ->delete('employee');
    }

    // Pemeriksanan Unique id pada NIK
    public function is_nik_unique($nik, $exclude_id = null)
    {
        $this->db->where('nik', $nik);
        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }
        $count = $this->db->count_all_results('employee');
        return $count === 0;
    }
}
