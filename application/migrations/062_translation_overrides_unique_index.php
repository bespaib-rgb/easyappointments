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

class Migration_Translation_overrides_unique_index extends EA_Migration
{
    /**
     * Upgrade method.
     */
    public function up(): void
    {
        if (!$this->db->table_exists('translation_overrides')) {
            return;
        }

        $table = $this->db->dbprefix('translation_overrides');

        $indexes = $this->db->query('SHOW INDEX FROM `' . $table . '`')->result_array();

        $has_language_key = false;
        $has_ux = false;

        foreach ($indexes as $index) {
            if (($index['Key_name'] ?? '') === 'language_key') {
                $has_language_key = true;
            }

            if (($index['Key_name'] ?? '') === 'ux_translation_overrides_language_key') {
                $has_ux = true;
            }
        }

        if ($has_language_key) {
            $this->db->query('ALTER TABLE `' . $table . '` DROP INDEX `language_key`');
        }

        if (!$has_ux) {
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
        if (!$this->db->table_exists('translation_overrides')) {
            return;
        }

        $table = $this->db->dbprefix('translation_overrides');

        $this->db->query('ALTER TABLE `' . $table . '` DROP INDEX `ux_translation_overrides_language_key`');
        $this->db->query(
            'ALTER TABLE `' . $table . '` ADD KEY `language_key` (`language`, `key`)',
        );
    }
}
