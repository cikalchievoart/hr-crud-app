<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * @property Attendance_model $Attendance_model
 * @property CI_Form_validation $form_validation
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Upload $upload
 */
class Attendance extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('form_validation', 'session'));

        $this->load->model('Attendance_model');
    }


    public function tampilkan() // menampilkan data tabel attendance
    {

        $emp_filter = $this->input->get('employee_id');

        $data['attendances'] = $this->Attendance_model->get_all_attendances($emp_filter);
        $data['employees'] = $this->Attendance_model->get_all_employees_for_filter();
        $data['selected_employee'] = $emp_filter;

        $this->load->view('attendance', $data);
    }


    public function import() // mengimpor data attendance
    {
        // Konfigurasi upload file
        $config['upload_path'] = sys_get_temp_dir();
        $config['allowed_types'] = 'xlsx';
        $config['max_size'] = 5120;
        $config['file_name'] = 'attendance_import_' . time();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('excel_file')) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            redirect(base_url('attendance'));
            return;
        }

        $upload_data = $this->upload->data();
        $file_path = $upload_data['full_path'];

        try {
            // Membaca file Excel menggunakan PhpSpreadsheet
            $spreadsheet = IOFactory::load($file_path);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Mengambil header baris pertama lalu hapus dari data
            $header = array_shift($rows);

            // Normalisasi header ke lowercase dan trim
            $header = array_map(function ($col) {
                return strtolower(trim($col));
            }, $header);

            // Validasi kolom yang dibutuhkan
            $required_cols = array('employee_id', 'time_in', 'time_out');
            foreach ($required_cols as $col) {
                if (!in_array($col, $header)) {
                    $this->session->set_flashdata('error', 'Excel file format is invalid! Column "' . $col . '" not found. Required columns: employee_id, time_in, time_out.');
                    @unlink($file_path);
                    redirect(base_url('attendance'));
                    return;
                }
            }

            // Mengambil mapping NIK → UUID employee
            $employee_map = $this->Attendance_model->get_employee_map_by_nik();

            $preview_data = array();
            $errors = array();
            $row_num = 2; // Baris ke-2 di Excel

            foreach ($rows as $row) {
                // Membuat array asosiatif dari header
                $row_data = array_combine($header, $row);

                $nik = trim($row_data['employee_id']);
                $time_in = trim($row_data['time_in']);
                $time_out = trim($row_data['time_out']);

                // Mengskip baris kosong
                if (empty($nik) && empty($time_in) && empty($time_out)) {
                    $row_num++;
                    continue;
                }

                // Validasi NIK terdaftar di database
                $employee_id = isset($employee_map[$nik]) ? $employee_map[$nik] : null;
                $employee_name = '';

                if ($employee_id === null) {
                    $errors[] = 'Row ' . $row_num . ': NIK "' . $nik . '" not found in Employee database.';
                } else {
                    // Mengambil data nama employee
                    $all_employees = $this->Attendance_model->get_all_employees_for_filter();
                    foreach ($all_employees as $emp) {
                        if ($emp['id'] === $employee_id) {
                            $employee_name = $emp['full_name'];
                            break;
                        }
                    }
                }

                $preview_data[] = array(
                    'row_num' => $row_num,
                    'nik' => $nik,
                    'employee_id' => $employee_id,
                    'employee_name' => $employee_name,
                    'time_in' => $time_in,
                    'time_out' => $time_out,
                    'is_valid' => ($employee_id !== null)
                );

                $row_num++;
            }

            // Hapus file setelah dipreview
            @unlink($file_path);

            if (empty($preview_data)) {
                $this->session->set_flashdata('error', 'Excel file is empty or does not have valid data.');
                redirect(base_url('attendance'));
                return;
            }

            // Simpan data preview ke session untuk digunakan saat submit
            $this->session->set_userdata('attendance_preview', $preview_data);

            // Menampilkan halaman preview
            $data['preview_data'] = $preview_data;
            $data['errors'] = $errors;
            $data['total_rows'] = count($preview_data);
            $data['valid_rows'] = count(array_filter($preview_data, function ($r) {
                return $r['is_valid'];
            }));
            $this->load->view('attendance_preview', $data);

        } catch (Exception $e) {
            @unlink($file_path);
            $this->session->set_flashdata('error', 'Failed to read Excel file: ' . $e->getMessage());
            redirect(base_url('attendance'));
        }
    }


    public function submit_import() // simpan data preview ke database
    {
        $preview_data = $this->session->userdata('attendance_preview');

        if (empty($preview_data)) {
            $this->session->set_flashdata('error', 'No data available to import. Please upload Excel file first.');
            redirect(base_url('attendance'));
            return;
        }

        // Hanya ambil data yang valid (employee_id ditemukan)
        $data_to_insert = array();
        foreach ($preview_data as $row) {
            if ($row['is_valid']) {
                $insert_row = array(
                    'employee_id' => $row['employee_id'],
                    'time_in' => !empty($row['time_in']) ? $row['time_in'] : null,
                    'time_out' => !empty($row['time_out']) ? $row['time_out'] : null,
                );
                $data_to_insert[] = $insert_row;
            }
        }

        if (empty($data_to_insert)) {
            $this->session->set_flashdata('error', 'No data available to import.');
            redirect(base_url('attendance'));
            return;
        }

        $result = $this->Attendance_model->insert_batch_attendance($data_to_insert);

        if ($result) {
            $count = count($data_to_insert);
            $this->session->set_flashdata('success', $count . ' Attendance data has been successfully imported.');
        } else {
            $this->session->set_flashdata('error', 'Failed to save attendance data to database.');
        }

        // Hapus data preview dari session berlangsung
        $this->session->unset_userdata('attendance_preview');

        redirect(base_url('attendance'));
    }
}
