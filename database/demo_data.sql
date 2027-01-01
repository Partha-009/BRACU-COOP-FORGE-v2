-- Extra sample data for the demo: 12 students, 3 employers, 6 jobs, 13 applications, 4 alerts.
-- bracu_coop.sql ALREADY contains these rows, so do not run this file after importing it
-- (every row would give a "Duplicate entry" error).
-- Use it only for an older database that still has just the first 4 students, for example the
-- online TiDB database. All passwords are 1234.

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
