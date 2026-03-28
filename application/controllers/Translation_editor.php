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
 * Translation editor controller (admin-only).
 *
 * @package Controllers
 */
class Translation_editor extends EA_Controller
{
    /**
     * Translation_editor constructor.
     */
    public function __construct()
    {
        parent::__construct();

        $this->load->model('translation_overrides_model');
        $this->load->library('accounts');
    }

    /**
     * Render the translation editor page.
     */
    public function index(): void
    {
        session(['dest_url' => site_url('translation_editor')]);

        $user_id = session('user_id');

        if (cannot('view', PRIV_SYSTEM_SETTINGS)) {
            if ($user_id) {
                abort(403, 'Forbidden');
            }

            redirect('login');

            return;
        }

        $english = [];
        $lang = &$english;
        require APPPATH . 'language/english/translations_lang.php';

        $russian = [];
        $lang = &$russian;
        require APPPATH . 'language/russian/translations_lang.php';

        $kazakh = [];
        $lang = &$kazakh;
        $kazakh_path = APPPATH . 'language/kazakh/translations_lang.php';
        if (is_file($kazakh_path)) {
            require $kazakh_path;
        }

        $all_keys = array_unique(array_merge(array_keys($english), array_keys($russian), array_keys($kazakh)));
        sort($all_keys, SORT_STRING);

        $overrides = $this->db->table_exists('translation_overrides')
            ? $this->translation_overrides_model->get_all_overrides()
            : [];

        $translation_rows = [];

        foreach ($all_keys as $translation_key) {
            $translation_rows[] = [
                'key' => $translation_key,
                'english' => $overrides['english'][$translation_key] ?? ($english[$translation_key] ?? ''),
                'russian' => $overrides['russian'][$translation_key] ?? ($russian[$translation_key] ?? ''),
                'kazakh' => $overrides['kazakh'][$translation_key] ?? ($kazakh[$translation_key] ?? ''),
            ];
        }

        $role_slug = session('role_slug');

        script_vars([
            'user_id' => $user_id,
            'role_slug' => $role_slug,
        ]);

        html_vars([
            'page_title' => lang('translations'),
            'active_menu' => PRIV_SYSTEM_SETTINGS,
            'user_display_name' => $this->accounts->get_user_display_name($user_id),
            'translation_rows' => $translation_rows,
            'can_edit_translations' => can('edit', PRIV_SYSTEM_SETTINGS),
        ]);

        $this->load->view('pages/translation_editor');
    }

    /**
     * Save a single translation override (AJAX).
     */
    public function save(): void
    {
        try {
            if (cannot('edit', PRIV_SYSTEM_SETTINGS)) {
                throw new RuntimeException('You do not have the required permissions for this task.');
            }

            if (!$this->db->table_exists('translation_overrides')) {
                throw new RuntimeException('Translation overrides table is not available. Run database migrations.');
            }

            $language = request('language', '');
            $key = request('key', '');
            $value = request('value', '');

            $allowed = ['english', 'russian', 'kazakh'];

            if (!in_array($language, $allowed, true)) {
                throw new InvalidArgumentException('Invalid language.');
            }

            if ($key === '' || !preg_match('/^[a-zA-Z0-9_]+$/', $key)) {
                throw new InvalidArgumentException('Invalid translation key.');
            }

            $this->translation_overrides_model->save_override($language, $key, (string) $value);

            json_response(['success' => true]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }
}
