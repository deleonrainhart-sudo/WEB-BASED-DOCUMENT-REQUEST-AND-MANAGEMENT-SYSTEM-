-- Sample data for demonstration. Import AFTER schema.sql.
-- Demo logins:  captain@alapan1b.test / Admin@12345   staff.secretary@alapan1b.test / Staff@12345   maria.santos@example.com / Resident@12345
USE alapan1b_docs;
SET NAMES utf8mb4;

INSERT INTO users (user_id, full_name, email, password, role, address, birthdate, valid_id_path, is_verified, verification_status, verification_remarks, is_active, created_at) VALUES
(1, 'Ricardo M. Dela Cruz', 'captain@alapan1b.test', '$2y$10$BRFcwGx8flo/EBH6IWUzde3Jydpg3jErwpoaFNqAqYPLMGfdDgQh2', 'admin', 'Barangay Hall, Alapan 1-B, Imus, Cavite', '1975-04-21', NULL, 1, 'verified', NULL, 1, '2026-10-01 08:00:00'),
(2, 'Elena R. Navarro', 'staff.secretary@alapan1b.test', '$2y$10$/wXrs95MSZUGjupL.bVMeetKQ/D6fpKfW.kTPwHX3LN5adTRzna7q', 'staff', 'Barangay Hall, Alapan 1-B, Imus, Cavite', '1988-09-12', NULL, 1, 'verified', NULL, 1, '2026-10-01 08:00:00'),
(3, 'Mark Anthony Villanueva', 'staff.clerk@alapan1b.test', '$2y$10$/wXrs95MSZUGjupL.bVMeetKQ/D6fpKfW.kTPwHX3LN5adTRzna7q', 'staff', 'Barangay Hall, Alapan 1-B, Imus, Cavite', '1994-02-03', NULL, 1, 'verified', NULL, 1, '2026-10-01 08:00:00'),
(4, 'Maria Santos', 'maria.santos@example.com', '$2y$10$1tBwSno8Lwp8AEoFn35sFOIQr70UoBIrohsNmqajUh3gs/9Zf.Nii', 'resident', '12 Mabini St., Purok 2, Alapan 1-B, Imus, Cavite', '1995-03-14', 'seed/id_sample_1.png', 1, 'verified', NULL, 1, '2026-10-01 08:00:00'),
(5, 'Juan Dela Pena', 'juan.delapena@example.com', '$2y$10$1tBwSno8Lwp8AEoFn35sFOIQr70UoBIrohsNmqajUh3gs/9Zf.Nii', 'resident', '45 Rizal Ave., Purok 3, Alapan 1-B, Imus, Cavite', '1992-07-02', 'seed/id_sample_2.png', 1, 'verified', NULL, 1, '2026-10-01 08:00:00'),
(6, 'Angela Reyes', 'angela.reyes@example.com', '$2y$10$1tBwSno8Lwp8AEoFn35sFOIQr70UoBIrohsNmqajUh3gs/9Zf.Nii', 'resident', '8 Narra St., Purok 1, Alapan 1-B, Imus, Cavite', '1999-11-23', 'seed/id_sample_3.png', 1, 'verified', NULL, 1, '2026-10-01 08:00:00'),
(7, 'Paolo Garcia', 'paolo.garcia@example.com', '$2y$10$1tBwSno8Lwp8AEoFn35sFOIQr70UoBIrohsNmqajUh3gs/9Zf.Nii', 'resident', '30 Bonifacio St., Purok 5, Alapan 1-B, Imus, Cavite', '1988-01-30', 'seed/id_sample_4.png', 1, 'verified', NULL, 1, '2026-10-01 08:00:00'),
(8, 'Liza Mendoza', 'liza.mendoza@example.com', '$2y$10$1tBwSno8Lwp8AEoFn35sFOIQr70UoBIrohsNmqajUh3gs/9Zf.Nii', 'resident', '21 Mangga St., Purok 4, Alapan 1-B, Imus, Cavite', '2000-05-18', 'seed/id_sample_5.png', 0, 'pending', NULL, 1, '2026-10-01 08:00:00'),
(9, 'Ramon Torres', 'ramon.torres@example.com', '$2y$10$1tBwSno8Lwp8AEoFn35sFOIQr70UoBIrohsNmqajUh3gs/9Zf.Nii', 'resident', '77 Aguinaldo Rd., Purok 6, Alapan 1-B, Imus, Cavite', '1985-09-09', 'seed/id_sample_6.png', 0, 'rejected', 'The ID photo is blurred. Please upload a clearer copy.', 1, '2026-10-01 08:00:00');

INSERT INTO document_types (document_type_id, name, fee, requirements, is_active) VALUES
(1, 'Barangay Clearance', 100.00, 'Valid ID; Proof of residency (for example a utility bill)', 1),
(2, 'Certificate of Residency', 50.00, 'Valid ID; Proof of residency (for example a utility bill)', 1),
(3, 'Certificate of Indigency', 0.00, 'Valid ID; Proof of residency', 1),
(4, 'Barangay ID', 150.00, 'Valid ID; 1x1 ID photo', 1),
(5, 'Business Clearance', 500.00, 'Valid ID; DTI or business permit; Proof of residency', 1);

INSERT INTO requests (request_id, user_id, document_type_id, purpose, status, reject_reason, pickup_date, created_at) VALUES
(1, 4, 1, 'Employment', 'released', NULL, '2026-11-04', '2026-11-02 09:10:00'),
(2, 4, 3, 'Scholarship application', 'signed', NULL, '2026-12-05', '2026-11-20 10:00:00'),
(3, 5, 1, 'Loan application', 'approved', NULL, NULL, '2026-11-24 08:45:00'),
(4, 5, 2, 'School enrollment', 'pending', NULL, NULL, '2026-11-28 13:20:00'),
(5, 6, 5, 'Business permit', 'pending', NULL, NULL, '2026-11-29 15:05:00'),
(6, 6, 4, 'Government ID application', 'released', NULL, '2026-10-20', '2026-10-15 09:00:00'),
(7, 7, 2, 'Travel', 'rejected', 'The uploaded proof of residency is not readable.', NULL, '2026-11-10 16:00:00'),
(8, 7, 1, 'Employment', 'cancelled', NULL, NULL, '2026-11-12 11:30:00');

INSERT INTO attachments (request_id, file_path) VALUES
(1, 'seed/requirement_sample_1.png'),
(1, 'seed/requirement_sample_2.png'),
(2, 'seed/requirement_sample_1.png'),
(3, 'seed/requirement_sample_1.png'),
(3, 'seed/requirement_sample_2.png'),
(4, 'seed/requirement_sample_1.png'),
(5, 'seed/requirement_sample_1.png'),
(5, 'seed/requirement_sample_2.png'),
(6, 'seed/requirement_sample_1.png'),
(6, 'seed/requirement_sample_2.png'),
(7, 'seed/requirement_sample_1.png'),
(8, 'seed/requirement_sample_1.png');

INSERT INTO payments (request_id, amount, receipt_no, recorded_by, paid_at) VALUES
(1, 100.00, 'OR-1001', 2, '2026-11-02 14:20:00'),
(3, 100.00, 'OR-1002', 3, '2026-11-25 10:45:00'),
(6, 150.00, 'OR-0998', 2, '2026-10-16 10:20:00');

INSERT INTO request_logs (request_id, changed_by, old_status, new_status, changed_at) VALUES
(1, 4, NULL, 'pending', '2026-11-02 09:10:00'),
(1, 2, 'pending', 'approved', '2026-11-02 14:00:00'),
(1, 1, 'approved', 'signed', '2026-11-03 10:00:00'),
(1, 3, 'signed', 'released', '2026-11-04 09:30:00'),
(2, 4, NULL, 'pending', '2026-11-20 10:00:00'),
(2, 3, 'pending', 'approved', '2026-11-21 11:15:00'),
(2, 1, 'approved', 'signed', '2026-11-22 09:00:00'),
(3, 5, NULL, 'pending', '2026-11-24 08:45:00'),
(3, 3, 'pending', 'approved', '2026-11-25 10:30:00'),
(4, 5, NULL, 'pending', '2026-11-28 13:20:00'),
(5, 6, NULL, 'pending', '2026-11-29 15:05:00'),
(6, 6, NULL, 'pending', '2026-10-15 09:00:00'),
(6, 2, 'pending', 'approved', '2026-10-16 10:00:00'),
(6, 1, 'approved', 'signed', '2026-10-17 09:30:00'),
(6, 2, 'signed', 'released', '2026-10-20 14:00:00'),
(7, 7, NULL, 'pending', '2026-11-10 16:00:00'),
(7, 2, 'pending', 'rejected', '2026-11-11 09:40:00'),
(8, 7, NULL, 'pending', '2026-11-12 11:30:00'),
(8, 7, 'pending', 'cancelled', '2026-11-12 11:45:00');
