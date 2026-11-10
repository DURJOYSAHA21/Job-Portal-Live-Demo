-- HireHub Job Portal: demo data
-- Load after schema.sql. All dates are relative to NOW() so dashboards and
-- analytics always look current. Every account here is fictional.
--
-- Demo logins (also listed in README.md):
--   Admin      progga@gmail.com            Progga12@
--   Employer   durjoy@gmail.com            Durjoy12@
--   Recruiter  durjoy.recruiter@gmail.com  Durjoy12@
--   Seeker     prachi@gmail.com            Prachi12@
--   Everyone else (@example.com)           Demo1234@

SET FOREIGN_KEY_CHECKS = 0;
SET NAMES utf8mb4;

-- ---------------------------------------------------------------- lookups

INSERT INTO categories (id, name, description) VALUES
(1, 'Software & IT', 'Software development, IT support, systems'),
(2, 'Marketing',     'Digital marketing, branding, advertising'),
(3, 'Finance',       'Accounting, banking, investments'),
(4, 'Engineering',   'Civil, mechanical, electrical'),
(5, 'Healthcare',    'Doctors, nurses, medical staff'),
(6, 'Education',     'Teachers, trainers, tutors'),
(7, 'Sales',         'Business development, retail, B2B');

INSERT INTO platform_policies (policy_key, policy_value) VALUES
('max_active_applications_per_seeker', '20'),
('max_jobs_per_employer',              '10'),
('resume_visibility_default',          'private');

-- ---------------------------------------------------------------- users
-- 1 admin | 2,5-9,20 employers (20 awaits approval) | 3,10,11 recruiters | 4,12-19 seekers

INSERT INTO users (id, name, email, password_hash, phone, role, is_active, is_verified, created_at) VALUES
(1,  'Progga Fariba Haq',      'progga@gmail.com',           '$2y$10$nsjU2Iiq9Vn9CGKcRuVsYe3VCaCZTFpdGG3w9EXJ6oX6dFQ8o9HaS', '01700000001', 'admin',     1, 1, NOW() - INTERVAL 120 DAY),
(2,  'Durjoy Saha',            'durjoy@gmail.com',           '$2y$10$.Si4L0LdKJIfLXtq7q929O0Z.Mshn8pyFbQhSMkRt4sr.eDyLeOhi', '01700000002', 'employer',  1, 1, NOW() - INTERVAL 100 DAY),
(3,  'Durjoy Saha',            'durjoy.recruiter@gmail.com', '$2y$10$.Si4L0LdKJIfLXtq7q929O0Z.Mshn8pyFbQhSMkRt4sr.eDyLeOhi', '01700000003', 'recruiter', 1, 1, NOW() - INTERVAL 95 DAY),
(4,  'Protiti Sahajee Prachi', 'prachi@gmail.com',           '$2y$10$h58DFh7bRmwmyaTZRA80VO6/4jec710zJLpE8nD78X6pMe2tvpbMO', '01700000004', 'seeker',    1, 1, NOW() - INTERVAL 90 DAY),
(5,  'TechCorp Bangladesh',    'techcorp@example.com',       '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000005', 'employer',  1, 1, NOW() - INTERVAL 88 DAY),
(6,  'Digital Marketing BD',   'digitalbd@example.com',      '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000006', 'employer',  1, 1, NOW() - INTERVAL 80 DAY),
(7,  'Finance Solutions Ltd',  'financebd@example.com',      '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000007', 'employer',  1, 1, NOW() - INTERVAL 75 DAY),
(8,  'BuildRight Engineering', 'buildright@example.com',     '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000008', 'employer',  1, 1, NOW() - INTERVAL 70 DAY),
(9,  'MediCare Hospital',      'medicare@example.com',       '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000009', 'employer',  1, 1, NOW() - INTERVAL 65 DAY),
(10, 'TalentHub Recruiters',   'talenthub@example.com',      '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000010', 'recruiter', 1, 1, NOW() - INTERVAL 60 DAY),
(11, 'Elite Staffing BD',      'elite@example.com',          '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000011', 'recruiter', 1, 1, NOW() - INTERVAL 58 DAY),
(12, 'Ayesha Rahman',          'ayesha@example.com',         '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000012', 'seeker',    1, 1, NOW() - INTERVAL 55 DAY),
(13, 'Tanvir Hossain',         'tanvir@example.com',         '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000013', 'seeker',    1, 1, NOW() - INTERVAL 50 DAY),
(14, 'Nusrat Jahan',           'nusrat@example.com',         '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000014', 'seeker',    1, 1, NOW() - INTERVAL 45 DAY),
(15, 'Rafiul Islam',           'rafiul@example.com',         '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000015', 'seeker',    1, 1, NOW() - INTERVAL 40 DAY),
(16, 'Sadia Karim',            'sadia@example.com',          '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000016', 'seeker',    1, 1, NOW() - INTERVAL 35 DAY),
(17, 'Mehedi Hasan',           'mehedi@example.com',         '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000017', 'seeker',    1, 1, NOW() - INTERVAL 30 DAY),
(18, 'Farhana Akter',          'farhana@example.com',        '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000018', 'seeker',    1, 1, NOW() - INTERVAL 25 DAY),
(19, 'Arif Chowdhury',         'arif@example.com',           '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000019', 'seeker',    1, 1, NOW() - INTERVAL 20 DAY),
(20, 'GreenLeaf Agro',         'greenleaf@example.com',      '$2y$10$0XUyl31x4gx.qI6tAZnx/eJnhuiWltkfkNhu8qqo2zWpBT9daXQtq', '01700000020', 'employer',  1, 0, NOW() - INTERVAL 2 DAY);

-- ---------------------------------------------------------------- profiles

INSERT INTO employer_profiles (id, user_id, company_name, industry, company_size, description, website, address) VALUES
(1, 2,  'Nexus Soft Ltd',         'Software & IT', '51-200',  'Product studio building SaaS for retail and logistics.', 'https://nexussoft.example.com', 'Bashundhara R/A, Dhaka'),
(2, 5,  'TechCorp Bangladesh',    'Software & IT', '201-500', 'Enterprise software and IT services.',                   'https://techcorp.example.com',  'Gulshan 2, Dhaka'),
(3, 6,  'Digital Marketing BD',   'Marketing',     '11-50',   'Performance marketing and brand strategy agency.',       'https://digitalbd.example.com', 'Banani, Dhaka'),
(4, 7,  'Finance Solutions Ltd',  'Finance',       '51-200',  'Accounting, audit and advisory services.',               'https://finsol.example.com',    'Motijheel, Dhaka'),
(5, 8,  'BuildRight Engineering', 'Engineering',   '201-500', 'Civil and structural engineering contractor.',           'https://buildright.example.com','Agrabad, Chattogram'),
(6, 9,  'MediCare Hospital',      'Healthcare',    '500+',    'Multi-specialty hospital and diagnostic centre.',        'https://medicare.example.com',  'Dhanmondi, Dhaka'),
(7, 20, 'GreenLeaf Agro',         'Agriculture',   '11-50',   'Agri-tech startup connecting farmers to markets.',       'https://greenleaf.example.com', 'Rajshahi');

INSERT INTO recruiter_profiles (id, user_id, agency_name, specialization, description, website) VALUES
(1, 3,  'HireBridge Talent',    'Software & IT',          'Tech hiring for startups and product companies.', 'https://hirebridge.example.com'),
(2, 10, 'TalentHub Recruiters', 'Finance, Sales',         'Mid-level and senior placements.',                'https://talenthub.example.com'),
(3, 11, 'Elite Staffing BD',    'Engineering, Healthcare','Specialist and technical staffing.',              'https://elite.example.com');

INSERT INTO seeker_profiles (user_id, headline, summary, skills, years_experience, education_level, current_salary, expected_salary, preferred_location) VALUES
(4,  'Junior Software Developer',  'CSE graduate who enjoys backend work and clean APIs.', 'C#, Java, C++, OOAD, SQL',          1, 'Bachelor''s Degree', 25000, 40000, 'Dhaka'),
(12, 'Frontend Developer',         'Builds accessible React interfaces.',                  'React, JavaScript, CSS, Figma',     2, 'Bachelor''s Degree', 45000, 60000, 'Dhaka'),
(13, 'Backend Engineer',           'APIs, databases and cloud deployment.',                'PHP, Laravel, MySQL, Docker',       4, 'Bachelor''s Degree', 80000, 110000, 'Dhaka'),
(14, 'Digital Marketing Executive','Runs paid social and SEO campaigns.',                  'SEO, Google Ads, Meta Ads',         3, 'Bachelor''s Degree', 35000, 50000, 'Dhaka'),
(15, 'Junior Accountant',          'ACCA part-qualified, strong in reconciliation.',       'Excel, Tally, IFRS',                1, 'Bachelor''s Degree', 22000, 32000, 'Dhaka'),
(16, 'Civil Engineer',             'Site supervision and structural drawings.',            'AutoCAD, ETABS, Site Management',   5, 'Bachelor''s Degree', 70000, 90000, 'Chattogram'),
(17, 'Staff Nurse',                'ICU experience, BLS certified.',                       'Patient Care, ICU, BLS',            3, 'Diploma',            30000, 40000, 'Dhaka'),
(18, 'Data Analyst',               'SQL and dashboards for business teams.',               'Python, SQL, Power BI',             2, 'Master''s Degree',   50000, 70000, 'Dhaka'),
(19, 'Sales Executive',            'B2B sales in FMCG.',                                   'Negotiation, CRM, B2B Sales',       2, 'Bachelor''s Degree', 28000, 38000, 'Sylhet');

-- Resume visibility: NULL follows the admin default (private); these two chose public.
UPDATE seeker_profiles SET resume_visibility = 'public' WHERE user_id IN (12, 13);

-- ---------------------------------------------------------------- jobs
-- Employer 2 (demo) owns 1-5; recruiter user 3 (demo) posts 13-15 for clients.
-- Every recruiter_id column holds recruiter_profiles.id (user 3 = profile 1,
-- user 10 = profile 2), and recruiter_clients.employer_id holds
-- employer_profiles.id: the rule the recruiter module was written for.

INSERT INTO jobs (id, employer_id, recruiter_id, category_id, title, description, requirements, benefits, salary_min, salary_max, location, job_type, experience_level, deadline, status, is_featured, created_at) VALUES
(1,  2,    NULL, 1, 'Backend Developer (PHP)',      'Build and maintain REST APIs for our retail SaaS.',  '2+ years PHP, MySQL, REST',        'Festival bonus, health cover', 60000, 90000,  'Dhaka',      'full-time', 'mid',    CURDATE() + INTERVAL 20 DAY, 'active', 1, NOW() - INTERVAL 18 DAY),
(2,  2,    NULL, 1, 'Frontend Developer (React)',   'Own the dashboard UI for logistics customers.',      'React, TypeScript, CSS',            'Remote Fridays',              50000, 75000,  'Dhaka',      'full-time', 'mid',    CURDATE() + INTERVAL 25 DAY, 'active', 0, NOW() - INTERVAL 12 DAY),
(3,  2,    NULL, 1, 'Software Engineering Intern',  'Six-month paid internship across the stack.',        'Final-year CSE student',            'Mentorship, certificate',     15000, 20000,  'Dhaka',      'part-time', 'entry',  CURDATE() + INTERVAL 10 DAY, 'active', 0, NOW() - INTERVAL 6 DAY),
(4,  2,    NULL, 1, 'QA Engineer',                  'Manual and automated testing.',                      'Selenium, test plans',              'Health cover',                40000, 55000,  'Dhaka',      'full-time', 'entry',  CURDATE() - INTERVAL 5 DAY,  'closed', 0, NOW() - INTERVAL 45 DAY),
(5,  2,    NULL, 1, 'DevOps Engineer',              'CI/CD and cloud infrastructure.',                    'Docker, Linux, AWS',                'Stock options',               90000, 130000, 'Remote',     'remote',    'senior', CURDATE() + INTERVAL 30 DAY, 'draft',  0, NOW() - INTERVAL 1 DAY),
(6,  5,    NULL, 1, 'Senior Java Developer',        'Banking integration projects.',                      '5+ years Java, Spring',             'Provident fund',             120000, 160000, 'Dhaka',      'full-time', 'senior', CURDATE() + INTERVAL 15 DAY, 'active', 1, NOW() - INTERVAL 20 DAY),
(7,  5,    NULL, 1, 'Data Analyst',                 'Reporting and BI for enterprise clients.',           'SQL, Power BI',                     'Lunch, transport',            50000, 70000,  'Dhaka',      'full-time', 'mid',    CURDATE() + INTERVAL 12 DAY, 'active', 0, NOW() - INTERVAL 9 DAY),
(8,  6,    NULL, 2, 'Digital Marketing Executive',  'Plan and run paid campaigns.',                       'Meta Ads, Google Ads',              'Performance bonus',           30000, 45000,  'Dhaka',      'full-time', 'entry',  CURDATE() + INTERVAL 14 DAY, 'active', 0, NOW() - INTERVAL 8 DAY),
(9,  7,    NULL, 3, 'Junior Accountant',            'Bookkeeping and monthly close.',                     'B.Com, Excel',                      'Festival bonus',              22000, 30000,  'Dhaka',      'full-time', 'entry',  CURDATE() + INTERVAL 18 DAY, 'active', 0, NOW() - INTERVAL 15 DAY),
(10, 8,    NULL, 4, 'Site Engineer (Civil)',        'Supervise high-rise construction.',                  'B.Sc Civil, 3+ years',              'Site allowance',              60000, 85000,  'Chattogram', 'full-time', 'mid',    CURDATE() + INTERVAL 22 DAY, 'active', 0, NOW() - INTERVAL 11 DAY),
(11, 9,    NULL, 5, 'ICU Staff Nurse',              'Rotating shifts in the ICU.',                        'Diploma in Nursing, BNMC reg.',     'Night allowance',             30000, 42000,  'Dhaka',      'full-time', 'mid',    CURDATE() + INTERVAL 9 DAY,  'active', 1, NOW() - INTERVAL 7 DAY),
(12, 9,    NULL, 5, 'Medical Officer',              'Outpatient department.',                             'MBBS, BMDC reg.',                   'Housing',                     70000, 90000,  'Dhaka',      'full-time', 'mid',    CURDATE() - INTERVAL 2 DAY,  'closed', 0, NOW() - INTERVAL 40 DAY),
(13, 5,    1,    1, 'Laravel Developer',            'Client project via HireBridge.',                     'Laravel, MySQL, 3+ years',          'Hybrid work',                 70000, 100000, 'Dhaka',      'full-time', 'mid',    CURDATE() + INTERVAL 16 DAY, 'active', 0, NOW() - INTERVAL 10 DAY),
(14, 6,    1,    2, 'Content Strategist (Contract)','Three-month content sprint.',                        'Portfolio required',                'Flexible hours',              40000, 50000,  'Remote',     'contract',  'mid',    CURDATE() + INTERVAL 8 DAY,  'active', 0, NOW() - INTERVAL 5 DAY),
(15, NULL, 1,    1, 'Mobile Developer (Flutter)',   'Confidential client, fintech.',                      'Flutter, REST, 2+ years',           'Competitive',                 60000, 90000,  'Dhaka',      'full-time', 'mid',    CURDATE() + INTERVAL 21 DAY, 'active', 0, NOW() - INTERVAL 3 DAY),
(16, 7,    2,    3, 'Finance Manager',              'Lead a five-person finance team.',                   'CA/ACCA, 7+ years',                 'Car allowance',              150000, 200000, 'Dhaka',      'full-time', 'senior', CURDATE() + INTERVAL 28 DAY, 'active', 0, NOW() - INTERVAL 4 DAY);

-- ---------------------------------------------------------------- applications
-- Covers every status so each module's filters and analytics have data.

INSERT INTO applications (id, job_id, seeker_id, recruiter_id, cover_letter, status, applied_at) VALUES
(1,  1,  13, NULL, 'Four years building PHP APIs; keen to work on retail SaaS.', 'interview',   NOW() - INTERVAL 16 DAY),
(2,  1,  4,  NULL, 'Recent graduate with strong OOP and SQL foundations.',       'reviewed',    NOW() - INTERVAL 14 DAY),
(3,  1,  18, NULL, 'Data background, moving into backend work.',                 'rejected',    NOW() - INTERVAL 13 DAY),
(4,  2,  12, NULL, 'Two years of React; portfolio attached.',                    'shortlisted', NOW() - INTERVAL 10 DAY),
(5,  2,  4,  NULL, 'Built several React projects at university.',                'submitted',   NOW() - INTERVAL 2 DAY),
(6,  3,  4,  NULL, 'Final-year student looking for an internship.',              'submitted',   NOW() - INTERVAL 1 DAY),
(7,  4,  12, NULL, 'Interested in moving into QA automation.',                   'hired',       NOW() - INTERVAL 40 DAY),
(8,  6,  13, NULL, 'Some Java experience alongside PHP.',                        'rejected',    NOW() - INTERVAL 18 DAY),
(9,  7,  18, NULL, 'SQL and Power BI daily for two years.',                      'shortlisted', NOW() - INTERVAL 7 DAY),
(10, 8,  14, NULL, 'Three years running paid campaigns.',                        'interview',   NOW() - INTERVAL 6 DAY),
(11, 9,  15, NULL, 'ACCA part-qualified.',                                       'submitted',   NOW() - INTERVAL 4 DAY),
(12, 10, 16, NULL, 'Five years on high-rise sites.',                             'shortlisted', NOW() - INTERVAL 9 DAY),
(13, 11, 17, NULL, 'ICU nurse, BLS certified.',                                  'hired',       NOW() - INTERVAL 5 DAY),
(14, 13, 13, 1,    'Laravel is my main framework.',                              'interview',   NOW() - INTERVAL 8 DAY),
(15, 13, 4,  1,    'Learning Laravel, strong PHP basics.',                       'withdrawn',   NOW() - INTERVAL 7 DAY),
(16, 14, 14, 1,    'Content and SEO portfolio attached.',                        'shortlisted', NOW() - INTERVAL 4 DAY),
(17, 15, 12, 1,    'Some Flutter side projects.',                                'submitted',   NOW() - INTERVAL 2 DAY),
(18, 16, 15, 2,    'Aiming for a management track.',                             'rejected',    NOW() - INTERVAL 3 DAY),
(19, 7,  4,  NULL, 'Comfortable with SQL reporting.',                            'submitted',   NOW() - INTERVAL 3 DAY),
(20, 11, 19, NULL, 'Career change into healthcare admin.',                       'rejected',    NOW() - INTERVAL 6 DAY);

-- ---------------------------------------------------------------- activity

INSERT INTO messages (sender_id, recipient_id, application_id, body, sent_at, is_read) VALUES
(2, 13, 1,  'Thanks for applying. Are you free for an interview on Sunday at 11am?', NOW() - INTERVAL 12 DAY, 1),
(13, 2, 1,  'Yes, Sunday 11am works. Looking forward to it.',                     NOW() - INTERVAL 12 DAY, 1),
(2, 4,  2,  'We are reviewing your application and will update you this week.',  NOW() - INTERVAL 10 DAY, 0),
(3, 13, 14, 'The client would like a technical round next week.',                NOW() - INTERVAL 6 DAY,  1);

INSERT INTO recruiter_clients (recruiter_id, employer_id, company_name_override, added_at) VALUES
(1,  2,    NULL,                  NOW() - INTERVAL 30 DAY),
(1,  3,    NULL,                  NOW() - INTERVAL 25 DAY),
(1,  NULL, 'Confidential Fintech',NOW() - INTERVAL 5 DAY),
(2,  4,    NULL,                  NOW() - INTERVAL 20 DAY);

INSERT INTO recruiter_outreach (recruiter_id, seeker_id, job_id, message, status, sent_at) VALUES
(1, 13, 13, 'Your Laravel experience fits a client role. Interested?', 'responded', NOW() - INTERVAL 9 DAY),
(1, 12, 15, 'A fintech client is hiring Flutter developers.',          'read',      NOW() - INTERVAL 3 DAY),
(1, 18, NULL,'Keeping you in mind for upcoming data roles.',            'sent',      NOW() - INTERVAL 1 DAY),
(2, 15, 16,'Would you consider a finance manager role?',               'read',      NOW() - INTERVAL 3 DAY),
(1, 4,  13, 'A client is hiring Laravel developers. Interested?',       'sent',      NOW() - INTERVAL 2 DAY);

INSERT INTO saved_jobs (user_id, job_id, saved_at) VALUES
(4, 1, NOW() - INTERVAL 15 DAY),
(4, 6, NOW() - INTERVAL 10 DAY),
(12, 2, NOW() - INTERVAL 11 DAY);

INSERT INTO job_alerts (seeker_id, keyword, category_id, location, job_type, created_at) VALUES
(4, 'developer', 1, 'Dhaka', 'full-time', NOW() - INTERVAL 20 DAY),
(18, 'analyst',  1, 'Dhaka', NULL,        NOW() - INTERVAL 8 DAY);

INSERT INTO notifications (user_id, message, link, is_read, created_at) VALUES
(4,  'Your application for Backend Developer (PHP) was reviewed.', NULL, 0, NOW() - INTERVAL 10 DAY),
(13, 'You have been invited to an interview.',                     NULL, 1, NOW() - INTERVAL 12 DAY);

INSERT INTO complaints (submitter_id, subject_id, description, status, admin_note, created_at, resolved_at) VALUES
(4,  6,  'Job post asked for a payment before the interview.', 'resolved', 'Warned employer; post edited.', NOW() - INTERVAL 20 DAY, NOW() - INTERVAL 18 DAY),
(2,  19, 'Applicant sent repeated off-topic messages.',        'open',     NULL,                            NOW() - INTERVAL 2 DAY,  NULL);

INSERT INTO announcements (title, body, created_by, created_at) VALUES
('Welcome to HireHub', 'Employers can now post up to 10 active jobs.', 1, NOW() - INTERVAL 30 DAY);

INSERT INTO admin_actions (admin_id, target_user_id, action_type, note, created_at) VALUES
(1, 6, 'warn', 'Removed payment request from job post.', NOW() - INTERVAL 18 DAY);

SET FOREIGN_KEY_CHECKS = 1;
