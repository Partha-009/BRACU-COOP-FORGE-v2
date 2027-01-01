# BRACU-COOP-FORGE

**BRAC University Co-op Education: a trusted hiring platform between students and verified employers.**

> CSE370: Database Systems · Section 14 · Group 4

---

## The problem

Many universities abroad run formal **co-op programs**. Students work part-time or as interns during their studies, and the university makes sure the employers are real. BRAC University has no such system. Students find jobs through Facebook groups, word of mouth and outside job boards. That leads to:

- **No trust.** Anyone can post a "job". Students cannot tell a real employer from a scam.
- **No fit.** A CSE student looking for cybersecurity work wades through the same posts as everyone else.
- **No balance.** Nothing stops a student from taking on more work than their studies allow.

## Our vision

BRACU-COOP-FORGE is the co-op office BRACU doesn't have yet. It is a single place where:

- **every employer and every student is verified by the university** before they can post or apply,
- **department-related jobs go to the students who have earned them**, using a CGPA-based tier system,
- **co-curricular talent gets its own path**, so tutoring, campus jobs and skill-based gigs are open to everyone,
- **the rules live in the database itself**, not in someone's memory. Constraints and a trigger check every new application.

The goal is simple: a student should be able to trust every job they see, and an employer should be able to trust every applicant they get.

---

## Who uses it

| Role | What they do |
| --- | --- |
| **Student** | Registers with department and CGPA, lists skills and weekly availability, applies to jobs, tracks application status, receives vacancy alerts. |
| **Employer** | Registers a company, waits for admin verification, posts jobs, searches students by skill and availability, hires or rejects applicants, sends urgent alerts. |
| **Admin** | Verifies students and employers, approves job listings, opens and closes semesters, watches platform analytics. |

## Two kinds of jobs

| | **Primary job** | **Secondary job** |
| --- | --- | --- |
| What it is | Work in the student's own field: AI, cybersecurity, cloud, power systems, etc. | General or co-curricular work: tutoring, campus jobs, skill-based gigs. |
| Department | Must match | Any department |
| CGPA | Must meet the job's **tier** | No requirement |

**Tiers** rank primary jobs by level. Tier 3 is the best, Tier 1 is entry level. A student qualifies for a tier if their CGPA meets its minimum, so a top student can apply to Tier 3, 2 and 1.

| Tier | Level | Minimum CGPA |
| --- | --- | --- |
| 3 | Top | 3.50 |
| 2 | Moderate | 3.00 |
| 1 | Entry | 2.50 |

## Business rules

1. An employer cannot post a job until an admin verifies them.
2. A student cannot apply until an admin verifies their account.
3. A job is hidden from students until an admin approves the listing.
4. In one semester, a student applies to **either** primary **or** secondary jobs, never both. If rejected from primary, they may switch to secondary.
5. A student can apply to a primary job only if their CGPA meets the job's tier minimum.

---

## Features

| # | Feature | What it does | SQL focus | Owner |
| --- | --- | --- | --- | --- |
| 1 | Student profile and skills | Register with CGPA, department, skills and weekly availability | `INSERT` | Sadman Shahriar Sporsho |
| 2 | Job posting and tiers | Employers post primary (tiered) or secondary jobs | `INSERT` | Sadman Shahriar Sporsho |
| 3 | Advanced student search | Find students by skill, department and availability | `SELECT`, `JOIN` | Sadman Shahriar Sporsho |
| 4 | Admin verification | Admin approves students, employers and job listings | `UPDATE` | Partha Chakraborty |
| 5 | Job application system | Apply to jobs; a trigger checks tier CGPA and the one-type-per-semester rule | `TRIGGER` | Partha Chakraborty |
| 6 | Semester management | Admin opens and closes semesters | `INSERT`, `UPDATE` | Partha Chakraborty |
| 7 | Application tracker | Employers hire or reject; students follow their applications: Pending, Hired, Rejected | `SELECT`, `JOIN`, `UPDATE` | Minhajul Ahmed Pranto |
| 8 | In-app alerts | Employers send urgent vacancy alerts to specific students | `INSERT`, `SELECT` | Minhajul Ahmed Pranto |
| 9 | Platform analytics | Admin dashboard: students hired, most active employers, application stats | `GROUP BY`, aggregates | Minhajul Ahmed Pranto |

---

## Database design

14 tables, normalized to **3NF**. Full schema and sample data: [`database/bracu_coop.sql`](database/bracu_coop.sql).

```mermaid
erDiagram
    ADMIN ||--o{ STUDENT : verifies
    ADMIN ||--o{ EMPLOYER : verifies
    ADMIN ||--o{ JOB_LISTING : approves
    EMPLOYER ||--o{ JOB_LISTING : posts
    JOB_LISTING ||--o| PRIMARY_JOB : "is a"
    JOB_LISTING ||--o| SECONDARY_JOB : "is a"
    TIER ||--o{ PRIMARY_JOB : ranks
    STUDENT ||--o{ STUDENT_AVAILABILITY : has
    STUDENT ||--o{ STUDENT_SKILL : has
    SKILL ||--o{ STUDENT_SKILL : ""
    JOB_LISTING ||--o{ JOB_SKILL : requires
    SKILL ||--o{ JOB_SKILL : ""
    STUDENT ||--o{ APPLICATION : submits
    JOB_LISTING ||--o{ APPLICATION : receives
    SEMESTER ||--o{ APPLICATION : "falls in"
    EMPLOYER ||--o{ NOTIFICATION : sends
    STUDENT ||--o{ NOTIFICATION : receives
    JOB_LISTING ||--o{ NOTIFICATION : about
```

| Group | Tables |
| --- | --- |
| Users | `admin`, `student`, `employer` |
| Student profile | `student_availability`, `skill`, `student_skill` |
| Jobs | `job_listing`, `primary_job`, `secondary_job`, `tier`, `job_skill` |
| Activity | `application`, `semester`, `notification` |

Diagrams: [EER diagram](docs/EER%20Diagram.pdf) · [Relational schema](docs/Relational%20Schema%20Diagram.pdf) · [EER source (draw.io)](docs/EER_Diagram.drawio)

---

## Tech stack

| Layer | Choice |
| --- | --- |
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP (`mysqli`) |
| Database | MySQL / MariaDB via XAMPP |
| Admin tool | phpMyAdmin |

Every database operation is written as plain SQL. No ORM.

## Run it locally

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Clone this repo into XAMPP's web folder:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Partha-009/BRACU-COOP-FORGE-v2.git BRACU-COOP-FORGE
   ```
3. Open `http://localhost/phpmyadmin` → **Import** → choose `database/bracu_coop.sql` → **Import**.
   If `bracu_coop` already exists, drop it first.
4. Open `http://localhost/BRACU-COOP-FORGE/` in your browser.

Sample accounts all use the password `1234`:

| Role | Login |
| --- | --- |
| Admin | `admin@bracu.ac.bd` |
| Student | `partha@g.bracu.ac.bd` |
| Employer | `hr@technova.com` |

## Project structure

```
├── index.php                  Login page (Student / Employer / Admin)
├── login.php, logout.php      Sign in and sign out
├── register.php               Feature 1: student registration form
├── insert_student.php         Feature 1: saves the new student
├── register_employer.php      Employer registration form
├── insert_employer.php        Saves the new employer
├── post_job.php               Feature 2: job form, and the employer's own jobs
├── insert_job.php             Feature 2: saves the job with its tier and skills
├── search_students.php        Feature 3: student search
├── verify_users.php           Feature 4: students and employers waiting for an admin
├── update_verify.php          Feature 4: approve / reject an account
├── review_jobs.php            Feature 4: job listings waiting for an admin
├── update_job.php             Feature 4: approve / reject a job
├── jobs.php                   Feature 5: approved jobs, and why a student can or cannot apply
├── apply_job.php              Feature 5: checks the rules and saves the application
├── semesters.php              Feature 6: list of semesters, and the form to add one
├── insert_semester.php        Feature 6: saves a new semester
├── update_semester.php        Feature 6: opens or closes a semester
├── applicants.php             Feature 7: employer sees the applicants
├── update_application.php     Feature 7: hire / reject
├── my_applications.php        Feature 7: application tracker
├── send_alert.php             Feature 8: employer writes an alert, sees sent ones
├── insert_alert.php           Feature 8: saves the alerts
├── my_alerts.php              Feature 8: student reads alerts
├── analytics.php              Feature 9: admin analytics
├── *_dashboard.php            One dashboard per role
├── header.php                 Top bar shared by logged-in pages
├── DBconnect.php              Database connection (XAMPP)
├── css/style.css
├── database/
│   ├── bracu_coop.sql                 Schema, sample data and trigger (XAMPP)
│   ├── bracu_coop_infinityfree.sql    Same without the trigger, for hosts that create the database for you
│   └── demo_data.sql                  Only the extra demo rows, for a database that has the first sample data
├── docs/                      EER diagram and relational schema, code guide for features 7 to 9
└── vercel/                    Online version for Vercel + TiDB Cloud (see vercel/DEPLOY-VERCEL.md)
```

## Online version

The `vercel/` folder holds the same site prepared for **Vercel** with a **TiDB Cloud** database.
Set Vercel's **Root Directory** to `vercel` and follow [`vercel/DEPLOY-VERCEL.md`](vercel/DEPLOY-VERCEL.md).
Database passwords go in Vercel's Environment Variables, never in this repository.
TiDB has no triggers, so online the same application rules are checked by `apply_job.php` only.

---

## Roadmap

| Date | Milestone | Status |
| --- | --- | --- |
| 06 Dec 2026 | EER diagram, relational schema, 3NF, database in MariaDB | ✅ Done |
| 13 Dec 2026 | Login / logout for all three roles + one feature per member (1, 4, 7) | ✅ Done |
| 27 Dec 2026 | Six core features (two per member) | ✅ Done |
| 03 Jan 2027 | All nine features ready; final demonstration and lab report | 🔜 Planned |

## Team

| Name | Student ID | Features |
| --- | --- | --- |
| Sadman Shahriar Sporsho | 24201270 | 1, 2, 3 |
| Partha Chakraborty | 24201426 | 4, 5, 6 |
| Minhajul Ahmed Pranto | 24101365 | 7, 8, 9 |

---

<sub>Built for CSE370 (Database Systems) at BRAC University.</sub>
