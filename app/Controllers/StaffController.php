<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Controller;
use App\Core\Flash;
use App\Core\Validator;
use App\Core\View;
use App\Models\DocRequest;
use App\Models\DocumentType;
use App\Models\Payment;
use App\Models\User;
use RuntimeException;

/**
 * Barangay staff modules: Dashboard, Account Verification, Request Processing,
 * Payment Recording, Pickup Schedule, Document Printing and Release.
 * Route group: /staff/*  (role "staff" only).
 */
final class StaffController extends Controller
{
    /** Staff homepage: what needs attention right now. */
    public function dashboard(): void
    {
        $this->view('staff/dashboard', [
            'verification' => User::countResidentsByVerification(),
            'counts'       => DocRequest::countsByStatus(),
            'pending'      => DocRequest::search(['status' => 'pending'], 1, 6)['rows'],
        ]);
    }

    // ---------------------------------------------------------------- Account verification

    public function residents(): void
    {
        $perPage = (int) Config::get('app.per_page', 10);
        $page    = current_page();
        $status  = in_array($this->query('status'), ['pending', 'verified', 'rejected'], true) ? $this->query('status') : 'pending';
        $q       = $this->query('q');
        $result  = User::residents($status, $q, $page, $perPage);
        $this->view('staff/residents', [
            'rows' => $result['rows'], 'total' => $result['total'], 'page' => $page, 'perPage' => $perPage,
            'status' => $status, 'q' => $q, 'counts' => User::countResidentsByVerification(),
        ]);
    }

    /** Requirement: staff can verify each registration. */
    public function verifyResident(int $id): void
    {
        if (User::setVerification($id, 'verified', null)) {
            Flash::add('success', 'Resident account verified. They can now submit requests.');
        } else {
            Flash::add('error', 'That registration was already reviewed.');
        }
        $this->redirect('staff/residents');
    }

    /** Requirement: staff can reject a registration (a reason is required so the resident can see it). */
    public function rejectResident(int $id): void
    {
        $remarks = $this->post('remarks');
        if (!Validator::length($remarks, 3, 255)) {
            Flash::add('error', 'Please give a reason for rejecting the registration.');
            $this->redirect('staff/residents');
        }
        if (User::setVerification($id, 'rejected', $remarks)) {
            Flash::add('success', 'Registration rejected. The resident can see the reason and upload a new ID.');
        } else {
            Flash::add('error', 'That registration was already reviewed.');
        }
        $this->redirect('staff/residents');
    }

    /** Undo a mistaken registration rejection (rejected -> pending). */
    public function undoRejectResident(int $id): void
    {
        if (User::undoRejection($id)) {
            Flash::add('success', 'Rejection undone. The registration is back in the Pending list.');
            $this->redirect('staff/residents?status=pending');
        }
        Flash::add('error', 'That registration is not rejected anymore.');
        $this->redirect('staff/residents?status=rejected');
    }

    // ---------------------------------------------------------------- Requests

    public function requests(): void
    {
        $perPage = (int) Config::get('app.per_page', 10);
        $page    = current_page();
        $filters = [
            'status' => $this->query('status'),
            'q'      => $this->query('q'),
            'type'   => $this->query('type'),
        ];
        $result = DocRequest::search($filters, $page, $perPage);
        $this->view('staff/requests', [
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
        $this->view('staff/request_show', $bundle);
    }

    /** pending -> approved */
    public function approve(int $id): void
    {
        if (DocRequest::transition($id, 'pending', 'approved', (int) Auth::id())) {
            Flash::add('success', 'Request #' . $id . ' approved. It now waits for the captain\'s signature.');
        } else {
            Flash::add('error', 'Only pending requests can be approved.');
        }
        $this->redirect('staff/requests/' . $id);
    }

    /** pending -> rejected (reason required) */
    public function reject(int $id): void
    {
        $reason = $this->post('reject_reason');
        if (!Validator::length($reason, 3, 255)) {
            Flash::add('error', 'Please give a reason for rejecting this request.');
            $this->redirect('staff/requests/' . $id);
        }
        if (DocRequest::transition($id, 'pending', 'rejected', (int) Auth::id(), ['reject_reason' => $reason])) {
            Flash::add('success', 'Request #' . $id . ' rejected.');
        } else {
            Flash::add('error', 'Only pending requests can be rejected.');
        }
        $this->redirect('staff/requests/' . $id);
    }

    /**
     * Undo a mistaken rejection: rejected -> pending.
     * The change is written to request_logs like every other status change, so the
     * administrator can see who rejected the request and who restored it.
     */
    public function undoReject(int $id): void
    {
        $request = DocRequest::find($id);
        if ($request === null) {
            $this->notFound();
            return;
        }
        $path = 'staff/requests/' . $id;
        if ($request['status'] !== 'rejected') {
            Flash::add('error', 'Only rejected requests can be restored.');
            $this->redirect($path);
        }
        // The resident may have filed a new request for the same document after the rejection.
        if (DocRequest::hasOpenRequest((int) $request['user_id'], (int) $request['document_type_id'])) {
            Flash::add('error', 'This resident already has another open request for this document, so this one cannot be restored.');
            $this->redirect($path);
        }
        if (DocRequest::transition($id, 'rejected', 'pending', (int) Auth::id(), ['reject_reason' => null])) {
            Flash::add('success', 'Rejection undone. Request #' . $id . ' is pending again.');
        } else {
            Flash::add('error', 'This request is no longer rejected.');
        }
        $this->redirect($path);
    }

    /** Requirement: staff record the payment amount and official receipt number. */
    public function recordPayment(int $id): void
    {
        $request = DocRequest::find($id);
        if ($request === null) {
            $this->notFound();
            return;
        }
        $path = 'staff/requests/' . $id;
        if (!in_array($request['status'], ['approved', 'signed'], true)) {
            Flash::add('error', 'Payments can only be recorded for approved requests.');
            $this->redirect($path);
        }
        if ((float) $request['document_fee'] <= 0) {
            Flash::add('info', 'This document is free. No payment is needed.');
            $this->redirect($path);
        }
        if ($request['payment_id'] !== null) {
            Flash::add('error', 'A payment was already recorded for this request.');
            $this->redirect($path);
        }

        $amount  = $this->post('amount');
        $receipt = $this->post('receipt_no');
        if (!Validator::money($amount) || (float) $amount < (float) $request['document_fee']) {
            Flash::add('error', 'The amount must be at least ' . money($request['document_fee']) . '.');
            $this->redirect($path);
        }
        if (!Validator::receipt($receipt)) {
            Flash::add('error', 'Enter the official receipt number (letters, numbers and dashes only).');
            $this->redirect($path);
        }

        try {
            Payment::record($id, (float) $amount, $receipt, (int) Auth::id());
            Flash::add('success', 'Payment recorded.');
        } catch (RuntimeException $e) {
            Flash::add('error', $e->getMessage());
        }
        $this->redirect($path);
    }

    /** Requirement: staff set the pickup date, which the resident sees in the system. */
    public function setPickup(int $id): void
    {
        $request = DocRequest::find($id);
        if ($request === null) {
            $this->notFound();
            return;
        }
        $date = $this->post('pickup_date');
        if (!in_array($request['status'], ['approved', 'signed'], true)) {
            Flash::add('error', 'A pickup date can only be set for approved or signed requests.');
        } elseif (!Validator::date($date) || $date < date('Y-m-d')) {
            Flash::add('error', 'Please choose a pickup date that is today or later.');
        } else {
            DocRequest::setPickupDate($id, $date);
            Flash::add('success', 'Pickup date saved.');
        }
        $this->redirect('staff/requests/' . $id);
    }

    /**
     * signed -> released. Rules: the captain must have signed, and the payment must be
     * recorded unless the document is free.
     */
    public function release(int $id): void
    {
        $request = DocRequest::find($id);
        if ($request === null) {
            $this->notFound();
            return;
        }
        $path = 'staff/requests/' . $id;
        if ($request['status'] !== 'signed') {
            Flash::add('error', 'Only signed documents can be released.');
            $this->redirect($path);
        }
        if ((float) $request['document_fee'] > 0 && $request['payment_id'] === null) {
            Flash::add('error', 'Record the payment before releasing this document.');
            $this->redirect($path);
        }

        $extra = $request['pickup_date'] === null ? ['pickup_date' => date('Y-m-d')] : [];
        if (DocRequest::transition($id, 'signed', 'released', (int) Auth::id(), $extra)) {
            Flash::add('success', 'Document released to the resident.');
        } else {
            Flash::add('error', 'This request was already released.');
        }
        $this->redirect($path);
    }

    /** Printable certificate in the barangay's clearance/certificate layout (signed requests only). */
    public function printDocument(int $id): void
    {
        $request = DocRequest::find($id);
        if ($request === null) {
            $this->notFound();
            return;
        }
        if (!in_array($request['status'], ['signed', 'released'], true)) {
            Flash::add('error', 'A document can be printed only after the captain has signed it.');
            $this->redirect('staff/requests/' . $id);
        }
        View::render('print/document', [
            'request' => $request,
            'captain' => User::captain(),
        ], null);
    }
}
