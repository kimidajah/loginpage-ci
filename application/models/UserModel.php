<?php
class UserModel extends CI_Model {
    public function login($username, $password) {
        $this->db->where('username', $username);
        $user = $this->db->get('users')->row_array();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
?>
