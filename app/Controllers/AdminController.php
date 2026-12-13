<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Controller;
use App\Core\Flash;
use App\Core\Validator;
use App\Models\DocRequest;
use App\Models\DocumentType;
use App\Models\Report;
use App\Models\RequestLog;
use App\Models\User;

/**
 * Administrator (Barangay Captain) modules: Dashboard, Sign Requests, Staff Accounts,
 * Document Types and Fees, Reports and Request Logs.
 * Route group: /admin/*  (role "admin" only).
 */
final class AdminController extends Controller
{
    /** Administrator homepage. */
    public function dashboard(): void
    {
        $monthStart = date('Y-m-01');
        $today      = date('Y-m-d');
        $this->view('admin/dashboard', [
            'counts'    => DocRequest::countsByStatus(),
            'awaiting'  => DocRequest::awaitingSignature(6),
            'staffCount' => count(User::staffAccounts()),
            'feesMonth' => Report::totalFees($monthStart, $today),
            'requestsMonth' => Report::totalRequests($monthStart, $today),
        ]);
    }

    // ---------------------------------------------------------------- Sign requests

    public function requests(): void
    {
        $perPage = (int) Config::get('app.per_page', 10);
        $page    = current_page();
        $filters = [
            'status' => $this->query('status', 'approved'),
            'q'      => $this->query('q'),
            'type'   => $this->query('type'),
        ];
        $result = DocRequest::search($filters, $page, $perPage);
        $this->view('admin/requests', [
            'rows' => $result['rows'], 'total' => $result['total'], 'page' => $page, 'perPage' => $perPage,
            'filters' => $filters, 'types' => DocumentType::all(),
        ]);
    }

    public function show(int $id): void
    {
        $bundle = DocRequest::bundle($id);
        if ($bundle === null) {
            $this->notFound();
            return;
        }
        $this->view('admin/request_show', $bundle);
    }

    /** Requirement: the administrator approves and signs a request that staff has approved (approved -> signed). */
    public function sign(int $id): void
    {
        if (DocRequest::transition($id, 'approved', 'signed', (int) Auth::id())) {
            Flash::add('success', 'Request #' . $id . ' signed. Staff can now print and release it.');
        } else {
            Flash::add('error', 'Only requests approved by staff can be signed.');
        }
        $this->redirect($this->query('return') === 'list' ? 'admin/requests' : 'admin/requests/' . $id);
    }

    // ---------------------------------------------------------------- Staff accounts

    public function staff(): void
    {
        $this->view('admin/staff', ['staff' => User::staffAccounts()]);
    }

    public function createStaff(): void
    {
        $name     = $this->post('full_name');
        $email    = strtolower($this->post('email'));
        $password = (string) ($_POST['password'] ?? '');

        if (!Validator::length($name, 3, 120)) {
            $this->back('admin/staff', 'Please enter the staff member\'s full name.');
        }
        if (!Validator::email($email) || User::emailExists($email)) {
            $this->back('admin/staff', 'Enter a valid email address that is not used yet.');
        }
        if (strlen($password) < 8) {
            $this->back('admin/staff', 'The password must be at least 8 characters long.');
        }
        User::createStaff($name, $email, password_hash($password, PASSWORD_DEFAULT));
        Flash::add('success', 'Staff account created.');
        $this->redirect('admin/staff');
    }

    public function editStaff(int $id): void
    {
        $user = User::findById($id);
        if ($user === null || $user['role'] !== 'staff') {
            $this->notFound();
            return;
        }
        $this->view('admin/staff_edit', ['member' => $user]);
    }

    public function updateStaff(int $id): void
    {
        $user = User::findById($id);
        if ($user === null || $user['role'] !== 'staff') {
            $this->notFound();
            return;
        }
        $name     = $this->post('full_name');
        $email    = strtolower($this->post('email'));
        $password = (string) ($_POST['password'] ?? '');
        $path     = 'admin/staff/' . $id;

        if (!Validator::length($name, 3, 120)) {
            $this->back($path, 'Please enter the staff member\'s full name.');
        }
        if (!Validator::email($email) || User::emailExists($email, $id)) {
            $this->back($path, 'Enter a valid email address that is not used by someone else.');
        }
        if ($password !== '' && strlen($password) < 8) {
            $this->back($path, 'A new password must be at least 8 characters long.');
        }
        User::updateStaff($id, $name, $email, $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : null);
        Flash::add('success', 'Staff account updated.');
        $this->redirect('admin/staff');
    }

    /** Deactivate or reactivate a staff account (deactivated staff can no longer log in). */
    public function toggleStaff(int $id): void
    {
        $user = User::findById($id);
        if ($user === null || $user['role'] !== 'staff') {
            $this->notFound();
            return;
        }
        $activate = (int) $user['is_active'] !== 1;
        User::setStaffActive($id, $activate);
        Flash::add('success', $activate ? 'Staff account reactivated.' : 'Staff account deactivated.');
        $this->redirect('admin/staff');
    }

    // ---------------------------------------------------------------- Document types and fees

    public function types(): void
    {
        $this->view('admin/types', ['types' => DocumentType::all()]);
    }

    public function createType(): void
    {
        [$name, $fee, $requirements] = $this->typeInput('admin/document-types');
        if (DocumentType::nameExists($name)) {
            $this->back('admin/document-types', 'A document type with that name already exists.');
        }
        DocumentType::create($name, $fee, $requirements);
        Flash::add('success', 'Document type added.');
        $this->redirect('admin/document-types');
    }

    public function editType(int $id): void
    {
        $type = DocumentType::find($id);
        if ($type === null) {
            $this->notFound();
            return;
        }
        $this->view('admin/type_edit', ['type' => $type]);
    }

    public function updateType(int $id): void
    {
        if (DocumentType::find($id) === null) {
            $this->notFound();
            return;
        }
        [$name, $fee, $requirements] = $this->typeInput('admin/document-types/' . $id);
        if (DocumentType::nameExists($name, $id)) {
            $this->back('admin/document-types/' . $id, 'Another document type already uses that name.');
        }
        DocumentType::update($id, $name, $fee, $requirements);
        Flash::add('success', 'Document type updated.');
        $this->redirect('admin/document-types');
    }

    public function toggleType(int $id): void
    {
        $type = DocumentType::find($id);
        if ($type === null) {
            $this->notFound();
            return;
        }
        $activate = (int) $type['is_active'] !== 1;
        DocumentType::setActive($id, $activate);
        Flash::add('success', $activate ? 'Document type is available again.' : 'Document type deactivated. Residents can no longer request it.');
        $this->redirect('admin/document-types');
    }

    /** Validate the shared create/update form. Returns [name, fee, requirements]. */
    private function typeInput(string $backTo): array
    {
        $name         = $this->post('name');
        $fee          = $this->post('fee');
        $requirements = $this->post('requirements');
        if (!Validator::length($name, 3, 100)) {
            $this->back($backTo, 'Please enter the document name (3 to 100 characters).');
        }
        if (!Validator::money($fee)) {
            $this->back($backTo, 'Enter the fee as a number, for example 100 or 50.50. Use 0 for free documents.');
        }
        if (!Validator::length($requirements, 3, 1000)) {
            $this->back($backTo, 'Please list the requirements residents must upload.');
        }
        return [$name, (float) $fee, $requirements];
    }

    // ---------------------------------------------------------------- Reports and logs

    /** Requirement: requests per document type, per month and total fees, filterable by date range. */
    public function reports(): void
    {
        $from = $this->query('from', date('Y-m-01', strtotime('-5 months')));
        $to   = $this->query('to', date('Y-m-d'));
        if (!Validator::date($from) || !Validator::date($to) || $from > $to) {
            Flash::add('error', 'Please choose a valid date range (start date on or before the end date).');
            $from = date('Y-m-01', strtotime('-5 months'));
            $to   = date('Y-m-d');
        }
        $this->view('admin/reports', [
            'from' => $from, 'to' => $to,
            'perType'     => Report::requestsPerType($from, $to),
            'perMonth'    => Report::requestsPerMonth($from, $to),
            'perStatus'   => Report::requestsPerStatus($from, $to),
            'feesPerMonth' => Report::feesPerMonth($from, $to),
            'totalFees'   => Report::totalFees($from, $to),
            'totalRequests' => Report::totalRequests($from, $to),
        ]);
    }

    /** Requirement: the administrator can view the request log (each status change, who, when). */
    public function logs(): void
    {
        $perPage = (int) Config::get('app.per_page', 10);
        $page    = current_page();
        $filters = [
            'request_id' => $this->query('request_id'),
            'status'     => $this->query('status'),
            'from'       => $this->query('from'),
            'to'         => $this->query('to'),
        ];
        foreach (['from', 'to'] as $key) {
            if ($filters[$key] !== '' && !Validator::date($filters[$key])) {
                $filters[$key] = '';
            }
        }
        $result = RequestLog::search($filters, $page, $perPage);
        $this->view('admin/logs', [
            'rows' => $result['rows'], 'total' => $result['total'], 'page' => $page, 'perPage' => $perPage,
            'filters' => $filters,
        ]);
    }
}
