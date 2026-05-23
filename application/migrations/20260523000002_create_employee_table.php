<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_employee_table extends CI_Migration
{

    public function up()
    {
        // Membuat tipe data untuk gender_enum ('male', 'female')
        $this->db->query("
            DO $$ 
            BEGIN 
                IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'gender_enum') THEN 
                    CREATE TYPE gender_enum AS ENUM ('male', 'female');
                END IF; 
            END $$;
        ");

        // Skema tabel employee, tanpa gender
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'UUID',
                'null' => FALSE
            ),
            'nik' => array(
                'type' => 'VARCHAR',
                'constraint' => '13',
                'null' => FALSE
            ),
            'full_name' => array(
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => FALSE
            ),
            'dept_id' => array(
                'type' => 'UUID',
                'null' => FALSE
            ),
            'designation' => array(
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => FALSE
            ),
            'birth_place' => array(
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => FALSE
            ),
            'birth_date' => array(
                'type' => 'DATE',
                'null' => FALSE
            ),
            'phone_no' => array(
                'type' => 'VARCHAR',
                'constraint' => '13',
                'null' => FALSE
            ),
            'join_date' => array(
                'type' => 'DATE',
                'null' => FALSE
            ),
            'join_end' => array(
                'type' => 'DATE',
                'null' => FALSE
            )
        ));

        // Meng-set primary key
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('employee');

        // Menambahkan kolom Gender secara manual menggunakan tipe ENUM 
        $this->db->query('ALTER TABLE "employee" ADD COLUMN "gender" gender_enum NOT NULL;');

        // Meng-set default value uuid_generate_v4()
        $this->db->query('ALTER TABLE "employee" ALTER COLUMN "id" SET DEFAULT uuid_generate_v4();');

        // Menambahkan constraint UNIQUE untuk NIK & FOREIGN KEY untuk Dept_id
        $this->db->query('ALTER TABLE "employee" ADD CONSTRAINT "uq_nik" UNIQUE ("nik");');
        $this->db->query('ALTER TABLE "employee" ADD CONSTRAINT "fk_employee_department" FOREIGN KEY ("dept_id") REFERENCES "department" ("id") ON DELETE CASCADE;');
    }

    public function down()
    {

        $this->dbforge->drop_table('employee');
        $this->db->query("DROP TYPE IF EXISTS gender_enum;"); // Menghapus tipe data enum di database
    }
}