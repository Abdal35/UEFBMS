-- Optional practice data. Run after schema.sql or export.sql.
-- Uses stable references and leaves existing bookings and decisions untouched.
USE university_event_booking;
SET time_zone='+05:00';
SET NAMES utf8mb4;
DROP TEMPORARY TABLE IF EXISTS demo_schedule;
CREATE TEMPORARY TABLE demo_schedule (
 code VARCHAR(32) PRIMARY KEY, title VARCHAR(150), department VARCHAR(150),
 category VARCHAR(100), venue VARCHAR(150), owner_email VARCHAR(180),
 day_offset INT, starts TIME, ends TIME, people INT, stage VARCHAR(30), note VARCHAR(255)
);
INSERT INTO demo_schedule VALUES
('DEMO-001','Campus Photography Walk','Fine Arts','Workshop','Seminar Hall B','student@campus.test',1,'09:00','10:00',48,'Submitted',''),
('DEMO-002','Data Visualization Lab','Computer Science','Practical','Computer Lab 1','faculty@campus.test',1,'13:00','15:00',35,'Review',''),
('DEMO-003','Entrepreneurship Roundtable','Business','Meeting','Conference Room','student@campus.test',2,'10:00','11:30',24,'Forwarded',''),
('DEMO-004','Annual Literature Festival','English','Festival','Main Auditorium','faculty@campus.test',2,'14:00','17:00',400,'Approved',''),
('DEMO-005','Interdepartmental Badminton','Sports Sciences','Tournament','Sports Hall','student@campus.test',3,'15:00','18:00',150,'Approved',''),
('DEMO-006','Accessible Web Design','Computer Science','Workshop','Computer Lab 2','student@campus.test',4,'09:00','11:00',30,'Approved',''),
('DEMO-007','Interface Design Critique','Fine Arts','Seminar','Computer Lab 2','faculty@campus.test',4,'11:00','12:00',25,'Forwarded',''),
('DEMO-008','Research Methods Seminar','Education','Seminar','Seminar Hall A','faculty@campus.test',5,'09:00','10:30',115,'Submitted',''),
('DEMO-009','Student Debate Finals','English','Competition','Main Auditorium','student@campus.test',6,'12:00','14:00',320,'Review',''),
('DEMO-010','Career Mentoring Session','Business','Workshop','Seminar Hall B','faculty@campus.test',7,'10:00','12:00',80,'Approved',''),
('DEMO-011','Student Business Pitch','Business','Competition','Conference Room','student@campus.test',5,'12:00','14:00',20,'Declined','Please include the judging panel and assessment criteria.'),
('DEMO-012','Programming Bootcamp','Computer Science','Practical','Computer Lab 1','faculty@campus.test',6,'08:00','11:00',38,'Rejected','The requested software is unavailable in this lab.'),
('DEMO-013','Arts Society Planning','Fine Arts','Meeting','Conference Room','student@campus.test',4,'15:00','16:00',18,'Cancelled','The planning meeting was moved online.'),
('DEMO-014','Graduate Research Colloquium','Education','Seminar','Seminar Hall A','faculty@campus.test',-2,'10:00','12:00',100,'Approved',''),
('DEMO-015','Student Volunteer Orientation','Social Sciences','Orientation','Main Auditorium','student@campus.test',-1,'09:00','11:00',250,'Approved',''),
('DEMO-016','Faculty Sports Day','Sports Sciences','Tournament','Sports Hall','faculty@campus.test',8,'14:00','17:00',145,'Cancelled','The department will reschedule after exams.');

START TRANSACTION;
SELECT facility_id FROM facilities ORDER BY facility_id FOR UPDATE;
SET @coordinator=(SELECT user_id FROM users WHERE email='coordinator@campus.test' AND role='Coordinator' AND active=1);
SET @manager=(SELECT user_id FROM users WHERE email='manager@campus.test' AND role='Facility Manager' AND active=1);
DELETE d FROM demo_schedule d LEFT JOIN events e ON e.request_code=d.code
WHERE e.event_id IS NOT NULL OR @coordinator IS NULL OR @manager IS NULL;

INSERT INTO events(request_code,title,description,category,department,organizer_id,event_date,start_time,end_time,expected_attendance,contact_name,contact_phone,contact_email,created_at)
SELECT d.code,d.title,CONCAT(d.title,' for the ',d.department,' department. Please arrive ten minutes before the start.'),d.category,d.department,u.user_id,
 DATE_ADD(CURDATE(),INTERVAL d.day_offset DAY),d.starts,d.ends,d.people,u.full_name,'03000000000',u.email,
 DATE_SUB(NOW(),INTERVAL (120+CAST(RIGHT(d.code,2) AS UNSIGNED)) HOUR)
FROM demo_schedule d JOIN facilities f ON f.name=d.venue JOIN users u ON u.email=d.owner_email
WHERE f.active=1 AND u.active=1 AND u.role IN ('Student','Faculty') AND d.people<=f.capacity
AND NOT EXISTS(SELECT 1 FROM bookings b JOIN events other USING(event_id)
 WHERE b.facility_id=f.facility_id AND b.final_status IN ('Pending','Approved')
 AND other.event_date=DATE_ADD(CURDATE(),INTERVAL d.day_offset DAY)
 AND other.start_time<d.ends AND other.end_time>d.starts)
ORDER BY d.code;

INSERT INTO bookings(event_id,requester_id,facility_id,coordinator_status,facility_status,final_status)
SELECT e.event_id,e.organizer_id,f.facility_id,
 CASE d.stage WHEN 'Declined' THEN 'Rejected' WHEN 'Review' THEN 'Under Review' WHEN 'Submitted' THEN 'Pending' WHEN 'Cancelled' THEN 'Pending' ELSE 'Approved' END,
 IF(d.stage IN ('Approved','Rejected'),d.stage,'Pending'),
 CASE WHEN d.stage='Declined' THEN 'Rejected' WHEN d.stage IN ('Approved','Rejected','Cancelled') THEN d.stage ELSE 'Pending' END
FROM demo_schedule d JOIN events e ON e.request_code=d.code JOIN facilities f ON f.name=d.venue ORDER BY d.code;

INSERT INTO approval_history(booking_id,actor_id,action,old_status,new_status,note,action_time)
SELECT b.booking_id,
 CASE n WHEN 1 THEN b.requester_id WHEN 4 THEN @manager WHEN 5 THEN b.requester_id ELSE @coordinator END,
 CASE n WHEN 1 THEN 'Submit' WHEN 2 THEN 'Open for review' WHEN 5 THEN 'Cancel' ELSE IF(d.stage='Declined' OR (n=4 AND d.stage='Rejected'),'Reject','Approve') END,
 CASE n WHEN 1 THEN NULL WHEN 3 THEN 'Under Review' WHEN 4 THEN 'Awaiting Facility Approval' ELSE 'Submitted' END,
 CASE n WHEN 1 THEN 'Submitted' WHEN 2 THEN 'Under Review' WHEN 3 THEN IF(d.stage='Declined','Rejected','Awaiting Facility Approval') WHEN 4 THEN d.stage ELSE 'Cancelled' END,
 IF(n IN (4,5) OR (n=3 AND d.stage='Declined'),d.note,''),
 DATE_ADD(e.created_at,INTERVAL (n-1) HOUR)
FROM demo_schedule d JOIN events e ON e.request_code=d.code JOIN bookings b USING(event_id)
CROSS JOIN (SELECT 1 n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5) steps
WHERE n=1 OR (n=2 AND d.stage NOT IN ('Submitted','Cancelled')) OR
 (n=3 AND d.stage IN ('Forwarded','Approved','Rejected','Declined')) OR
 (n=4 AND d.stage IN ('Approved','Rejected')) OR (n=5 AND d.stage='Cancelled')
ORDER BY b.booking_id,n;
COMMIT;
DROP TEMPORARY TABLE demo_schedule;
