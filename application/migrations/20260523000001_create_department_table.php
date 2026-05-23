<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_department_table extends CI_Migration
{

    public function up()
    {
        // 1. Pastikan ekstensi UUID di PostgreSQL sudah aktif
        $this->db->query('CREATE EXTENSION IF NOT EXISTS "uuid-ossp";');

        // 2. Definisi skema tabel Department
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'UUID',
                'null' => FALSE
            ),
            'dept_name' => array(
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => FALSE
            )
        ));

        // Set Primary Key
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('department');

        // Set default value uuid_generate_v4() secara aman lewat ALTER TABLE
        $this->db->query('ALTER TABLE "department" ALTER COLUMN "id" SET DEFAULT uuid_generate_v4();');
    }

    public function down()
    {
        $this->dbforge->drop_table('department');
    }
}
