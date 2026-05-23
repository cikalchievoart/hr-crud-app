<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_attendance_table extends CI_Migration
{

    public function up()
    {
        // skema tabel Attendance
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'UUID',
                'null' => FALSE
            ),
            'employee_id' => array(
                'type' => 'UUID',
                'null' => FALSE
            ),
            'time_in' => array(
                'type' => 'TIMESTAMP',
                'null' => TRUE
            ),
            'time_out' => array(
                'type' => 'TIMESTAMP',
                'null' => TRUE
            )
        ));

        // Set Primary Key
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('attendance');

        // Set default value uuid_generate_v4() lewat ALTER TABLE
        $this->db->query('ALTER TABLE "attendance" ALTER COLUMN "id" SET DEFAULT uuid_generate_v4();');

        // Menambahkan foreign key constraint ke tabel Employee
        $this->db->query('ALTER TABLE "attendance" ADD CONSTRAINT "fk_attendance_employee" FOREIGN KEY ("employee_id") REFERENCES "employee" ("id") ON DELETE CASCADE;');
    }

    public function down()
    {
        $this->dbforge->drop_table('attendance');
    }
}