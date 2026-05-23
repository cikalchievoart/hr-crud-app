<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Employee_model $Employee_model
 * @property Department_model $Department_model
 * @property CI_Form_validation $form_validation
 * @property CI_Session $session
 * @property CI_Input $input
 */
class Employee extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('form_validation', 'session'));

        $this->load->model(array('Employee_model', 'Department_model'));
    }


    public function tampilkan() // menampilkan halaman utama yang berisi data karyawan
    {

        $dept_filter = $this->input->get('dept_id');

        $data['employees'] = $this->Employee_model->get_all_employees($dept_filter);
        $data['departments'] = $this->Department_model->get_all_departments();
        $data['selected_dept'] = $dept_filter;

        $this->load->view('employee', $data);
    }


    public function store() // Memproses create data karyawan
    {
        // Menetapkan aturan validasi input
        $this->form_validation->set_rules('nik', 'NIK', 'required|numeric|exact_length[13]');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required|max_length[50]');
        $this->form_validation->set_rules('gender', 'Gender', 'required|in_list[male,female]');
        $this->form_validation->set_rules('dept_id', 'Department', 'required');
        $this->form_validation->set_rules('designation', 'Designation', 'required|max_length[50]');
        $this->form_validation->set_rules('birth_place', 'Birth Place', 'required|max_length[50]');
        $this->form_validation->set_rules('birth_date', 'Birth Date', 'required');
        $this->form_validation->set_rules('phone_no', 'Phone Number', 'required|numeric|min_length[10]|max_length[13]');
        $this->form_validation->set_rules('join_date', 'Joining Date', 'required');
        $this->form_validation->set_rules('join_end', 'End Date', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect($_SERVER['HTTP_REFERER']);
        } else {
            $nik = $this->input->post('nik');

            // Cek keunikan NIK secara manual
            if (!$this->Employee_model->is_nik_unique($nik)) {
                $this->session->set_flashdata('error', 'Failed to save data. NIK "' . $nik . '" is already registered!');
                redirect($_SERVER['HTTP_REFERER']);
            }

            // Mengambil input dan ubah string kosong ke NULL
            $fields = array('nik', 'full_name', 'dept_id', 'designation', 'gender', 'birth_place', 'birth_date', 'phone_no', 'join_date', 'join_end');
            $data_insert = array();

            foreach ($fields as $field) {
                $val = $this->input->post($field);
                $data_insert[$field] = ($val === '' || $val === null) ? null : $val;
            }

            $insert = $this->Employee_model->insert_employee($data_insert);

            if ($insert) {
                $this->session->set_flashdata('success', 'Employee "' . $data_insert['full_name'] . '" has been successfully added!');
            } else {
                $this->session->set_flashdata('error', 'Failed to save data to database.');
            }

            redirect($_SERVER['HTTP_REFERER']);
        }
    }


    public function update($id) // Update data karyawan
    {
        $this->form_validation->set_rules('nik', 'NIK', 'required|numeric|exact_length[13]');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required|max_length[50]');
        $this->form_validation->set_rules('gender', 'Gender', 'required|in_list[male,female]');
        $this->form_validation->set_rules('dept_id', 'Department', 'required');
        $this->form_validation->set_rules('designation', 'Designation', 'required|max_length[50]');
        $this->form_validation->set_rules('birth_place', 'Birth Place', 'required|max_length[50]');
        $this->form_validation->set_rules('birth_date', 'Birth Date', 'required');
        $this->form_validation->set_rules('phone_no', 'Phone Number', 'required|numeric|min_length[10]|max_length[13]');
        $this->form_validation->set_rules('join_date', 'Joining Date', 'required');
        $this->form_validation->set_rules('join_end', 'End Date', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect($_SERVER['HTTP_REFERER']);
        } else {
            $nik = $this->input->post('nik');

            // Cek keunikan NIK secara manual dengan mengecualikan ID karyawan
            if (!$this->Employee_model->is_nik_unique($nik, $id)) {
                $this->session->set_flashdata('error', 'Failed to update data. NIK "' . $nik . '" is already registered to another employee!');
                redirect($_SERVER['HTTP_REFERER']);
            }

            // Input dan ubah string kosong ke NULL
            $fields = array('nik', 'full_name', 'dept_id', 'designation', 'gender', 'birth_place', 'birth_date', 'phone_no', 'join_date', 'join_end');
            $data_update = array();

            foreach ($fields as $field) {
                $val = $this->input->post($field);
                $data_update[$field] = ($val === '' || $val === null) ? null : $val;
            }

            $update = $this->Employee_model->update_employee($id, $data_update);

            if ($update) {
                $this->session->set_flashdata('success', 'Employee "' . $data_update['full_name'] . '" has been successfully updated!');
            } else {
                $this->session->set_flashdata('error', 'Failed to update data.');
            }

            redirect($_SERVER['HTTP_REFERER']);
        }
    }


    public function delete($id) // menghapus data karyawan
    {
        if (!empty($id)) {
            $delete = $this->Employee_model->delete_employee($id);

            if ($delete) {
                $this->session->set_flashdata('success', 'Employee data has been successfully deleted!');
            } else {
                $this->session->set_flashdata('error', 'Failed to delete employee data.');
            }
        }

        redirect($_SERVER['HTTP_REFERER']);
    }
}
