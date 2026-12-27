-- BRACU-COOP-FORGE | CSE370 Group-4, Section 14



create table admin (
    admin_id varchar(10) not null,
    name varchar(50) not null,
    email varchar(100) not null,
    password varchar(50) not null,
    primary key (admin_id));


create table semester (
    semester_id varchar(10) not null,
    name varchar(20) not null,
    start_date date,
    end_date date,
    status varchar(10) not null,
    primary key (semester_id),
    check (status in ('Open', 'Closed')));


create table tier (
    tier_no int not null,
    min_cgpa decimal(3,2) not null,
    label varchar(20),
    primary key (tier_no),
    check (tier_no >= 1 and tier_no <= 3),
    check (min_cgpa >= 0 and min_cgpa <= 4));


create table student (
    student_id varchar(10) not null,
    name varchar(50) not null,
    email varchar(100) not null,
    password varchar(50) not null,
    department varchar(10) not null,
    cgpa decimal(3,2) not null,
    admin_id varchar(10),
    verify_status varchar(20) not null,
    verify_date date,
    primary key (student_id),
    foreign key (admin_id) references admin(admin_id),
    check (cgpa >= 0 and cgpa <= 4));


create table employer (
    employer_id varchar(10) not null,
    name varchar(100) not null,
    email varchar(100) not null,
    password varchar(50) not null,
    contact varchar(20),
    admin_id varchar(10),
    verify_status varchar(20) not null,
    verify_date date,
    primary key (employer_id),
    foreign key (admin_id) references admin(admin_id));


create table student_availability (
    student_id varchar(10) not null,
    day varchar(10) not null,
    start_time char(5) not null,
    end_time char(5) not null,
    primary key (student_id, day, start_time),
    foreign key (student_id) references student(student_id),
    check (end_time > start_time));


create table skill (
    skill_id varchar(10) not null,
    skill_name varchar(50) not null,
    primary key (skill_id));


create table student_skill (
    student_id varchar(10) not null,
    skill_id varchar(10) not null,
    primary key (student_id, skill_id),
    foreign key (student_id) references student(student_id),
    foreign key (skill_id) references skill(skill_id));


create table job_listing (
    job_id varchar(10) not null,
    title varchar(100) not null,
    description varchar(255),
    payment int not null,
    hours int not null,
    job_type varchar(10) not null,
    department varchar(10),
    employer_id varchar(10) not null,
    admin_id varchar(10),
    status varchar(20) not null,
    review_date date,
    primary key (job_id),
    foreign key (employer_id) references employer(employer_id),
    foreign key (admin_id) references admin(admin_id),
    check (payment >= 0),
    check (hours > 0),
    check (job_type in ('Primary', 'Secondary')));


create table primary_job (
    job_id varchar(10) not null,
    tier_no int not null,
    primary key (job_id),
    foreign key (job_id) references job_listing(job_id),
    foreign key (tier_no) references tier(tier_no));


create table secondary_job (
    job_id varchar(10) not null,
    primary key (job_id),
    foreign key (job_id) references job_listing(job_id));


create table job_skill (
    job_id varchar(10) not null,
    skill_id varchar(10) not null,
    primary key (job_id, skill_id),
    foreign key (job_id) references job_listing(job_id),
    foreign key (skill_id) references skill(skill_id));


create table application (
    student_id varchar(10) not null,
    job_id varchar(10) not null,
    semester_id varchar(10) not null,
    application_date date not null,
    status varchar(20) not null,
    primary key (student_id, job_id),
    foreign key (student_id) references student(student_id),
    foreign key (job_id) references job_listing(job_id),
    foreign key (semester_id) references semester(semester_id),
    check (status in ('Pending', 'Hired', 'Rejected')));


create table notification (
    notification_id varchar(10) not null,
    employer_id varchar(10) not null,
    student_id varchar(10) not null,
    job_id varchar(10) not null,
    message varchar(255) not null,
    date date not null,
    time char(5) not null,
    primary key (notification_id),
    foreign key (employer_id) references employer(employer_id),
    foreign key (student_id) references student(student_id),
    foreign key (job_id) references job_listing(job_id));


-- ---------------- Sample data ----------------

insert into admin values
('A-01', 'Coop Admin', 'admin@bracu.ac.bd', '1234');

insert into semester values
('SUM26', 'Summer 2026', '2026-05-01', '2026-08-31', 'Closed'),
('FAL26', 'Fall 2026', '2026-09-01', '2026-12-31', 'Open');

insert into tier values
(1, 2.50, 'Entry'),
(2, 3.00, 'Moderate'),
(3, 3.50, 'Top');

insert into student values
('24201270', 'Sadman Shahriar Sporsho', 'sadman@g.bracu.ac.bd', '1234', 'CSE', 3.65, 'A-01', 'Approved', '2026-09-05'),
('24201426', 'Partha Chakraborty', 'partha@g.bracu.ac.bd', '1234', 'CSE', 3.20, 'A-01', 'Approved', '2026-09-05'),
('24101365', 'Minhajul Ahmed Pranto', 'pranto@g.bracu.ac.bd', '1234', 'EEE', 2.80, 'A-01', 'Approved', '2026-09-06'),
('24301111', 'Nusrat Jahan', 'nusrat@g.bracu.ac.bd', '1234', 'BBA', 3.90, null, 'Pending', null);

insert into employer values
('E-101', 'TechNova Ltd.', 'hr@technova.com', '1234', '01711000001', 'A-01', 'Approved', '2026-09-03'),
('E-102', 'Campus Cafe', 'cafe@campus.com', '1234', '01711000002', 'A-01', 'Approved', '2026-09-04'),
('E-103', 'PowerGrid Partners', 'jobs@powergrid.com', '1234', '01711000003', null, 'Pending', null);

insert into student_availability values
('24201270', 'Sunday', '14:00', '17:00'),
('24201270', 'Tuesday', '10:00', '13:00'),
('24201426', 'Monday', '15:00', '18:00'),
('24201426', 'Saturday', '09:00', '12:00'),
('24101365', 'Thursday', '11:00', '16:00');

insert into skill values
('SK-1', 'Python'),
('SK-2', 'Web Development'),
('SK-3', 'Cybersecurity'),
('SK-4', 'Cloud Computing'),
('SK-5', 'Circuit Design'),
('SK-6', 'Customer Service'),
('SK-7', 'Tutoring');

insert into student_skill values
('24201270', 'SK-1'),
('24201270', 'SK-2'),
('24201426', 'SK-3'),
('24201426', 'SK-4'),
('24201426', 'SK-7'),
('24101365', 'SK-5'),
('24101365', 'SK-6');

insert into job_listing values
('J-1', 'Junior Web Developer Intern', 'Build internal dashboards with PHP and MySQL.', 15000, 15, 'Primary', 'CSE', 'E-101', 'A-01', 'Approved', '2026-09-10'),
('J-2', 'Cloud Support Trainee', 'Assist the cloud team with deployments.', 20000, 20, 'Primary', 'CSE', 'E-101', 'A-01', 'Approved', '2026-09-11'),
('J-3', 'Barista', 'Evening shifts at the campus cafe.', 6000, 10, 'Secondary', null, 'E-102', 'A-01', 'Approved', '2026-09-12'),
('J-4', 'Math Tutor', 'Tutor first-year students in calculus.', 5000, 6, 'Secondary', null, 'E-102', null, 'Pending', null);

insert into primary_job values
('J-1', 2),
('J-2', 3);

insert into secondary_job values
('J-3'),
('J-4');

insert into job_skill values
('J-1', 'SK-1'),
('J-1', 'SK-2'),
('J-2', 'SK-4'),
('J-3', 'SK-6'),
('J-4', 'SK-7');

insert into application values
('24201270', 'J-1', 'FAL26', '2026-09-15', 'Hired'),
('24201426', 'J-1', 'FAL26', '2026-09-16', 'Pending'),
('24101365', 'J-3', 'FAL26', '2026-09-17', 'Rejected'),
('24201426', 'J-3', 'SUM26', '2026-06-10', 'Hired');

insert into notification values
('N-1', 'E-101', '24201426', 'J-2', 'Urgent opening for Cloud Support Trainee, apply this week!', '2026-09-20', '10:30');


-- Login sessions (needed on Vercel, where PHP cannot keep session files)
create table sessions (
    session_id varchar(128) not null,
    data text not null,
    last_access int not null,
    primary key (session_id));
