<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Core\Upload;
use App\Core\Validator;
use App\Models\User;
use RuntimeException;

/**
 * Module: Registration, Login and Logout.
 */
final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::homeFor(Auth::role()));
        }
        $this->view('auth/login');
    }

    public function login(): void
    {
        $error = Auth::attempt($this->post('email'), (string) ($_POST['password'] ?? ''));
        if ($error !== null) {
            $this->back('login', $error);
        }
        // Role based redirect: each role lands on its own homepage.
        $this->redirect(Auth::homeFor(Auth::role()));
    }

    public function logout(): void
    {
        Auth::logout();
        session_start();                       // fresh session so the flash message can be shown
        Flash::add('success', 'You have been logged out.');
        $this->redirect('login');
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::homeFor(Auth::role()));
        }
        $this->view('auth/register');
    }

    /**
     * Requirements covered: full name, address, birthdate and valid ID are required;
     * password >= 8 characters; no duplicate resident (name + birthdate).
     */
    public function register(): void
    {
        $name      = $this->post('full_name');
        $email     = strtolower($this->post('email'));
        $address   = $this->post('address');
        $birthdate = $this->post('birthdate');
        $password  = (string) ($_POST['password'] ?? '');
        $confirm   = (string) ($_POST['password_confirm'] ?? '');

        if (!Validator::length($name, 3, 120)) {
            $this->back('register', 'Please enter your full name (3 to 120 characters).');
        }
        if (!Validator::email($email)) {
            $this->back('register', 'Please enter a valid email address.');
        }
        if (User::emailExists($email)) {
            $this->back('register', 'That email address is already registered.');
        }
        if (!Validator::length($address, 5, 255)) {
            $this->back('register', 'Please enter your complete address (include your purok or street).');
        }
        if (!Validator::date($birthdate) || $birthdate > date('Y-m-d') || $birthdate < date('Y-m-d', strtotime('-120 years'))) {
            $this->back('register', 'Please enter a valid birthdate.');
        }
        if (strlen($password) < 8) {
            $this->back('register', 'Your password must be at least 8 characters long.');
        }
        if ($password !== $confirm) {
            $this->back('register', 'The two passwords do not match.');
        }
        if (User::duplicateResident($name, $birthdate)) {
            $this->back('register', 'A resident with the same name and birthdate is already registered. Please contact the barangay hall if this is a mistake.');
        }
        if (!Upload::has($_FILES['valid_id'] ?? null)) {
            $this->back('register', 'Please upload a photo or PDF of a valid ID.');
        }

        try {
            $idPath = Upload::store($_FILES['valid_id'], 'ids');
        } catch (RuntimeException $e) {
            $this->back('register', $e->getMessage());
        }

        User::createResident([
            'full_name'     => $name,
            'email'         => $email,
            'password'      => password_hash($password, PASSWORD_DEFAULT),
            'address'       => $address,
            'birthdate'     => $birthdate,
            'valid_id_path' => $idPath,
        ]);

        Flash::add('success', 'Registration received. Barangay staff will verify your ID. You can log in now to check your status.');
        $this->redirect('login');
    }
}
