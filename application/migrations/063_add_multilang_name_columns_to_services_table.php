<?php defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_multilang_name_columns_to_services_table extends EA_Migration
{
    /**
     * Upgrade method.
     */
    public function up(): void
    {
        if (!$this->db->field_exists('name_ru', 'services')) {
            $fields = [
                'name_ru' => [
                    'type' => 'VARCHAR',
                    'constraint' => '256',
                    'null' => true,
                    'after' => 'name',
                ],
                'name_kk' => [
                    'type' => 'VARCHAR',
                    'constraint' => '256',
                    'null' => true,
                    'after' => 'name_ru',
                ],
            ];

            $this->dbforge->add_column('services', $fields);
        }
    }

    /**
     * Downgrade method.
     */
    public function down(): void
    {
        if ($this->db->field_exists('name_ru', 'services')) {
            $this->dbforge->drop_column('services', 'name_ru');
        }

        if ($this->db->field_exists('name_kk', 'services')) {
            $this->dbforge->drop_column('services', 'name_kk');
        }
    }
}
