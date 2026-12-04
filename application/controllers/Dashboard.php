<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Proteksi halaman: jika belum login, kembalikan ke halaman login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
        }
    }

    public function index() {
        $this->load->view('dashboard/index');
    }
}