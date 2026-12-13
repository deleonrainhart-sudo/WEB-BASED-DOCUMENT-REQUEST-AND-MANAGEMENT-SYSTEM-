<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

/** "/" sends visitors to their role based homepage (or the login page). */
final class HomeController extends Controller
{
    public function index(): void
    {
        $this->redirect(Auth::check() ? Auth::homeFor(Auth::role()) : 'login');
    }
}
