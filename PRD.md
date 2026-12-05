# Product Requirements Document (PRD)
## E-Meeting — Meeting Room Management & Reservation System

| Metadata | Value |
|---|---|
| Version | 1.0 Draft |
| Product | E-Meeting |
| Platform | Responsive web application |
| Language | Bahasa Indonesia |
| Time zone | Asia/Jakarta (proposed) |
| Design reference | DESIGN.md (requires alignment with authentication decision) |
| Status | Proposed requirements, pending stakeholder validation |

## 1. Product overview
E-Meeting merupakan sistem informasi berbasis web untuk mengelola informasi ruang rapat, jadwal rapat, dan pengajuan peminjaman ruangan secara terpusat. Pengguna dapat melihat ruangan, memeriksa ketersediaan, mengajukan pemesanan, dan melihat keputusan administrator. Administrator mengelola ruangan, jadwal, serta verifikasi pengajuan.

## 2. Problem statement
- Pemesanan manual membutuhkan koordinasi langsung dengan pengelola.
- Informasi ketersediaan ruang dan jadwal sulit diperoleh secara cepat.
- Pencatatan manual berisiko menimbulkan bentrokan jadwal.
- Konfirmasi pengajuan belum terpusat dan sulit ditelusuri.

## 3. Objectives and non-goals
### Objectives
- Menyediakan informasi ruang rapat dan jadwal yang mudah diakses.
- Mempermudah pengajuan dan pemeriksaan pemesanan.
- Mencegah persetujuan jadwal yang bertabrakan pada ruangan yang sama.
- Menampilkan status pemesanan yang konsisten dan dapat ditelusuri.
- Mempermudah administrasi melalui dashboard terpusat.
### Non-goals (MVP)
Tidak mencakup video conference, pembayaran, integrasi kalender eksternal, aplikasi mobile native, IoT, AI, atau persetujuan bertingkat.

## 4. Actors and permissions
Rancangan ini mengikuti prosedur terbaru: pengguna dan admin login. Uraian sebelumnya menyebut pemesanan tanpa login; keputusan ini masih perlu dikonfirmasi. Tidak ada registrasi publik dalam baseline MVP; akun dapat diprovisikan secara internal sampai kebijakan akun ditentukan.

| Capability | User | Admin |
|---|---|---|
| Login/logout | Yes | Yes |
| View rooms and availability | Yes | Yes |
| View meeting schedules | Yes | Yes |
| Submit own booking | Yes | Not required |
| View own booking status/history | Yes | Yes, all bookings |
| Manage rooms | No | Yes |
| Review/approve/reject requests | No | Yes |
| Manage official schedules | No | Yes |
| View administrative dashboard | No | Yes |

All permissions must be enforced on the server, not merely by hiding UI elements.

## 5. User journeys
### User
Login → dashboard / room list → choose date and time → check availability → choose room → fill booking form → submit → pending → view own booking status → approved or rejected.
### Admin
Login → dashboard → pending requests → inspect booking details and availability → approve or reject → system records decision → approved booking appears in official schedule.
### Room unavailable
Display conflict information without exposing private requester data; user selects another time or room. No conflicting approval is permitted.

## 6. Functional requirements
Priority: Must = MVP acceptance requirement; Should = recommended enhancement; Could = optional.

| ID | Requirement | Priority | Acceptance criteria |
|---|---|---|---|
| FR-01 | Login with username and password | Must | Valid credentials establish a session; invalid credentials show a generic error; inactive users cannot log in. |
| FR-02 | Logout and role authorization | Must | Session ends on logout; unauthorized admin routes and other users' bookings cannot be accessed. |
| FR-03 | Room directory | Must | Show room name, capacity, description and operational status; inactive rooms cannot be selected. |
| FR-04 | Availability search | Must | Filter by date, start and end time; availability derives from official bookings/schedules, not a static boolean. |
| FR-05 | Room detail | Must | Display room details and schedule/availability for the selected date. |
| FR-06 | Booking form | Must | Collect requester name, meeting name, date, start/end time and room; validate on server. |
| FR-07 | Submit booking | Must | Valid request is stored as pending with a unique booking code; show confirmation; duplicate retry should not create unintended duplicate requests. |
| FR-08 | Own booking status | Must | User sees only own requests, including pending, approved, rejected, and admin note when appropriate. |
| FR-09 | Meeting schedule | Must | Show official agenda, date, time and room; exclude pending/rejected requests from official calendar. |
| FR-10 | Admin dashboard | Must | Display room count, today's meetings and request counts by status; counts match database. |
| FR-11 | Manage rooms | Must | Admin can add/edit/deactivate rooms; referenced historical data is preserved. |
| FR-12 | Review requests | Must | Admin sees request details, filters status/date/room, and checks conflicts. |
| FR-13 | Approve request | Must | Pending request becomes approved only after atomic conflict recheck; create official schedule in the same transaction. |
| FR-14 | Reject request | Must | Pending request becomes rejected; record reviewer/time and rejection reason (proposed mandatory). No official schedule is created. |
| FR-15 | Manage official schedules | Must | Admin can view and maintain schedules; schedule changes must pass conflict validation and remain consistent with booking. Independent manual schedules are an open policy decision. |
| FR-16 | Search and filters | Should | Room and booking lists support relevant filters and pagination. |
| FR-17 | Room images, location, facilities | Could | Show only if data exists; fallback for missing images. |
| FR-18 | Notifications outside website | Could | Email/other channels only after integration requirements are agreed. |

## 7. Business rules
- BR-01: Every new booking starts as pending. Users cannot set their own approval status.
- BR-02: Pending requests do not reserve a slot in the proposed baseline; multiple pending requests may overlap. Only one overlapping request can become official for the same room.
- BR-03: Approval requires admin role, active room, valid time and no conflicting official schedule.
- BR-04: A conflict occurs when room and date match and existing_start < requested_end AND existing_end > requested_start. Adjacent bookings are permitted (no buffer assumed).
- BR-05: Validate end_time > start_time and disallow requests starting in the past. Same-day meetings only in MVP (proposed).
- BR-06: Recheck availability during submission and approval. Lock the room row within a database transaction before checking and writing schedule/approval. All schedule writers must follow the same lock protocol.
- BR-07: Rejected and pending requests are not official schedules. A request rejected due to conflict may be submitted again with different time/room; no revision workflow in MVP.
- BR-08: Record reviewer and review time. Reject reason required in proposed baseline.
- BR-09: Do not hard-delete rooms referenced by historical bookings. Deactivation blocks new requests; handling of future approved meetings on deactivation requires policy.
- BR-10: No automatic cancellation or rescheduling by users in baseline. Admin rescheduling requires defined permissions, conflict check and clear user-facing updated status; preserve audit history where implemented.
- BR-11: Calendar access requires login in baseline. Do not expose personal data or internal notes to unrelated users. Agenda visibility is subject to organizational policy.

## 8. Status model
```mermaid
stateDiagram-v2
    [*] --> pending: Submit
    pending --> approved: Admin approves, no conflict
    pending --> rejected: Admin rejects
```
Approved/rejected are terminal for the MVP request lifecycle. Cancellation and reopening require separate requirements. If approval fails due to a conflict, keep pending until admin explicitly decides.

## 9. Data model
Baseline follows the four tables in the supplied report. English names are proposed. SQL types below are illustrative for MySQL/MariaDB; implementation stack is not mandated.

### users
- id BIGINT PK
- name VARCHAR(100) NOT NULL
- username VARCHAR(50) UNIQUE NOT NULL
- password VARCHAR(255) NOT NULL (hashed)
- role ENUM('user','admin') NOT NULL
- is_active BOOLEAN DEFAULT TRUE
- created_at, updated_at TIMESTAMP

### rooms
- id BIGINT PK
- name VARCHAR(100) NOT NULL
- capacity INT NOT NULL, positive
- description TEXT NULL
- is_active BOOLEAN DEFAULT TRUE
- created_at, updated_at TIMESTAMP
- Optional: location, image, facilities

### bookings
- id BIGINT PK
- booking_code VARCHAR(30) UNIQUE NOT NULL
- user_id BIGINT FK users NOT NULL
- room_id BIGINT FK rooms NOT NULL
- requester_name VARCHAR(100) NOT NULL
- meeting_name VARCHAR(200) NOT NULL
- meeting_date DATE NOT NULL
- start_time, end_time TIME NOT NULL
- status ENUM('pending','approved','rejected') DEFAULT 'pending'
- reviewed_by BIGINT FK users NULL
- reviewed_at DATETIME NULL
- admin_note TEXT NULL
- created_at, updated_at TIMESTAMP
- Index (room_id, meeting_date, status, start_time, end_time); index (user_id, created_at)

### schedules
- id BIGINT PK
- booking_id BIGINT FK bookings UNIQUE NOT NULL
- created_at, updated_at TIMESTAMP
- Official schedule metadata is obtained via booking relation; avoid duplicating room/time/agenda.
- Approval and schedule creation must be atomic. Schedule edits update the related booking under conflict validation. If independent admin-created schedules are required, redesign this table to support standalone schedules and a nullable booking reference, with a single authoritative schedule source for conflicts.

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : submits
    USERS o|--o{ BOOKINGS : reviews
    ROOMS ||--o{ BOOKINGS : reserved_for
    BOOKINGS ||--o| SCHEDULES : produces
```
Alternative: remove physical schedules table and use an approved-bookings view if no independent schedule data is needed. This requires updating the report and agreeing on admin schedule workflows. Do not implement both approaches simultaneously.

## 10. Information architecture and UI requirements
User: Login, Beranda, Daftar Ruangan, Detail Ruangan, Jadwal Rapat, Form Pemesanan, Pemesanan Saya / Detail Status.
Admin: Login, Dashboard, Data Ruangan, Jadwal Rapat, Pengajuan Pemesanan / Detail Verifikasi.

Follow DESIGN.md for colors, typography, spacing and responsive components. White and blue dominate; proposed primary #2563EB, background #F5F7FB, text #0F172A. Use readable cards, date/time fields, calendar or agenda list, clear status labels, and accessible validation. User layout uses top navigation; admin uses sidebar. Update DESIGN.md's earlier guest-access assumptions to match final authentication policy. Loading, empty, error and success states are required. Calendar must have a mobile-friendly list alternative.

### Required outputs
- Dashboard: count of rooms, meetings and bookings.
- Schedule page: date, time, agenda, room.
- Booking status: waiting, approved, rejected.
- Room directory: room details, capacity and selected-time availability.

## 11. Non-functional requirements
- Security: hash passwords with framework-supported secure hashing, CSRF protection, input validation, session security, rate limit login, parameterized queries, role and ownership checks.
- Privacy: minimize data exposure, prevent unauthorized access to booking details, avoid logging secrets.
- Integrity: foreign keys, unique booking codes, transaction-protected approvals and consistent schedule records.
- Accessibility: target WCAG 2.2 AA as a design goal, keyboard navigation, visible focus, meaningful labels, status communicated beyond color.
- Responsive: desktop, tablet and mobile without horizontal page overflow; tables can scroll within container.
- Performance: proposed target p95 page response <= 2 seconds under an agreed normal test load, excluding network delays outside server control; validate against deployment capacity.
- Reliability: database backup and restoration procedure before production; record application errors without sensitive data.
- Maintainability: modular components, separation of UI and domain logic, migrations and automated tests.
- Time: display consistent local date/time; Asia/Jakarta proposed; store audit timestamps consistently.

## 12. Acceptance / UAT scenarios
| ID | Scenario | Expected outcome |
|---|---|---|
| UAT-01 | Valid and invalid login | Correct session or clear safe error |
| UAT-02 | User opens admin route or another user's booking | Access denied |
| UAT-03 | Valid booking submitted | One pending record and confirmation |
| UAT-04 | End time <= start time or past booking | Rejected by server validation |
| UAT-05 | Existing approved 09:00–11:00; request 10:00–12:00 same room/date | Conflict detected |
| UAT-06 | Existing approved 09:00–11:00; request 11:00–12:00 | Allowed if no other conflict |
| UAT-07 | Same time in different rooms | Allowed if each room available |
| UAT-08 | Two overlapping pending requests approved concurrently | At most one becomes approved |
| UAT-09 | Admin approves valid request | Approved and exactly one schedule created atomically |
| UAT-10 | Admin rejects request | Rejected, reason saved, no schedule |
| UAT-11 | Inactive room selected | Submission/approval blocked |
| UAT-12 | Dashboard and calendar viewed | Accurate counts; only official meetings shown |
| UAT-13 | Mobile booking and error/empty states | Usable and readable without page overflow |
| UAT-14 | Schedule update conflicts with another meeting | Change rejected, existing data preserved |

## 13. Success metrics (proposed, not measured results)
- Zero overlapping approved bookings for the same room during UAT.
- All required UAT scenarios pass before release.
- At least 90% of representative pilot users complete booking without assistance (proposed target; test sample to be agreed).
- Compare median booking submission time against manual-process baseline; target improvement to be agreed after baseline measurement.
- Track request-to-decision time, but do not claim improvement before measurement.

## 14. Implementation roadmap
1. Confirm authentication, scheduling policy and schema; align PRD.md and DESIGN.md.
2. Implement database, authentication and authorization.
3. Implement room management and availability service.
4. Implement booking submission and own booking status.
5. Implement admin review, transactional approval and official schedule.
6. Implement dashboard, responsive UI, validation states.
7. Run automated tests and UAT; fix issues and prepare deployment/backup documentation.

## 15. Open decisions and limitations
| Decision | Draft assumption / action required |
|---|---|
| User authentication | Latest report says login; earlier narrative says no login. Confirm before implementation. |
| Account provisioning | Internal provisioning assumed; registration and admin user management not yet specified. |
| Schedule creation | Baseline schedule derived from approved booking; standalone admin-created schedules not yet confirmed. |
| Pending slot reservation | No lock until approved; confirm operational policy. |
| Cancellation/rescheduling | User cancellation excluded from MVP; admin edit scope and audit requirements to be confirmed. |
| Office hours and buffer | No specific hours or buffer supplied; confirm before enforcement. |
| Calendar privacy | Logged-in users see meeting info; restrict sensitive agenda if required. |
| Stack/deployment | Not specified; MySQL-style schema is illustrative. |
| Branding | Blue/white visual direction is agreed in principle; no official brand verification. |

## 16. Definition of done
MVP is done when all Must requirements with agreed policies are implemented, authorization and concurrent conflict tests pass, official schedule and booking status are consistent, responsive UI follows the aligned DESIGN.md, and stakeholder UAT is accepted. This document is a draft proposal, not evidence that any functionality has been implemented.

## 17. Instructions for AI coding assistants
Read PRD.md and DESIGN.md before coding. PRD.md defines product behavior; DESIGN.md defines visual presentation. If they conflict on behavior, flag the conflict and follow confirmed product requirements. Inspect the existing repository before proposing changes. Implement in small modules, add migrations/tests, enforce validation on the server, and do not silently introduce features or resolve open product decisions. Do not modify unrelated business logic.
