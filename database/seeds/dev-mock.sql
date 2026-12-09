-- Demo data for every built table. Run after dev-users.sql and dev-deliveries.sql.
-- Safe to re-run: rows are keyed on email, licence, image name or message text.
-- All accounts use the password MedReach@123. Dates are relative to NOW().

SET @pw = '$2y$10$TYcDGCuzqecCND17CCEtXefzuGtbjphMffH3oDnAwCx/aT.pe5nb.';

INSERT INTO `USER` (first_name, last_name, email, password_hash, phone, role, status, is_verified, created_at) VALUES
  ('Sunethra',  'Fernando',       'sunethra.fernando@medreach.test',   @pw, '077 312 4589', 'patient',    'active',      TRUE,  NOW() - INTERVAL 171 DAY),
  ('Ruwan',     'Silva',          'ruwan.silva@medreach.test',         @pw, '071 845 2290', 'patient',    'active',      TRUE,  NOW() - INTERVAL 158 DAY),
  ('Ishara',    'Jayasinghe',     'ishara.jayasinghe@medreach.test',   @pw, '076 553 1047', 'patient',    'active',      TRUE,  NOW() - INTERVAL 133 DAY),
  ('Tharindu',  'Wickramasinghe', 'tharindu.w@medreach.test',          @pw, '070 228 9154', 'patient',    'active',      TRUE,  NOW() - INTERVAL 97 DAY),
  ('Malini',    'Gunasekara',     'malini.gunasekara@medreach.test',   @pw, '077 904 3381', 'patient',    'active',      TRUE,  NOW() - INTERVAL 76 DAY),
  ('Fathima',   'Rizwan',         'fathima.rizwan@medreach.test',      @pw, '075 671 2208', 'patient',    'active',      TRUE,  NOW() - INTERVAL 44 DAY),
  ('Arjun',     'Selvaraj',       'arjun.selvaraj@medreach.test',      @pw, '072 390 6615', 'patient',    'deactivated', TRUE,  NOW() - INTERVAL 38 DAY),
  ('Chamari',   'Dissanayake',    'chamari.d@medreach.test',           @pw, '078 116 4472', 'patient',    'active',      TRUE,  NOW() - INTERVAL 9 DAY),
  ('Kusuma',    'Perera',         'kusuma.perera@medreach.test',       @pw, '071 234 5678', 'patient',    'active',      TRUE,  NOW() - INTERVAL 150 DAY),
  ('Sahan',     'Perera',         'sahan.perera@medreach.test',        @pw, '071 234 5678', 'patient',    'active',      TRUE,  NOW() - INTERVAL 120 DAY),
  ('Ruvini',    'Jayawardena',    'ruvini.jayawardena@medreach.test',  @pw, '011 258 4410', 'pharmacist', 'active',      TRUE,  NOW() - INTERVAL 175 DAY),
  ('Ahamed',    'Nizar',          'ahamed.nizar@medreach.test',        @pw, '011 259 7731', 'pharmacist', 'active',      TRUE,  NOW() - INTERVAL 168 DAY),
  ('Priyanka',  'Senanayake',     'priyanka.senanayake@medreach.test', @pw, '011 282 6093', 'pharmacist', 'active',      TRUE,  NOW() - INTERVAL 160 DAY),
  ('Lakmal',    'Bandara',        'lakmal.bandara@medreach.test',      @pw, '011 257 1120', 'pharmacist', 'active',      TRUE,  NOW() - INTERVAL 140 DAY),
  ('Shalini',   'Ratnam',         'shalini.ratnam@medreach.test',      @pw, '011 250 8846', 'pharmacist', 'active',      TRUE,  NOW() - INTERVAL 112 DAY),
  ('Chathura',  'Peiris',         'chathura.peiris@medreach.test',     @pw, '011 258 3307', 'pharmacist', 'active',      TRUE,  NOW() - INTERVAL 88 DAY),
  ('Nadeesha',  'Kulatunga',      'nadeesha.kulatunga@medreach.test',  @pw, '011 273 5592', 'pharmacist', 'active',      TRUE,  NOW() - INTERVAL 61 DAY),
  ('Mahesh',    'Wijeratne',      'mahesh.wijeratne@medreach.test',    @pw, '091 223 4178', 'pharmacist', 'active',      TRUE,  NOW() - INTERVAL 33 DAY),
  ('Kavindu',   'Herath',         'kavindu.herath@medreach.test',      @pw, '081 238 9065', 'pharmacist', 'pending',     TRUE,  NOW() - INTERVAL 3 DAY),
  ('Dulani',    'Abeykoon',       'dulani.abeykoon@medreach.test',     @pw, '052 222 7314', 'pharmacist', 'pending',     TRUE,  NOW() - INTERVAL 1 DAY),
  ('Dinesh',    'Kumara',         'dinesh.kumara@medreach.test',       @pw, '077 451 8823', 'delivery',   'active',      TRUE,  NOW() - INTERVAL 146 DAY),
  ('Rizwan',    'Ahamed',         'rizwan.ahamed@medreach.test',       @pw, '075 330 1946', 'delivery',   'active',      TRUE,  NOW() - INTERVAL 102 DAY),
  ('Pradeep',   'Silva',          'pradeep.silva@medreach.test',       @pw, '071 902 5571', 'delivery',   'active',      TRUE,  NOW() - INTERVAL 27 DAY)
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);

INSERT INTO PATIENT (user_id, date_of_birth, address, is_guardian)
SELECT u.user_id, r.dob, r.addr, FALSE
FROM (
  SELECT 'sunethra.fernando@medreach.test' email, DATE '1979-06-21' dob, '27 Fife Road, Colombo 05' addr
  UNION ALL SELECT 'ruwan.silva@medreach.test',       DATE '1985-11-03', '9 Sea Avenue, Colombo 03'
  UNION ALL SELECT 'ishara.jayasinghe@medreach.test', DATE '1992-02-14', '41 Stanley Thilakaratne Mawatha, Nugegoda'
  UNION ALL SELECT 'tharindu.w@medreach.test',        DATE '1998-09-30', '15 Hill Street, Dehiwala'
  UNION ALL SELECT 'malini.gunasekara@medreach.test', DATE '1964-04-08', '102 Kynsey Road, Colombo 08'
  UNION ALL SELECT 'fathima.rizwan@medreach.test',    DATE '1990-12-19', '6 Hampden Lane, Colombo 06'
  UNION ALL SELECT 'arjun.selvaraj@medreach.test',    DATE '1987-07-25', '33 Ramanathan Place, Colombo 06'
  UNION ALL SELECT 'chamari.d@medreach.test',         DATE '2001-01-11', '8 Pagoda Road, Nugegoda'
) r
JOIN `USER` u ON u.email = r.email
ON DUPLICATE KEY UPDATE address = VALUES(address);

UPDATE PATIENT SET date_of_birth = COALESCE(date_of_birth, DATE '1974-05-17')
WHERE user_id = (SELECT user_id FROM `USER` WHERE email = 'patient@medreach.test');

-- Dependents managed by the demo guardian (Nimal Perera).
INSERT INTO PATIENT (user_id, date_of_birth, address, is_guardian, managed_by_patient_id)
SELECT u.user_id, r.dob, '12 Galle Road, Colombo 03', FALSE, g.patient_id
FROM (
  SELECT 'kusuma.perera@medreach.test' email, DATE '1951-03-14' dob
  UNION ALL SELECT 'sahan.perera@medreach.test', DATE '2013-08-02'
) r
JOIN `USER` u ON u.email = r.email
JOIN `USER` gu ON gu.email = 'patient@medreach.test'
JOIN PATIENT g ON g.user_id = gu.user_id
ON DUPLICATE KEY UPDATE managed_by_patient_id = VALUES(managed_by_patient_id);

INSERT INTO PHARMACY (name, licence_no, address, city, operating_hours, avg_rating, status, created_at) VALUES
  ('CityHealth Pharmacy',   'PH-2023-0418', '18 Galle Road',           'Colombo 03',   '7 AM – 11 PM',   4.8, 'active',  NOW() - INTERVAL 175 DAY),
  ('MediCare Plus',         'PH-2022-0877', '112 Havelock Road',       'Colombo 05',   '8 AM – 10 PM',   4.6, 'active',  NOW() - INTERVAL 168 DAY),
  ('Union Chemists',        'PH-2021-1103', '78 High Level Road',      'Nugegoda',     '8 AM – 10 PM',   4.7, 'active',  NOW() - INTERVAL 160 DAY),
  ('Osu Sala',              'PH-2019-0056', '123 Galle Road',          'Colombo 03',   'Open 24 hours',  4.5, 'active',  NOW() - INTERVAL 140 DAY),
  ('Healthguard Pharmacy',  'PH-2023-0631', '45 Havelock Road',        'Colombo 05',   '9 AM – 6:30 PM', 4.4, 'active',  NOW() - INTERVAL 112 DAY),
  ('Lanka Pharmacy',        'PH-2020-0749', '10 Duplication Road',     'Colombo 04',   '8 AM – 9 PM',    4.2, 'active',  NOW() - INTERVAL 88 DAY),
  ('GreenCross Pharmacy',   'PH-2024-0310', '26 Station Road',         'Dehiwala',     '8 AM – 10 PM',   4.3, 'active',  NOW() - INTERVAL 61 DAY),
  ('Valley Health Rx',      'PH-2022-0915', '31 Wakwella Road',        'Galle',        '8 AM – 9 PM',    4.6, 'active',  NOW() - INTERVAL 33 DAY),
  ('Northside Meds',        'PH-2025-1187', '52 Peradeniya Road',      'Kandy',        '8 AM – 8 PM',    NULL, 'pending', NOW() - INTERVAL 3 DAY),
  ('Hill Country Pharmacy', 'PH-2025-1202', '14 Lake Road',            'Nuwara Eliya', '8 AM – 7 PM',    NULL, 'pending', NOW() - INTERVAL 1 DAY)
ON DUPLICATE KEY UPDATE avg_rating = VALUES(avg_rating);

UPDATE PHARMACY SET avg_rating = 4.7 WHERE licence_no = 'PH-2024-0192' AND avg_rating IS NULL;

INSERT INTO PHARMACIST (user_id, pharmacy_id)
SELECT u.user_id, p.pharmacy_id
FROM (
  SELECT 'ruvini.jayawardena@medreach.test' email, 'PH-2023-0418' lic
  UNION ALL SELECT 'ahamed.nizar@medreach.test',        'PH-2022-0877'
  UNION ALL SELECT 'priyanka.senanayake@medreach.test', 'PH-2021-1103'
  UNION ALL SELECT 'lakmal.bandara@medreach.test',      'PH-2019-0056'
  UNION ALL SELECT 'shalini.ratnam@medreach.test',      'PH-2023-0631'
  UNION ALL SELECT 'chathura.peiris@medreach.test',     'PH-2020-0749'
  UNION ALL SELECT 'nadeesha.kulatunga@medreach.test',  'PH-2024-0310'
  UNION ALL SELECT 'mahesh.wijeratne@medreach.test',    'PH-2022-0915'
  UNION ALL SELECT 'kavindu.herath@medreach.test',      'PH-2025-1187'
  UNION ALL SELECT 'dulani.abeykoon@medreach.test',     'PH-2025-1202'
) r
JOIN `USER` u ON u.email = r.email
JOIN PHARMACY p ON p.licence_no = r.lic
ON DUPLICATE KEY UPDATE pharmacy_id = VALUES(pharmacy_id);

INSERT INTO DELIVERY_PERSON (user_id, nic_no, vehicle_type, vehicle_number, is_available)
SELECT u.user_id, r.nic, r.vehicle, r.plate, r.avail
FROM (
  SELECT 'dinesh.kumara@medreach.test' email, '198834501234' nic, 'three_wheeler' vehicle, 'WP QA-4521' plate, TRUE avail
  UNION ALL SELECT 'rizwan.ahamed@medreach.test', '199701234567', 'motorbike', 'WP BFK-7781', TRUE
  UNION ALL SELECT 'pradeep.silva@medreach.test', '198512398765', 'van',       'WP LH-2290',  FALSE
) r
JOIN `USER` u ON u.email = r.email
ON DUPLICATE KEY UPDATE vehicle_number = VALUES(vehicle_number);

UPDATE DELIVERY_PERSON SET is_available = TRUE WHERE nic_no = '199512345678';

-- Prescriptions spread over six months. Copy database/seeds/prescriptions/*.png into
-- uploads/prescriptions/ (git-ignored) so the images open.
INSERT INTO PRESCRIPTION (patient_id, image_path, note, status, created_at)
SELECT p.patient_id, r.img, r.note, r.st, NOW() - INTERVAL r.mins MINUTE
FROM (
  SELECT 'patient@medreach.test' email, 'mock-rx-01.png' img, 'Monthly blood pressure tablets.' note, 'pending' st, 25 mins
  UNION ALL SELECT 'kusuma.perera@medreach.test',     'mock-rx-02.png', 'For Amma. Please call before delivery, she is hard of hearing.', 'pending', 140
  UNION ALL SELECT 'ishara.jayasinghe@medreach.test', 'mock-rx-03.png', NULL, 'pending', 310
  UNION ALL SELECT 'chamari.d@medreach.test',         'mock-rx-04.png', 'Is a generic brand OK? Price matters.', 'pending', 1290
  UNION ALL SELECT 'fathima.rizwan@medreach.test',    'mock-rx-05.png', 'Antibiotic course, need today if possible.', 'pending', 2700
  UNION ALL SELECT 'malini.gunasekara@medreach.test', 'mock-rx-06.png', NULL, 'pending', 4100
  UNION ALL SELECT 'sahan.perera@medreach.test',      'mock-rx-07.png', 'Inhaler refill for my son.', 'pending', 7400
  UNION ALL SELECT 'sunethra.fernando@medreach.test', 'mock-rx-08.png', 'Second page is on the back.', 'pending', 12960
  UNION ALL SELECT 'ruwan.silva@medreach.test',       'mock-rx-09.png', NULL, 'pending', 24500
  UNION ALL SELECT 'patient@medreach.test',           'mock-rx-10.png', 'Cholesterol, same as last month.', 'pending', 43200
  UNION ALL SELECT 'tharindu.w@medreach.test',        'mock-rx-11.png', NULL, 'pending', 61900
  UNION ALL SELECT 'kusuma.perera@medreach.test',     'mock-rx-12.png', 'Diabetes tablets for Amma.', 'pending', 79800
  UNION ALL SELECT 'ishara.jayasinghe@medreach.test', 'mock-rx-13.png', NULL, 'pending', 98300
  UNION ALL SELECT 'malini.gunasekara@medreach.test', 'mock-rx-14.png', 'Eye drops and painkillers.', 'pending', 121000
  UNION ALL SELECT 'patient@medreach.test',           'mock-rx-15.png', NULL, 'pending', 146500
  UNION ALL SELECT 'sunethra.fernando@medreach.test', 'mock-rx-16.png', NULL, 'pending', 168900
  UNION ALL SELECT 'ruwan.silva@medreach.test',       'mock-rx-17.png', 'Thyroid medication.', 'pending', 192400
  UNION ALL SELECT 'sahan.perera@medreach.test',      'mock-rx-18.png', NULL, 'pending', 214700
  UNION ALL SELECT 'patient@medreach.test',           'mock-rx-19.png', 'Uploaded the wrong page, ignore.', 'cancelled', 52100
  UNION ALL SELECT 'fathima.rizwan@medreach.test',    'mock-rx-20.png', NULL, 'cancelled', 88700
  UNION ALL SELECT 'tharindu.w@medreach.test',        'mock-rx-21.png', 'Doctor changed the dose.', 'cancelled', 133600
  UNION ALL SELECT 'arjun.selvaraj@medreach.test',    'mock-rx-22.png', NULL, 'cancelled', 201300
) r
JOIN `USER` u ON u.email = r.email
JOIN PATIENT p ON p.user_id = u.user_id
WHERE NOT EXISTS (SELECT 1 FROM PRESCRIPTION x WHERE x.image_path = r.img);

-- Quotes. responded_at is the upload time plus the reply delay in minutes.
INSERT IGNORE INTO BROADCAST (prescription_id, pharmacy_id, quoted_items, quoted_total, status, responded_at)
SELECT pr.prescription_id, ph.pharmacy_id, r.items, r.total, r.st, pr.created_at + INTERVAL r.delay MINUTE
FROM (
  SELECT 'mock-rx-05.png' img, 'PH-2024-0192' lic, 'Amoxicillin 500mg x21 - LKR 945.00\nParacetamol 500mg x20 - LKR 160.00' items, 1105.00 total, 'quoted' st, 14 delay
  UNION ALL SELECT 'mock-rx-05.png', 'PH-2023-0418', 'Amoxicillin 500mg x21 - LKR 1,020.00\nParacetamol 500mg x20 - LKR 150.00', 1170.00, 'quoted', 22
  UNION ALL SELECT 'mock-rx-06.png', 'PH-2022-0877', 'Losartan 50mg x30 - LKR 1,380.00', 1380.00, 'quoted', 35
  UNION ALL SELECT 'mock-rx-07.png', 'PH-2024-0192', 'Salbutamol inhaler 100mcg x1 - LKR 1,450.00\nSpacer device x1 - LKR 2,100.00', 3550.00, 'quoted', 9
  UNION ALL SELECT 'mock-rx-08.png', 'PH-2024-0192', 'Metformin 500mg x60 - LKR 720.00\nGliclazide 80mg x30 - LKR 840.00', 1560.00, 'quoted', 18
  UNION ALL SELECT 'mock-rx-08.png', 'PH-2021-1103', 'Metformin 500mg x60 - LKR 690.00\nGliclazide 80mg x30 - LKR 910.00', 1600.00, 'quoted', 41
  UNION ALL SELECT 'mock-rx-09.png', 'PH-2024-0192', 'Atorvastatin 20mg x30 - LKR 1,200.00', 1200.00, 'quoted', 26
  UNION ALL SELECT 'mock-rx-10.png', 'PH-2024-0192', 'Atorvastatin 20mg x30 - LKR 1,200.00\nAspirin 75mg x30 - LKR 240.00', 1440.00, 'quoted', 12
  UNION ALL SELECT 'mock-rx-10.png', 'PH-2019-0056', 'Atorvastatin 20mg x30 - LKR 1,050.00\nAspirin 75mg x30 - LKR 210.00', 1260.00, 'withdrawn', 58
  UNION ALL SELECT 'mock-rx-11.png', 'PH-2024-0192', 'Cetirizine 10mg x10 - LKR 180.00\nFluticasone nasal spray x1 - LKR 2,650.00', 2830.00, 'quoted', 31
  UNION ALL SELECT 'mock-rx-12.png', 'PH-2024-0192', 'Metformin 850mg x60 - LKR 980.00\nSitagliptin 50mg x30 - LKR 4,200.00', 5180.00, 'quoted', 16
  UNION ALL SELECT 'mock-rx-12.png', 'PH-2022-0877', 'Metformin 850mg x60 - LKR 1,040.00\nSitagliptin 50mg x30 - LKR 4,050.00', 5090.00, 'quoted', 47
  UNION ALL SELECT 'mock-rx-13.png', 'PH-2024-0192', 'Omeprazole 20mg x28 - LKR 560.00', 560.00, 'quoted', 21
  UNION ALL SELECT 'mock-rx-14.png', 'PH-2024-0192', 'Timolol eye drops 0.5% x1 - LKR 890.00\nIbuprofen 400mg x30 - LKR 330.00', 1220.00, 'quoted', 39
  UNION ALL SELECT 'mock-rx-15.png', 'PH-2024-0192', 'Amlodipine 5mg x30 - LKR 450.00', 450.00, 'quoted', 11
  UNION ALL SELECT 'mock-rx-15.png', 'PH-2023-0631', 'Amlodipine 5mg x30 - LKR 520.00', 520.00, 'withdrawn', 64
  UNION ALL SELECT 'mock-rx-16.png', 'PH-2023-0418', 'Levothyroxine 50mcg x30 - LKR 610.00', 610.00, 'quoted', 27
  UNION ALL SELECT 'mock-rx-17.png', 'PH-2024-0192', 'Levothyroxine 100mcg x30 - LKR 640.00', 640.00, 'quoted', 19
  UNION ALL SELECT 'mock-rx-18.png', 'PH-2024-0192', 'Montelukast 5mg x30 - LKR 1,150.00', 1150.00, 'quoted', 24
) r
JOIN PRESCRIPTION pr ON pr.image_path = r.img
JOIN PHARMACY ph ON ph.licence_no = r.lic;

-- Deliveries across pharmacies and riders, from waiting to delivered.
INSERT INTO DELIVERY (pharmacy_id, delivery_person_id, dropoff_address, cod_amount, status, created_at)
SELECT ph.pharmacy_id, dp.delivery_person_id, r.addr, r.amt, r.st, NOW() - INTERVAL r.mins MINUTE
FROM (
  SELECT 'PH-2023-0418' lic, NULL nic, '27 Fife Road, Colombo 05' addr, 1170.00 amt, 'available' st, 18 mins
  UNION ALL SELECT 'PH-2022-0877', NULL, '102 Kynsey Road, Colombo 08', 1380.00, 'available', 52
  UNION ALL SELECT 'PH-2021-1103', '198834501234', '41 Stanley Thilakaratne Mawatha, Nugegoda', 1600.00, 'assigned', 95
  UNION ALL SELECT 'PH-2019-0056', '199701234567', '9 Sea Avenue, Colombo 03', 2240.00, 'picked_up', 130
  UNION ALL SELECT 'PH-2024-0192', '199512345678', '6 Hampden Lane, Colombo 06', 1105.00, 'delivered', 1500
  UNION ALL SELECT 'PH-2024-0192', '199512345678', '15 Hill Street, Dehiwala', 2830.00, 'delivered', 4300
  UNION ALL SELECT 'PH-2024-0192', '199512345678', '12 Galle Road, Colombo 03', 1440.00, 'delivered', 9800
  UNION ALL SELECT 'PH-2023-0418', '199512345678', '27 Fife Road, Colombo 05', 610.00, 'delivered', 18700
  UNION ALL SELECT 'PH-2022-0877', '198834501234', '102 Kynsey Road, Colombo 08', 5090.00, 'delivered', 26400
  UNION ALL SELECT 'PH-2024-0192', '199701234567', '33 Ramanathan Place, Colombo 06', 560.00, 'delivered', 41800
  UNION ALL SELECT 'PH-2021-1103', '198834501234', '8 Pagoda Road, Nugegoda', 1220.00, 'delivered', 63500
  UNION ALL SELECT 'PH-2024-0192', '199512345678', '12 Galle Road, Colombo 03', 450.00, 'delivered', 88100
  UNION ALL SELECT 'PH-2019-0056', '199701234567', '9 Sea Avenue, Colombo 03', 640.00, 'delivered', 121700
  UNION ALL SELECT 'PH-2024-0192', '198512398765', '41 Stanley Thilakaratne Mawatha, Nugegoda', 1150.00, 'delivered', 168300
) r
JOIN PHARMACY ph ON ph.licence_no = r.lic
LEFT JOIN DELIVERY_PERSON dp ON dp.nic_no = r.nic
WHERE NOT EXISTS (
  SELECT 1 FROM DELIVERY x
  WHERE x.pharmacy_id = ph.pharmacy_id AND x.dropoff_address = r.addr AND x.cod_amount = r.amt
);

INSERT INTO SUPPORT_TICKET (user_id, topic, message, status, admin_reply, created_at, resolved_at)
SELECT u.user_id, r.topic, r.msg, r.st, r.reply, NOW() - INTERVAL r.mins MINUTE,
       IF(r.st = 'resolved', NOW() - INTERVAL r.mins MINUTE + INTERVAL r.fix MINUTE, NULL)
FROM (
  SELECT 'patient@medreach.test' email, 'order' topic, 'My order from MediCare Plus still says awaiting pharmacy after two hours.' msg, 'open' st, NULL reply, 12 mins, 0 fix
  UNION ALL SELECT 'ruvini.jayawardena@medreach.test', 'account', 'I need to add a second pharmacist to our CityHealth account.', 'open', NULL, 65, 0
  UNION ALL SELECT 'dinesh.kumara@medreach.test', 'payment', 'Cash for order #ORD-9871 was handed over but still shows as held by me.', 'open', NULL, 1380, 0
  UNION ALL SELECT 'sunethra.fernando@medreach.test', 'other', 'Can I upload a prescription written in Sinhala?', 'resolved', 'Yes. Pharmacists read Sinhala, Tamil and English prescriptions. Make sure the photo is clear and not cropped.', 4320, 95
  UNION ALL SELECT 'malini.gunasekara@medreach.test', 'payment', 'I was charged LKR 1,220 but the quote said LKR 1,180.', 'resolved', 'The pharmacy updated the quote after a substitution you approved. The receipt in Payments shows both prices.', 10100, 210
  UNION ALL SELECT 'tharindu.w@medreach.test', 'account', 'I did not get the verification code email.', 'resolved', 'We sent a new code. Check your spam folder, it comes from no-reply@medreach.lk.', 20600, 34
) r
JOIN `USER` u ON u.email = r.email
WHERE NOT EXISTS (SELECT 1 FROM SUPPORT_TICKET x WHERE x.message = r.msg);
