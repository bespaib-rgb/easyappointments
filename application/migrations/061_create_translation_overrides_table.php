<?php defined('BASEPATH') or exit('No direct script access allowed');

/* ----------------------------------------------------------------------------
 * Easy!Appointments - Online Appointment Scheduler
 *
 * @package     EasyAppointments
 * @author      A.Tselegidis <alextselegidis@gmail.com>
 * @copyright   Copyright (c) Alex Tselegidis
 * @license     https://opensource.org/licenses/GPL-3.0 - GPLv3
 * @link        https://easyappointments.org
 * @since       v1.5.0
 * ---------------------------------------------------------------------------- */

class Migration_Create_translation_overrides_table extends EA_Migration
{
    /**
     * Upgrade method.
     */
    public function up(): void
    {
        if (!$this->db->table_exists('translation_overrides')) {
            $this->dbforge->add_field([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'auto_increment' => true,
                ],
                'language' => [
                    'type' => 'VARCHAR',
                    'constraint' => '256',
                    'null' => false,
                ],
                'key' => [
                    'type' => 'VARCHAR',
                    'constraint' => '256',
                    'null' => false,
                ],
                'value' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
            ]);

            $this->dbforge->add_key('id', true);

            $this->dbforge->create_table('translation_overrides', true, ['engine' => 'InnoDB']);

            // dbforge composite unique is not reliably UNIQUE on all drivers; enforce explicitly.
            $table = $this->db->dbprefix('translation_overrides');
            $this->db->query(
                'ALTER TABLE `' .
                    $table .
                    '` ADD UNIQUE KEY `ux_translation_overrides_language_key` (`language`, `key`)',
            );
        }
    }

    /**
     * Downgrade method.
     */
    public function down(): void
    {
        if ($this->db->table_exists('translation_overrides')) {
            $this->dbforge->drop_table('translation_overrides');
        }
    }
}
