# School Management System - AI Coding Specification

This markdown document is a detailed specification for building a modern, role-based school management system that runs on a WAMP localhost server. It is designed to be used by an AI coder for implementation.

---

## 0. System Overview
- Role-based access control (RBAC)
- Academic, financial, assessment, reporting modules
- Term & academic-year bound data
- Full archive & audit system
- Multi-scheme grading (number-based & letter-based)
- Fee structures with partial payments and receipts
- Bulk report generation
- Modal-based CRUD
- Responsive UI for desktop, laptop, tablet, and mobile
- High data integrity and consistency

---

## 1. Roles & Permissions

### 1.1 Super Admin
- Create all roles
- Full password visibility and reset
- Access to audit trail & archives
- Configure school name, logo, motto
- Manage account status
- Manage academic year & term
- Manage grading systems & fee structures
- Impersonate accounts

### 1.2 Super User
- Create lower-level roles
- View and reset subordinate passwords
- Access archives (restricted)
- Access audit logs (restricted)
- Manage teachers, students, parents, staff

### 1.3 School Admin
- Manage students, teachers, staff (Add/Edit/Suspend)
- Assign classes & subjects
- Approve score submissions
- Generate bulk report cards
- Setup fee structures
- Manage grading systems for classes

### 1.4 Accountant
- Record partial and full payments
- Generate receipts
- View student financial history
- Manage term balances & carry-forwards
- Generate financial reports

### 1.5 Teacher
- Manage assigned subjects only
- Enter class and exam scores
- Confirm grading scheme for score submission
- Draft and submit assessments
- View class lists and limited student profiles

### 1.6 Parent
- View child's results
- View financial balances and payment history
- Receive notifications

### 1.7 Student
- View results, fees, payments, assigned subjects

### 1.8 Other/Staff
- Restricted functions based on admin configuration

---

## 2. Academic Structure

### 2.1 Academic Year & Term
- All activities linked to `academic_year_id` and `term_id`
- Term balances carry forward automatically

### 2.2 Classes & Subjects
- Admin assigns subjects to classes per term/year
- Students auto-assigned to all class subjects
- Special subject assignment supported
- Teacher-subject assignments logged

---

## 3. Assessment & Grading

### 3.1 Assessment Options
- Class Score + Exam Score = 100%
- Exam Only = 100%
- Configurable per school, term, and subject

### 3.2 Score Submission Workflow
1. Teacher drafts scores
2. Teacher submits scores
3. Admin reviews scores
4. Approved scores locked
- Validations: Score limits, completeness, draft edits only

### 3.3 Multi-Grading System
- Unlimited grading schemes (number-based or letter-based)
- Class-specific assignment
- Teachers confirm scheme during submission

#### Number-Based Scheme
- Grade label, Min/Max score, remark, optional comment
- Versioned per term/year
- Example:
```
Grade 1 → 80–100 → Excellent
Grade 2 → 70–79  → Very Good
Grade 3 → 60–69  → Good
Grade 4 → 50–59  → Credit
Grade 5 → 40–49  → Pass
Grade 6 → 0–39   → Fail
```

#### Letter-Based Scheme
- Letter grade, Min/Max score, remark, optional comment
- Versioned per term/year
- Example:
```
A → 80–100 → Excellent
B → 70–79  → Very Good
C → 60–69  → Credit
D → 50–59  → Pass
E → 40–49  → Weak
F → 0–39   → Fail
```

### 3.4 Report Card Integration
- Auto-applies class-specific grading scheme
- Displays score, grade, remark, teacher & headmaster comments
- Bulk report generation supported

### 3.5 Archive
- Logs all grading scheme changes, class assignments, score submissions
- Accessible to top-level users

---

## 4. Report Card System
- Bulk generation for single/multiple students/classes
- Includes student info, class & subject list, scores, grades, remarks, attendance, comments, class position, school branding

---

## 5. Financial Module

### 5.1 Fee Structure
- Supports tuition, feeding, transport, other
- Students can be billed for one or more fee structures simultaneously
- Billing: individual, class, selected students, or whole school

### 5.2 Payment Handling
- Supports partial and full payments
- Each payment generates a unique receipt
- Receipts include student name, fee items paid, amount, remaining balance, term/year, receipt number
- Multiple fee structures per student supported
- Audit and archive logs all transactions

### 5.3 Balance Carry-Forward
- Unpaid fees carry forward to next term
- Previous vs current term balances clearly marked

### 5.4 Financial Reporting
- Reports: total billed vs received, outstanding balances, per-student breakdown, term summaries
- Partial payments reflected accurately

---

## 6. Archive Module (Top-Level Only)
- Stores all academic, financial, user, assessment, report card, system activity
- Searchable and filterable by category, user, term, date range
- Detailed modal view, exportable

---

## 7. Audit Trail System
- Tracks all actions: login, profile changes, role changes, financial edits, score submissions, grading changes
- Accessible to top-level users

---

## 8. Security & User Lifecycle
- Force password change on first login
- Role-based access & status
- CSRF protection, session timeout
- Super Admin & Super User can view/reset passwords

---

## 9. User Interface (UI/UX)
- Responsive design for all devices
- Modal-based CRUD operations
- Notifications: toasts, alerts, validation warnings
- Profile picture upload for students, teachers, staff

---

## 10. Database Integrity Rules
- Strict foreign keys, cascading rules
- Versioned configurations (grading, fee structures)
- Term/year bound transactions
- Relationships: Students ↔ Classes ↔ Subjects ↔ Grading scheme ↔ Scores, Students ↔ Fee structures ↔ Payments ↔ Balances

---

## 11. Technology Stack
- Frontend: HTML5, CSS3, JS, Bootstrap/Tailwind
- Backend: PHP (OOP/MVC preferred)
- Database: MySQL
- Server: Apache (WAMP)
- Optional SPA: Vue.js or React

---

## Notes for AI Implementation
- Use responsive and modular components for scalability
- Ensure audit and archive logs are immutable and versioned
- Provide dynamic forms for multi-scheme grading and partial payments
- Validation required on all numeric fields (scores, payments)
- All reports should support bulk generation and export to PDF/Excel
- Modal-based CRUD for seamless UX
- Multi-device testing is required (desktop, tablet, mobile)

