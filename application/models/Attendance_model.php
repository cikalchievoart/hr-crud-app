<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attendance_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // mengambil seluruh data attendance dengan LEFT JOIN ke employee
    public function get_all_attendances($employee_id = null)
    {
        $this->db->select('attendance.*, employee.full_name, employee.nik');
        $this->db->from('attendance');
        $this->db->join('employee', 'attendance.employee_id = employee.id', 'left');

        if (!empty($employee_id)) {
            $this->db->where('attendance.employee_id', $employee_id);
        }

        $this->db->order_by('attendance.time_in', 'DESC');
        return $this->db->get()->result_array();
    }

    // memasukkan data attendance secara batch (bulk insert) ke database
    public function insert_batch_attendance($data)
    {
        return $this->db->insert_batch('attendance', $data);
    }

    // mengambil data employee untuk mapping saat import Excel
    public function get_employee_map_by_nik()
    {
        $employees = $this->db->select('id, nik')->get('employee')->result_array();
        $map = array();
        foreach ($employees as $emp) {
            $map[$emp['nik']] = $emp['id'];
        }
        return $map;
    }

    // mengambil seluruh employee untuk dropdown filter
    public function get_all_employees_for_filter()
    {
        return $this->db->select('id, nik, full_name')
            ->order_by('full_name', 'ASC')
            ->get('employee')
            ->result_array();
    }
}
