<?php

class Reset_password extends Controller
{
    public function index()
    {
        $user = new User();
        $errors = array();

        // 1. Semak jika user sudah login (Case: Paksa Tukar)
        // Jika tidak login, ini mungkin case "Lupa Password" biasa
        $is_logged_in = Auth::logged_in();

        if ($_SERVER['REQUEST_METHOD'] == "POST") {

            // Validasi Server-Side (Backup kepada JavaScript anda)
            $password = $_POST['password'] ?? '';
            $retype_password = $_POST['retype_password'] ?? '';

            if ($password !== $retype_password) {
                $errors['password'] = "Kata laluan tidak sepadan.";
            } elseif ($password === 'welcom2024') {
                $errors['password'] = "Anda tidak dibenarkan menggunakan kata laluan sementara.";
            } else {

                // Ambil ID user dari Session (kerana mereka sudah login)
                $id = Auth::getid();

                if ($id) {
                    // 2. Kemaskini Database
                    // Set password baru dan tukar flag password_expired ke 0
                    $user->update($id, [
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'password_expired' => 0
                    ]);

                    // 3. AUTO LOGOUT
                    // Kita buang session supaya user terpaksa login semula dengan pass baru
                    Auth::logout();

                    // 4. Redirect ke Login dengan parameter sukses
                    $this->redirect('/login?reset=success');
                    die();
                }
            }
        }

        // Paparkan View Reset Password yang anda buat tadi
        $this->view('reset_password', [
            'errors' => $errors,
            'is_logged_in' => $is_logged_in
        ]);
    }
}
