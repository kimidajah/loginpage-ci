<?php
class Auth extends CI_Controller {
    public function login() {
        $this->load->view('login');
    }

    public function process_login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $this->load->model('UserModel');

        $user = $this->UserModel->login($username, $password);
        if ($user) {
            // Berhasil login
            $this->session->set_userdata('user', $user);
            redirect('dashboard'); // Ganti dengan halaman setelah login
        } else {
            // Gagal login
            $this->session->set_flashdata('error', 'Username atau password salah');
            redirect('auth/login');
        }
    }
}
?>
