<?php
/**
 * Hook autentikasi & otorisasi SIAP (post_controller_constructor).
 *
 * Aturan:
 *  1. Route di $public  -> boleh tanpa login.
 *  2. Route di $blocked -> selalu 404 (fungsi test / berbahaya).
 *  3. Selain itu wajib login + session unik (tabel user_session).
 *  4. Route di $adminOnly / controller di $adminControllers -> hanya admin (hak_akses.is_admin).
 *  5. Route yang terdaftar di tabel `modul` -> user wajib punya hak (kolom hak_akses.<inisial> = true).
 */
class Authenticate
{
    private $CI;

    /** Route publik: controller/method (huruf kecil). */
    private $public = array(
        'siap/index', 'siap/home',
        'login/user_login_process', 'login/logout',
        'my404/index',
        // integrasi timbangan & barcode
        'tool/get_weight', 'tool/insert_weight', 'tool/barcode',
    );

    /** Fungsi test / berbahaya: selalu ditolak. */
    private $blocked = array(
        'tool/truncate_schema', 'tool/test_dump', 'tool/alter_table_akses',
        'tool/test2', 'tool/test_comm_read', 'tool/test_comm_write',
        'tool/email', 'tool/email_dadakan', 'tool/insert_master_suplier',
        'tool/test_coding', 'tool/test_coding2', 'tool/testamount', 'tool/loop', 'tool/showderet',
        'payroll/test_pajak',
        'login/user_registration_show',
    );

    /** Controller yang seluruhnya khusus admin, kecuali yang ada di $adminExceptions. */
    private $adminControllers = array('tool');

    /** Method tool yang dipakai halaman biasa (cukup login). */
    private $adminExceptions = array(
        'tool/get_image_cctv', 'tool/proses_kontrak_borongan', 'tool/cetak_kontrak_borongan',
        'tool/upload_harga', 'tool/insert_grafik_panen', 'tool/proses_insert_grafik_panen',
        'tool/get_weight_spb', 'tool/get_weight_from_server', 'tool/fotoborongan', 'tool/getamount',
    );

    /** Method khusus admin di controller lain. */
    private $adminOnly = array(
        'setup/register_user', 'setup/detail_user', 'setup/detail_info_user', 'setup/delete_user',
        'setup/entry_user_data', 'setup/edit_user_data', 'setup/session_login', 'setup/session_open',
        'setup/setup_lokasi', 'setup/proses_lokasi', 'setup/import_db', 'setup/upload_db', 'setup/dumpsql',
        'setup/setup_modul', 'setup/proses_modul', 'setup/buka_transaksi', 'setup/form_buka_transaksi',
        'setup/proses_buka_trans', 'setup/get_buka_trans', 'setup/editformbuka', 'setup/get_modul',
        'setup/setup_cctv', 'setup/proses_cctv', 'setup/proses_pt',
    );

    function __construct()
    {
        $this->CI =& get_instance();
        if (!isset($this->CI->session)) {
            $this->CI->load->library('session');
        }
    }

    function loginCheck()
    {
        if (session_id() === '') {
            @session_start();
        }
        $controller = strtolower($this->CI->router->fetch_class());
        $method     = strtolower($this->CI->router->fetch_method());
        $route      = $controller . '/' . $method;

        if (in_array($route, $this->blocked, true)) {
            show_404($route);
        }
        if (in_array($route, $this->public, true)) {
            return;
        }

        // --- 1. Wajib login ---
        $login = $this->CI->session->userdata('logged_in');
        if (empty($login['npk'])) {
            $this->deny('Sesi Anda sudah berakhir, silakan login kembali.', 401);
        }

        // --- 2. Session unik (satu user hanya boleh login di satu tempat) ---
        // Kolom session_id berisi token login acak (lihat user->login()).
        $token = isset($login['token']) ? (string) $login['token'] : '';
        $q = $this->CI->db->query(
            "SELECT 1 FROM user_session WHERE trim(npk) = ? AND trim(session_id) = ?",
            array(trim($login['npk']), $token)
        );
        if ($q->num_rows() < 1) {
            $this->CI->session->unset_userdata('logged_in');
            $this->CI->session->unset_userdata('session_hak');
            $this->deny('Akun Anda sedang dipakai login di perangkat lain.', 401);
        }

        // --- 3. Hak akses ---
        $hak = $this->hakAkses((int) $login['iduser']);
        $isAdmin = isset($hak['is_admin']) && $this->isTrue($hak['is_admin']);
        if ($isAdmin) {
            return;
        }

        $needAdmin = in_array($route, $this->adminOnly, true)
            || (in_array($controller, $this->adminControllers, true) && !in_array($route, $this->adminExceptions, true));
        if ($needAdmin) {
            $this->deny('Halaman ini hanya untuk administrator.', 403);
        }

        // Profil sendiri saja
        if ($route === 'setup/detail_info_personal') {
            $id = $this->CI->uri->segment(3);
            if ($id !== false && $id !== '' && (int) $id !== (int) $login['iduser']) {
                $this->deny('Anda hanya boleh melihat profil Anda sendiri.', 403);
            }
        }

        // Route yang terdaftar sebagai menu di tabel modul
        $inisial = $this->modulInisial($route, $controller);
        if ($inisial !== null && !(isset($hak[$inisial]) && $this->isTrue($hak[$inisial]))) {
            $this->deny('Anda tidak memiliki hak akses ke menu ini.', 403);
        }
    }

    private function isTrue($v)
    {
        return $v === true || $v === 't' || $v === '1' || $v === 1;
    }

    private function hakAkses($userId)
    {
        $q = $this->CI->db->query("SELECT * FROM hak_akses WHERE user_id = ? LIMIT 1", array($userId));
        return $q->num_rows() ? $q->row_array() : array();
    }

    /** Cari inisial hak untuk route menu. Index controller ("payroll") dicocokkan juga. */
    private function modulInisial($route, $controller)
    {
        $q = $this->CI->db->query(
            "SELECT trim(inisial) AS inisial FROM modul WHERE lower(trim(controller)) IN (?, ?) LIMIT 1",
            array($route, $route === $controller . '/index' ? $controller : $route)
        );
        return $q->num_rows() ? $q->row()->inisial : null;
    }

    private function deny($message, $status)
    {
        $isAjax = $this->CI->input->is_ajax_request();
        if ($status === 401 && !$isAjax) {
            redirect(site_url('siap'));
        }
        set_status_header($status);
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(array('status' => false, 'message' => $message));
        } else {
            echo $this->CI->load->view('errors_access', array('message' => $message, 'status' => $status), true);
        }
        exit;
    }
}
