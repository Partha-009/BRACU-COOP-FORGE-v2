-- BRACU-COOP-FORGE | CSE370 Group-4, Section 14

create database bracu_coop;
use bracu_coop;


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


-- Extra sample data for the demo

insert into student values
('22101001', 'Ayesha Siddiqua', 'ayesha@g.bracu.ac.bd', '1234', 'CSE', 3.72, 'A-01', 'Approved', '2026-09-07'),
('22101002', 'Tanvir Hasan', 'tanvir@g.bracu.ac.bd', '1234', 'CSE', 3.10, 'A-01', 'Approved', '2026-09-07'),
('22201003', 'Nafisa Rahman', 'nafisa@g.bracu.ac.bd', '1234', 'EEE', 3.55, 'A-01', 'Approved', '2026-09-08'),
('22201004', 'Rakib Hossain', 'rakib@g.bracu.ac.bd', '1234', 'EEE', 2.95, 'A-01', 'Approved', '2026-09-08'),
('23101005', 'Fahim Chowdhury', 'fahim@g.bracu.ac.bd', '1234', 'BBA', 3.40, 'A-01', 'Approved', '2026-09-09'),
('23101006', 'Sumaiya Akter', 'sumaiya@g.bracu.ac.bd', '1234', 'BBA', 2.70, 'A-01', 'Approved', '2026-05-10'),
('23201007', 'Arif Mahmud', 'arif@g.bracu.ac.bd', '1234', 'CSE', 2.60, 'A-01', 'Approved', '2026-09-09'),
('23201008', 'Lamia Islam', 'lamia@g.bracu.ac.bd', '1234', 'ARC', 3.25, 'A-01', 'Approved', '2026-09-10'),
('23301009', 'Imran Kabir', 'imran@g.bracu.ac.bd', '1234', 'CS', 3.85, 'A-01', 'Approved', '2026-09-10'),
('23301010', 'Tasnim Jahan', 'tasnim@g.bracu.ac.bd', '1234', 'ECO', 3.05, 'A-01', 'Approved', '2026-05-12'),
('24301011', 'Shuvo Das', 'shuvo@g.bracu.ac.bd', '1234', 'CSE', 3.30, null, 'Pending', null),
('24301012', 'Mehjabin Noor', 'mehjabin@g.bracu.ac.bd', '1234', 'EEE', 3.60, 'A-01', 'Rejected', '2026-09-12');

insert into employer values
('E-104', 'BrightLearn Tutors', 'team@brightlearn.com', '1234', '01711000004', 'A-01', 'Approved', '2026-09-05'),
('E-105', 'Dhaka Circuit Labs', 'hr@circuitlabs.com', '1234', '01711000005', 'A-01', 'Approved', '2026-09-06'),
('E-106', 'GreenLeaf Mart', 'jobs@greenleaf.com', '1234', '01711000006', null, 'Pending', null);

insert into student_availability values
('22101001', 'Monday', '10:00', '13:00'),
('22101001', 'Wednesday', '14:00', '17:00'),
('22101002', 'Tuesday', '09:00', '12:00'),
('22201003', 'Sunday', '09:00', '12:00'),
('22201003', 'Thursday', '14:00', '18:00'),
('22201004', 'Saturday', '10:00', '15:00'),
('23101005', 'Wednesday', '09:00', '12:00'),
('23101006', 'Sunday', '15:00', '19:00'),
('23201007', 'Monday', '16:00', '19:00'),
('23201008', 'Tuesday', '13:00', '16:00'),
('23301009', 'Thursday', '09:00', '13:00'),
('23301010', 'Saturday', '14:00', '18:00'),
('24301011', 'Monday', '09:00', '11:00');

insert into student_skill values
('22101001', 'SK-1'),
('22101001', 'SK-4'),
('22101002', 'SK-2'),
('22201003', 'SK-5'),
('22201004', 'SK-5'),
('22201004', 'SK-6'),
('23101005', 'SK-6'),
('23101006', 'SK-6'),
('23201007', 'SK-2'),
('23201008', 'SK-7'),
('23301009', 'SK-1'),
('23301009', 'SK-7'),
('23301010', 'SK-6'),
('24301011', 'SK-1');

insert into job_listing values
('J-5', 'Network Support Assistant', 'Help the IT desk with network and lab issues.', 12000, 12, 'Primary', 'CSE', 'E-101', 'A-01', 'Approved', '2026-09-13'),
('J-6', 'Power Systems Intern', 'Assist engineers with circuit testing.', 16000, 15, 'Primary', 'EEE', 'E-105', 'A-01', 'Approved', '2026-09-13'),
('J-7', 'Business Analyst Trainee', 'Prepare sales reports and dashboards.', 14000, 12, 'Primary', 'BBA', 'E-101', 'A-01', 'Approved', '2026-09-14'),
('J-8', 'Peer Tutor', 'Tutor school students in maths and science.', 7000, 8, 'Secondary', null, 'E-104', 'A-01', 'Approved', '2026-09-14'),
('J-9', 'Store Assistant', 'Weekend shifts at the campus store.', 6500, 10, 'Secondary', null, 'E-102', 'A-01', 'Approved', '2026-09-15'),
('J-10', 'Circuit Lab Helper', 'Keep the lab tidy and log equipment.', 5500, 6, 'Secondary', null, 'E-105', null, 'Pending', null);

insert into primary_job values
('J-5', 1),
('J-6', 2),
('J-7', 2);

insert into secondary_job values
('J-8'),
('J-9'),
('J-10');

insert into job_skill values
('J-5', 'SK-3'),
('J-5', 'SK-4'),
('J-6', 'SK-5'),
('J-7', 'SK-6'),
('J-8', 'SK-7'),
('J-9', 'SK-6'),
('J-10', 'SK-5');

insert into application values
('22101001', 'J-2', 'FAL26', '2026-09-18', 'Hired'),
('22101002', 'J-5', 'FAL26', '2026-09-18', 'Pending'),
('22101002', 'J-1', 'FAL26', '2026-09-19', 'Pending'),
('22201003', 'J-6', 'FAL26', '2026-09-19', 'Hired'),
('22201004', 'J-8', 'FAL26', '2026-09-20', 'Pending'),
('23101005', 'J-7', 'FAL26', '2026-09-20', 'Pending'),
('23101006', 'J-9', 'FAL26', '2026-09-21', 'Hired'),
('23101006', 'J-3', 'SUM26', '2026-06-05', 'Rejected'),
('23201007', 'J-5', 'FAL26', '2026-09-21', 'Rejected'),
('23201007', 'J-3', 'FAL26', '2026-09-25', 'Pending'),
('23201008', 'J-8', 'FAL26', '2026-09-22', 'Pending'),
('23301009', 'J-9', 'FAL26', '2026-09-22', 'Pending'),
('23301010', 'J-3', 'SUM26', '2026-06-08', 'Hired');

insert into notification values
('N-2', 'E-101', '22101002', 'J-5', 'Please bring your CV to the interview on Sunday.', '2026-09-23', '11:00'),
('N-3', 'E-105', '22201003', 'J-6', 'Lab orientation is on Monday at 10am.', '2026-09-24', '09:15'),
('N-4', 'E-104', '23201008', 'J-8', 'Your tutoring schedule has been shared by email.', '2026-09-24', '16:40'),
('N-5', 'E-102', '23101006', 'J-9', 'Your first shift starts on Sunday at 9am.', '2026-09-25', '18:05');


-- ---------------- Trigger (Feature 5) ----------------
-- Runs before every new application. It refuses the row (signal) when
--   1. a Primary job needs a higher CGPA than the student has (tier minimum), or
--   2. the student already has the other job type in the same semester.
-- apply_job.php checks the same rules first, to show a friendly message.
-- The trigger also protects the table when a row is inserted from phpMyAdmin.

delimiter //
create trigger check_application before insert on application
for each row
begin
    declare new_type varchar(10);
    declare student_cgpa decimal(3,2);
    declare needed_cgpa decimal(3,2);
    declare other_type int;

    select job_type into new_type from job_listing where job_id = new.job_id;

    if new_type = 'Primary' then
        select cgpa into student_cgpa from student where student_id = new.student_id;
        select t.min_cgpa into needed_cgpa
        from primary_job p inner join tier t on p.tier_no = t.tier_no
        where p.job_id = new.job_id;
        if student_cgpa < needed_cgpa then
            signal sqlstate '45000' set message_text = 'CGPA is below the minimum for this tier';
        end if;
    end if;

    select count(*) into other_type
    from application a inner join job_listing j on a.job_id = j.job_id
    where a.student_id = new.student_id and a.semester_id = new.semester_id
      and a.status <> 'Rejected' and j.job_type <> new_type;
    if other_type > 0 then
        signal sqlstate '45000' set message_text = 'Only one job type is allowed per semester';
    end if;
end//
delimiter ;
