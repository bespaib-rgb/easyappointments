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

/**
 * Translation overrides model.
 *
 * Stores per-language overrides for UI translation strings.
 *
 * @package Models
 */
class Translation_overrides_model extends CI_Model
{
    /**
     * Get all overrides for a language as key => value.
     *
     * @param string $language Language folder name (e.g. english, russian, kazakh).
     *
     * @return array<string, string>
     */
    public function get_overrides(string $language): array
    {
        $rows = $this->db
            ->get_where('translation_overrides', ['language' => $language])
            ->result_array();

        $out = [];

        foreach ($rows as $row) {
            $out[$row['key']] = $row['value'];
        }

        return $out;
    }

    /**
     * Insert or update a single override.
     *
     * @param string $language Language folder name.
     * @param string $key Translation key.
     * @param string $value Translation value.
     */
    public function save_override(string $language, string $key, string $value): void
    {
        $existing = $this->db
            ->get_where('translation_overrides', [
                'language' => $language,
                'key' => $key,
            ])
            ->row_array();

        if (!empty($existing)) {
            $this->db->where('id', (int) $existing['id']);
            $this->db->update('translation_overrides', ['value' => $value]);
        } else {
            $this->db->insert('translation_overrides', [
                'language' => $language,
                'key' => $key,
                'value' => $value,
            ]);
        }
    }

    /**
     * Get all overrides grouped by language.
     *
     * @return array<string, array<string, string>>
     */
    public function get_all_overrides(): array
    {
        $rows = $this->db->get('translation_overrides')->result_array();

        $grouped = [];

        foreach ($rows as $row) {
            $lang = $row['language'];
            if (!isset($grouped[$lang])) {
                $grouped[$lang] = [];
            }
            $grouped[$lang][$row['key']] = $row['value'];
        }

        return $grouped;
    }

    /**
     * Delete an override by primary key.
     *
     * @param int $id Row id.
     */
    public function delete_override(int $id): void
    {
        $this->db->delete('translation_overrides', ['id' => $id]);
    }
}
