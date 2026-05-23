<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Department_model $Department_model
 * @property CI_Form_validation $form_validation
 * @property CI_Session $session
 * @property CI_Input $input
 */
class Department extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->helper(array('url', 'form'));
        $this->load->library(array('form_validation', 'session'));

        // Load class model
        $this->load->model('Department_model');
    }


    public function tampilkan() // Menampilkan data
    {
        $data['departments'] = $this->Department_model->get_all_departments();

        // Memanggil view department
        $this->load->view('department', $data);
    }

    public function store() // Menyimpan data
    {
        $this->form_validation->set_rules(
            'dept_name',
            'Department Name',
            'required|max_length[50]',
            array(
                'required' => 'Department name cannot be empty!',
                'max_length' => 'Department name maximum 50 characters!'
            )
        );

        if ($this->form_validation->run() == FALSE) {
            $this->tampilkan();
        } else {
            $dept_name = $this->input->post('dept_name');

            $data_insert = array(
                'dept_name' => $dept_name
            );

            $insert = $this->Department_model->insert_department($data_insert);

            if ($insert) {
                $this->session->set_flashdata('success', 'Department "' . $dept_name . '" added successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to save data to database.');
            }

            // Kembali ke halaman sebelumnya
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function update($id) // Mengupdate data (parameter id otomatis dari URL segmen (UUID string))
    {
        $this->form_validation->set_rules(
            'dept_name',
            'Department Name',
            'required|max_length[50]',
            array(
                'required' => 'Department name cannot be empty!',
                'max_length' => 'Department name maximum 50 characters!'
            )
        );

        if ($this->form_validation->run() == FALSE) {
            $this->tampilkan();
        } else {
            $dept_name = $this->input->post('dept_name');

            // Data baru yang akan di update
            $data_update = array(
                'dept_name' => $dept_name
            );

            // Eksekusi update data
            $update = $this->Department_model->update_department($id, $data_update);

            if ($update) {
                $this->session->set_flashdata('success', 'Department successfully updated to "' . $dept_name . '"!');
            } else {
                $this->session->set_flashdata('error', 'Failed to update data.');
            }

            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function delete($id) // Menghapus data
    {
        if (!empty($id)) {
            $delete = $this->Department_model->delete_department($id);

            if ($delete) {
                $this->session->set_flashdata('success', 'Department successfully deleted!');
            } else {
                $this->session->set_flashdata('error', 'Failed to delete department data or data is related to Employee.');
            }
        }

        redirect($_SERVER['HTTP_REFERER']);
    }
}