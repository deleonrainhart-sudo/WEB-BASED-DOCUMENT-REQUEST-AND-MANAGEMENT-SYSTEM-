<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Controller;
use App\Core\Flash;
use App\Core\Upload;
use App\Core\Validator;
use App\Models\DocRequest;
use App\Models\DocumentType;
use App\Models\User;
use RuntimeException;

/**
 * Resident modules: Dashboard, Profile, Submit Request, Request History / Tracking, Cancel Request.
 * Route group: /resident/*  (role "resident" only, enforced by the Router).
 */
final class ResidentController extends Controller
{
    private const MAX_ATTACHMENTS = 3;   // 3 files x 2 MB stays below XAMPP's 8 MB post_max_size

    /** Resident homepage. */
    public function dashboard(): void
    {
        $user = Auth::user();
        $this->view('resident/dashboard', [
            'user'   => $user,
            'counts' => DocRequest::countsByStatus((int) $user['user_id']),
            'recent' => DocRequest::search(['user_id' => $user['user_id']], 1, 5)['rows'],
        ]);
    }

    public function profile(): void
    {
        $this->view('resident/profile', ['user' => Auth::user()]);
    }

    /** Requirement: a resident can update their own profile details. */
    public function updateProfile(): void
    {
        $user      = Auth::user();
        $id        = (int) $user['user_id'];
        $name      = $this->post('full_name');
        $address   = $this->post('address');
        $birthdate = $this->post('birthdate');

        if (!Validator::length($name, 3, 120)) {
            $this->back('resident/profile', 'Please enter your full name (3 to 120 characters).');
        }
        if (!Validator::length($address, 5, 255)) {
            $this->back('resident/profile', 'Please enter your complete address.');
        }
        if (!Validator::date($birthdate) || $birthdate > date('Y-m-d')) {
            $this->back('resident/profile', 'Please enter a valid birthdate.');
        }
        if (User::duplicateResident($name, $birthdate, $id)) {
            $this->back('resident/profile', 'Another resident with the same name and birthdate already exists.');
        }

        $newPassword = (string) ($_POST['new_password'] ?? '');
        if ($newPassword !== '') {
            if (!password_verify((string) ($_POST['current_password'] ?? ''), $user['password'])) {
                $this->back('resident/profile', 'Your current password is incorrect.');
            }
            if (strlen($newPassword) < 8) {
                $this->back('resident/profile', 'The new password must be at least 8 characters long.');
            }
            if ($newPassword !== (string) ($_POST['new_password_confirm'] ?? '')) {
                $this->back('resident/profile', 'The new passwords do not match.');
            }
        }

        $newIdPath = null;
        if (Upload::has($_FILES['valid_id'] ?? null)) {
            try {
                $newIdPath = Upload::store($_FILES['valid_id'], 'ids');
            } catch (RuntimeException $e) {
                $this->back('resident/profile', $e->getMessage());
            }
        }

        User::updateProfile($id, ['full_name' => $name, 'address' => $address, 'birthdate' => $birthdate]);
        if ($newPassword !== '') {
            User::updatePassword($id, password_hash($newPassword, PASSWORD_DEFAULT));
        }
        if ($newIdPath !== null) {
            Upload::delete($user['valid_id_path']);
            User::updateValidId($id, $newIdPath);
        }

        Flash::add('success', 'Your profile has been updated.');
        $this->redirect('resident/profile');
    }

    /** Request history with status filter and pagination. */
    public function requests(): void
    {
        $perPage = (int) Config::get('app.per_page', 10);
        $page    = current_page();
        $status  = $this->query('status');
        $result  = DocRequest::search(
            ['user_id' => Auth::id(), 'status' => $status],
            $page,
            $perPage
        );
        $this->view('resident/requests', [
            'rows' => $result['rows'], 'total' => $result['total'],
            'page' => $page, 'perPage' => $perPage, 'status' => $status,
        ]);
    }

    /** The "new request" form (only for verified residents). */
    public function create(): void
    {
        $user = Auth::user();
        $this->view('resident/request_new', [
            'user'  => $user,
            'types' => DocumentType::all(true),
        ]);
    }

    /**
     * Requirements: only verified accounts can submit; one document type per request;
     * the required attachments are uploaded with the form.
     */
    public function store(): void
    {
        $user = Auth::user();
        if ($user['verification_status'] !== 'verified') {
            $this->back('resident/requests/new', 'Your account must be verified by barangay staff before you can submit a request.');
        }

        $typeId  = (int) ($_POST['document_type_id'] ?? 0);
        $purpose = $this->post('purpose');
        $type    = DocumentType::find($typeId);

        if ($type === null || (int) $type['is_active'] !== 1) {
            $this->back('resident/requests/new', 'Please choose a document type.');
        }
        if (!Validator::length($purpose, 3, 255)) {
            $this->back('resident/requests/new', 'Please state the purpose of the document (3 to 255 characters).');
        }
        if (DocRequest::hasOpenRequest((int) $user['user_id'], $typeId)) {
            $this->back('resident/requests/new', 'You already have an open request for this document. Please wait for it to be completed or cancel it first.');
        }

        $files = Upload::normalizeMultiple($_FILES['attachments'] ?? null);
        if (count($files) === 0) {
            $this->back('resident/requests/new', 'Please upload at least one requirement (JPG, PNG or PDF).');
        }
        if (count($files) > self::MAX_ATTACHMENTS) {
            $this->back('resident/requests/new', 'You can upload up to ' . self::MAX_ATTACHMENTS . ' files per request.');
        }

        $stored = [];
        try {
            foreach ($files as $file) {
                $stored[] = Upload::store($file, 'requests');
            }
        } catch (RuntimeException $e) {
            foreach ($stored as $path) {
                Upload::delete($path);          // do not leave half-uploaded files behind
            }
            $this->back('resident/requests/new', $e->getMessage());
        }

        $id = DocRequest::create((int) $user['user_id'], $typeId, $purpose, $stored);
        Flash::add('success', 'Request #' . $id . ' was submitted. You can track its status on this page.');
        $this->redirect('resident/requests/' . $id);
    }

    /** One request: details, uploaded files, status timeline, pickup schedule. */
    public function show(int $id): void
    {
        $bundle = DocRequest::bundle($id);
        if ($bundle === null || (int) $bundle['request']['user_id'] !== Auth::id()) {
            $this->notFound();
            return;
        }
        $this->view('resident/request_show', $bundle);
    }

    /** Requirement: a resident can cancel a request only while it is still pending. */
    public function cancel(int $id): void
    {
        $request = DocRequest::find($id);
        if ($request === null || (int) $request['user_id'] !== Auth::id()) {
            $this->notFound();
            return;
        }
        if (DocRequest::transition($id, 'pending', 'cancelled', (int) Auth::id())) {
            Flash::add('success', 'Request #' . $id . ' was cancelled.');
        } else {
            Flash::add('error', 'Only pending requests can be cancelled.');
        }
        $this->redirect('resident/requests/' . $id);
    }
}
