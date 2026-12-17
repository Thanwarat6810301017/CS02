# [SUBMISSION_METADATA]

- **Assignment_Code:** Grp2 - Create a Simple Web Server as Attack Target
- **Group_Name:** ไว้ก่อน
- **Members:** 
    1. น.ส. ธัญญ์วรัตน์ ทองสมบูรณ์ (6810301017)
    2. น.ส. วิภาวี พรมสุข (6810301007)
    3. น.ส. ภูริตรา ศรีบุตรตา (6810301025)
    4. น.ส. กรัณฑ์รัตน์ จิตกิติจำรัส (6810301042)
    5. น.ส. ศุภนาถ ปิ๋วสวัสดิ์ (6810301011)
    6. น.ส. พิชญธิดา พ่วงพิศ (6810301016)
- **Lab_PC_ID / Server_IP:** FOT-CPE_04-PC / 192.168.50.10
- **WiFi_AP_SSID:** LAB_GROUP_02
- **Web_Server:** IIS Version 10.0
- **Backend_Tech:** PHP (เชื่อมต่อฐานข้อมูลผ่าน PDO)
- **DBMS_Used:** PostgreSQL 18 (Database: `grp2_security_lab`, Port: `5432`)

---

# [SECTION_1_SYSTEM_ARCHITECTURE]

## 1.1 รายละเอียดการตั้งค่าโครงสร้างพื้นฐาน

- **การตั้งค่า Wi-Fi AP และเครือข่าย:** ตั้งค่า Access Point รุ่น TP-Link TL-WA1201 เป็นวงเครือข่ายเฉพาะกลุ่ม Subnet `192.168.50.0/24` (Subnet Mask `255.255.255.0`), Default Gateway `192.168.50.254` และเปิด DHCP Server ช่วง IP `192.168.50.100 - 192.168.50.249` เครื่อง Lab PC (`FOT-CPE_04-PC`) กำหนด IP แบบ Manual เป็น `192.168.50.10` เชื่อมต่อเข้ากับเครือข่าย `LAB_GROUP_02` เพื่อให้เครื่อง Client/Attacker ในวงเดียวกันเรียกใช้งาน IIS Web Server (Port 80) ได้ วางไฟล์เว็บแอปพลิเคชันไว้ที่ `C:\inetpub\wwwroot` และเก็บไฟล์ IIS W3C Log ไว้ที่ `C:\inetpub\logs\LogFiles\W3SVC1`
- **การเชื่อมต่อ IIS และฐานข้อมูล:** เชื่อมต่อ IIS Web Server (PHP) เข้ากับฐานข้อมูล PostgreSQL 18 ชื่อฐานข้อมูล `grp2_security_lab` (พอร์ต `5432`) ผ่านไฟล์ `db.php` (PDO) โดยแบ่งตารางจัดเก็บผู้ใช้ตามระดับความปลอดภัย 3 ตาราง ได้แก่ `users_weak`, `users_moderate` และ `users_strong` และบันทึก Application Authentication Log ผ่าน `logger.php` ลงในไฟล์ `C:\inetpub\wwwroot\auth_app.log` (<!-- TODO: รอคนที่ 2 ยืนยันรายชื่อคอลัมน์ในตาราง เช่น id, username, password_hash, failed_attempts, locked_until -->)
- **URL ของระบบทั้งหมด:**
  - Login Page 1 (Weak): `[http://192.168.50.10/login1.php](http://192.168.50.10/login1.php)`
  - Login Page 2 (Moderate): `[http://192.168.50.10/login2.php](http://192.168.50.10/login2.php)`
  - Login Page 3 (Strong): `[http://192.168.50.10/login3.php](http://192.168.50.10/login3.php)`
  - Shared Login Success Page: `[http://192.168.50.10/success.php](http://192.168.50.10/success.php)`

## 1.2 ตารางเปรียบเทียบอัลกอริทึมของหน้า Login ทั้ง 3 หน้า

| หน้าเว็บ | ระดับความปลอดภัย | อัลกอริทึม Hashing / Auth | กลไกป้องกันเพิ่มเติม (Security Controls) | ตัวอย่างค่า Password ในฐานข้อมูล |
| :--- | :--- | :--- | :--- | :--- |
| Login Page 1 | Weak | Unsalted MD5 (ตาราง `users_weak`) | ไม่มี (ไม่จำกัดจำนวนครั้งการลองรหัสผ่าน) | `81dc9bdb52d04dc20036dbd8313ed055` |
| Login Page 2 | Moderate | Unsalted SHA-256 (ตาราง `users_moderate`) | ไม่มีกลไกป้องกันการโจมตีอัตโนมัติ (ไม่จำกัดจำนวนครั้ง) | `03ac674216f3e15c...` <!-- TODO: ใส่ค่า SHA-256 เต็ม 64 ตัวอักษรจากคนที่ 2/5 --> |
| Login Page 3 | Strong | Bcrypt Cost 12 (ตาราง `users_strong`) | Account Lockout (ล็อกบัญชีเมื่อกรอกรหัสผ่านผิดครบ 5 ครั้ง) | `$2a$12$RLqmK/0L.F1m76...` <!-- TODO: ใส่ค่า Bcrypt เต็ม 60 ตัวอักษรจากคนที่ 2/5 --> |

---

# [SECTION_2_NORMAL_LOGIN_TEST]

## 2.1 ตารางผลการทดสอบ Normal Login

| Test ID | หน้าเว็บที่ทดสอบ | กรณีทดสอบ (Valid / Invalid) | Username / Password ที่ใช้ | Redirect ไปหน้า Shared Success หรือไม่ | บันทึกลง Log หรือไม่ | ผลลัพธ์ (Pass/Fail) |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| N-01 | Login Page 1 | Valid Credentials | `user1` / `1234`  | Yes (success.php) | Yes | Pass |
| N-02 | Login Page 1 | Invalid Password | `user1` / `wrongpass (รหัสผิด)` | No | Yes | Pass |
| N-03 | Login Page 2 | Valid Credentials | `user2` / `1234` | Yes (success.php) | Yes | Pass |
| N-04 | Login Page 2 | Invalid Password | `user2` / `wrongpass (รหัสผิด)` | No | Yes | Pass |
| N-05 | Login Page 3 | Valid Credentials | `user3` / `1234` | Yes (success.php) | Yes | Pass |
| N-06 | Login Page 3 | Invalid Password | `user3` / `wrongpass (รหัสผิด)` | No | Yes | Pass |

## 2.2 หลักฐาน Log จากการทดสอบ Normal Login

**1. หลักฐานจาก Application Authentication Log (`C:\inetpub\wwwroot\auth_app.log`)**
บันทึกเหตุการณ์ครบทั้ง 6 ฟิลด์ (Timestamp, Source IP, Target Page, Username, Status, Reason) จำนวน 11 รายการ ดังนี้:


[2026-12-03 16:39:49] | IP: 127.0.0.1 | PAGE: /login1.php | USER: user1 | STATUS: SUCCESS | REASON: LAB_DB_CHECK
[2026-12-03 16:41:03] | IP: 127.0.0.1 | PAGE: /login1.php | USER: user1 | STATUS: SUCCESS | REASON: Valid credentials (MD5)
[2026-12-03 16:41:03] | IP: 127.0.0.1 | PAGE: /login1.php | USER: user1 | STATUS: FAILED | REASON: Invalid username or password
[2026-12-03 16:41:03] | IP: 127.0.0.1 | PAGE: /login2.php | USER: user1 | STATUS: SUCCESS | REASON: Valid credentials (SHA-256)
[2026-12-03 16:41:03] | IP: 127.0.0.1 | PAGE: /login2.php | USER: user1 | STATUS: FAILED | REASON: Invalid username or password
[2026-12-03 16:41:03] | IP: 127.0.0.1 | PAGE: /login3.php | USER: user1 | STATUS: SUCCESS | REASON: Valid credentials (Bcrypt)
[2026-12-03 16:41:03] | IP: 127.0.0.1 | PAGE: /login3.php | USER: user1 | STATUS: FAILED | REASON: Invalid password (1/5)
[2026-12-03 16:43:39] | IP: 127.0.0.1 | PAGE: /login2.php | USER: user2 | STATUS: SUCCESS | REASON: Valid credentials (SHA-256)
[2026-12-03 16:43:39] | IP: 127.0.0.1 | PAGE: /login2.php | USER: user2 | STATUS: FAILED | REASON: Invalid username or password
[2026-12-03 16:43:39] | IP: 127.0.0.1 | PAGE: /login3.php | USER: user3 | STATUS: SUCCESS | REASON: Valid credentials (Bcrypt)
[2026-12-03 16:43:39] | IP: 127.0.0.1 | PAGE: /login3.php | USER: user3 | STATUS: FAILED | REASON: Invalid password (1/5)

#Fields: date time s-ip cs-method cs-uri-stem cs-uri-query s-port cs-username c-ip cs(User-Agent) cs(Referer) sc-status sc-substatus sc-win32-status sc-bytes cs-bytes time-taken
2026-12-03 09:26:23 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 700 1113
2026-12-03 09:42:16 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 726 2

คำอธิบายสถานะ 500 0 5: รหัส 500 (HTTP Internal Server Error) ร่วมกับ Win32 Status 5 (Access is denied) เกิดขึ้นจำนวน 11 ครั้งในช่วงก่อนปรับสิทธิ์ NTFS Permission ของโฟลเดอร์ C:\inetpub\wwwroot ให้กับบัญชี IIS_IUSRS / IUSR ซึ่งเมื่อกำหนดสิทธิ์อ่าน/เขียนไฟล์เรียบร้อยแล้ว ระบบจึงสามารถประมวลผล PHP และบันทึก Log ลง auth_app.log ได้สำเร็จ
---

# [SECTION_3_PASSWORD_ATTACK_TEST]

## 3.1 ตารางสรุปผลการโจมตีรหัสผ่าน (อย่างน้อย 3 รูปแบบ)

| Attack ID | รูปแบบการโจมตี (Attack Type) | เครื่องมือที่ใช้ (Tool) | เป้าหมาย (Page 1 / 2 / 3) | จำนวน Request / เวลาที่ใช้ | ผลลัพธ์การโจมตี (เจาะสำเร็จหรือไม่) | พฤติกรรมของระบบป้องกัน |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| A-01 | Dictionary Attack | Python (`dict_attack.py`, 8 คำ) | Page 1, 2, 3 (`user1`) | Page 1: 8 req / 0.61s<br>Page 2: 8 req / 0.29s<br>Page 3: 8 req / 0.46s | ไม่พบในลิสต์ 8 คำ (`HTTP 200` ทุกคำ) | Page 1–2 ไม่มีระบบบล็อก; Page 3 รองรับการตรวจสอบและนับรอบผิดพลาดตามปกติ |
| A-02 | Brute Force Attack | Python (`brute_attack.py`, ตัวเลข 1–4 หลัก) | Page 1 (`user1`) | 11,110 req / 197.45s (~56 req/s) | ไล่ตัวเลขครบช่วง (พบ `HTTP 500` แทรกบางช่วง เช่น `#5528`) | ไม่มีระบบ Rate Limit หรือ Lockout ทำให้ยิงต่อเนื่องได้กว่าหมื่นครั้งจนเซิร์ฟเวอร์เริ่มรับภาระไม่ไหวบางจังหวะ |
| A-03 | Password Spraying | Python (`spray_attack.py`, 4 users × 4 pass) | Page 1, 2, 3 (`user1`, `user2`, `user3`, `admin`) | Page 1: 16 req / 3.58s<br>Page 2: 16 req / 1.33s<br>Page 3: 16 req / 1.29s | `Hits: []` (`HTTP 200` ทุกคำ) | ไม่พบรหัสผ่านที่ตรงกันในชุดทดสอบ; Page 1–2 ไม่จำกัดจำนวนครั้ง |

## 3.2 หลักฐาน Log จากการทดสอบการโจมตี (Attack Logs)

<!-- TODO: รอคนที่ 3 ส่ง Log ช่วงถูกโจมตีทั้ง 3 รูปแบบ โดยต้องเห็น Timestamp, Attacker IP, Target Page และ HTTP/Auth Status -->

---

# [SECTION_3B_OFFLINE_DICTIONARY_ATTACK]

## 3B.1 ข้อมูลและการตรวจสอบ Large Wordlist (>= 10M Entries)

- **แหล่งที่มาของ Wordlist (Source URL):** RockYou Wordlist (`[https://github.com/brannondorsey/naive-hashcat/releases/download/data/rockyou.txt](https://github.com/brannondorsey/naive-hashcat/releases/download/data/rockyou.txt)`)
- **ชื่อไฟล์และขนาดไฟล์ (File Name & Size):** `rockyou.txt` ขนาด `139,921,497 bytes` (~133.4 MB), Encoding: `UTF-8`
- **จำนวนรายการรหัสผ่านทั้งหมด (Total Entries):** `14,344,391` บรรทัด (ผ่านเกณฑ์ ≥ 10,000,000 รายการ)
- **หลักฐานคำสั่งนับจำนวนรายการและตัวอย่างข้อมูล (Verification Command & Sample):**

# ตรวจสอบจำนวนบรรทัดด้วย wc -l และตัวอย่าง 5 บรรทัดแรกด้วย head -n 5
$ wc -l rockyou.txt
14344391 rockyou.txt

$ head -n 5 rockyou.txt
123456
12345
123456789
password
iloveyou

## 3B.2 ตารางผลการทดสอบ Offline Cracking (John the Ripper / Hashcat)

- **เครื่องมือที่ใช้ (Cracking Tool & Version):** John the Ripper (jumbo) `v1.8.0.13-jumbo-b7eae75d7-win64` รันแบบ CPU-only (8 OpenMP threads) บน Windows, CPU Intel Core i5-10210U (4 cores / 8 threads) (หมายเหตุ: เครื่องไม่มีการ์ดจอแยกและ Intel UHD Graphics ในตัวไม่รองรับ OpenCL ของ Hashcat v8.0.0 จึงใช้ John the Ripper แทน)

| เป้าหมาย (Hash Type) | ตัวอย่าง Hash ที่ดึงจาก DBMS | โหมด/คำสั่งที่ใช้รัน (Command / Hash-Mode) | ความเร็วเฉลี่ย (Hashrate) | เวลาที่ใช้ (Time Elapsed) | สถานะการกู้คืน (Cracked / Exhausted) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| Login Page 1 (Weak - Unsalted MD5) | `user1`: `81dc9bdb52d04dc20036dbd8313ed055` / `admin`: `482c811da5d5b4bc6d497ffa98491e38` | `.\john.exe --format=raw-md5 --wordlist="...\rockyou.txt" weak_hash.txt` | 48,000 c/s (Benchmark: ~51.36 MH/s) | < 1 วินาที | Cracked (`user1`: `1234`, `admin`: `password123`) |
| Login Page 2 (Moderate - Unsalted SHA-256) | `user2`: `03ac674216f3e15c...` / `admin`: `ef92b778bafe771e...` | `.\john.exe --format=raw-sha256 --wordlist="...\rockyou.txt" moderate_hash.txt` | 2,621,000 c/s (Benchmark: ~21.20 MH/s) | < 1 วินาที | Cracked (`user2`: `1234`, `admin`: `password123`) |
| Login Page 3 (Strong - Bcrypt Cost 12) | `user3`: `$2a$12$RLqmK/0L.F1m76...` / `admin`: `$2a$12$L/Mp8X0iMyVD3l...` | `.\john.exe --format=bcrypt --wordlist="...\rockyou.txt" strong_hash.txt` | 54.52 c/s (Benchmark: ~6,763 c/s) | 46 วินาที | Cracked (`user3`: `1234`, `admin`: `password123`) |

## 3B.3 หลักฐานผลลัพธ์จากหน้าจอ Command Line (Tool Output)

=== Login 1 — Weak (MD5) ===
.\john.exe --format=raw-md5 --wordlist="...\rockyou.txt" weak_hash.txt
Loaded 2 password hashes with no different salts (Raw-MD5 [MD5 256/256 AVX2 8x3])
1234             (user1)
password123      (admin)
2g 0:00:00:00 DONE 62.50g/s 48000p/s 48000c/s 84000C/s

.\john.exe --show --format=raw-md5 weak_hash.txt
user1:1234
admin:password123
2 password hashes cracked, 0 left

=== Login 2 — Moderate (SHA-256) ===
.\john.exe --format=raw-sha256 --wordlist="...\rockyou.txt" moderate_hash.txt
Loaded 2 password hashes with no different salts (Raw-SHA256 [SHA256 256/256 AVX2 8x3])
password123      (admin)
1234             (user2)
2g 0:00:00:00 DONE 80.00g/s 2621Kp/s 2621Kc/s 5242KC/s

.\john.exe --show --format=raw-sha256 moderate_hash.txt
user2:1234
admin:password123
2 password hashes cracked, 0 left

=== Login 3 — Strong (bcrypt) ===
.\john.exe --format=bcrypt --wordlist="...\rockyou.txt" strong_hash.txt
Loaded 2 password hashes with 2 different salts (bcrypt [Blowfish 32/64 X3])
Cost 1 (iteration count) is 4096 for all loaded hashes
1234             (user3)
password123      (admin)
2g 0:00:00:46 DONE 0.04327g/s 31.15p/s 54.52c/s 54.52C/s

.\john.exe --show --format=bcrypt strong_hash.txt
user3:1234
admin:password123
2 password hashes cracked, 0 left

---

# [SECTION_4_SECURITY_ANALYSIS]

## 4.1 การวิเคราะห์เปรียบเทียบความต้านทาน (Weak vs Strong)

- **ความแตกต่างของผลลัพธ์ระหว่างหน้า Login 1, 2 และ 3:**
  - **ด้านการโจมตีแบบ Offline (Offline Dictionary Attack):** อัลกอริทึมกลุ่ม Weak (Unsalted MD5) และ Moderate (Unsalted SHA-256) เป็นฟังก์ชันแฮชความเร็วสูง (Fast Hash) ที่ไม่มี Salt และไม่มีกลไกหน่วงเวลาการคำนวณ จึงกู้คืนรหัสผ่านทั้ง `1234` และ `password123` ได้ในเวลา **ต่ำกว่า 1 วินาที** (ความเร็ว 48,000 c/s และ 2,621,000 c/s ตามลำดับ) แสดงให้เห็นว่าการเปลี่ยนจาก MD5 เป็น SHA-256 เพียงอย่างเดียวช่วยเรื่อง Collision Resistance แต่ไม่ได้ช่วยชะลอการแคร็กรหัสผ่าน
  - ในทางกลับกัน **Login Page 3 (Strong)** ที่ใช้ **Bcrypt (Cost 12 / 4,096 รอบ)** พร้อม Salt เฉพาะตัวต่อบัญชี มีกลไก Key-Stretching ที่จงใจทำให้ประมวลผลช้าลง ส่งผลให้ Hashrate ลดลงเหลือเพียง **54.52 c/s** (ช้ากว่า MD5 ประมาณ 880 เท่า และช้ากว่า SHA-256 ประมาณ 48,000 เท่า) และใช้เวลานานถึง **46 วินาที** จึงพบคำตอบ อย่างไรก็ตาม เนื่องจากบัญชีทดสอบใช้รหัสผ่านยอดนิยม (`1234` และ `password123`) ที่อยู่ใน `rockyou.txt` จึงยังถูกกู้คืนสำเร็จ สะท้อนว่าอัลกอริทึมที่แข็งแกร่งต้องใช้ควบคู่กับนโยบายรหัสผ่านที่ซับซ้อนเสมอ
  - **ด้านการโจมตีแบบ Online (Online Password Attacks):** จากการทดสอบด้วยสคริปต์ Python ทั้ง 3 รูปแบบ (Dictionary, Brute Force และ Password Spraying) พบว่าฝั่ง Online ถูกจำกัดความเร็วด้วยความหน่วงเครือข่ายและประสิทธิภาพของ IIS/PHP โดยการทำ Brute Force บน `login1.php` จำนวน 11,110 requests ใช้เวลาถึง **197.45 วินาที** (~56 requests/วินาที) และพบ `HTTP 500` แทรกขึ้นมาบางจังหวะเมื่อยิงถี่เกินไป (เช่น `#5528`) เมื่อเปรียบเทียบกับฝั่ง Offline ของคนที่ 5 (John the Ripper บน CPU-only) ที่ทำความเร็วได้ระดับ **48,000 c/s** (MD5) และ **2,621,000 c/s** (SHA-256) เห็นได้ชัดว่าหากฐานข้อมูลรั่วไหลจะถูกเจาะเร็วกว่าการยิงโจมตีผ่านหน้าเว็บหลายพันเท่า นอกจากนี้การที่ `login1.php` และ `login2.php` ไม่มีระบบ Rate Limit หรือ Account Lockout ทำให้ผู้โจมตีสามารถส่งคำขอต่อเนื่องได้โดยไม่ถูกตัดสิทธิ์

- **การตรวจจับจาก Log File:**
  - เมื่อตรวจสอบควบคู่กันระหว่าง IIS W3C Log (`C:\inetpub\logs\LogFiles\W3SVC1\u_ex261203.log`) และ Application Authentication Log (`C:\inetpub\wwwroot\auth_app.log`) จะเห็นร่องรอยความผิดปกติชัดเจนในช่วงถูกโจมตี เช่น อัตราการส่งคำขอ `POST` ไปยัง `/login1.php`, `/login2.php` หรือ `/login3.php` ในความถี่สูงต่อวินาทีจาก IP ต้นทางเดียวกันในวง `192.168.50.x`, บันทึกสถานะ `FAILED` ต่อเนื่องกันจำนวนมาก และในหน้า `login3.php` จะพบสถานะแจ้งเตือนการล็อกบัญชี (`Account Locked`) หลังจากกรอกผิดครบ 5 ครั้ง
  - <!-- TODO: ระบุตัวอย่าง Timestamp, IP, URL, Username และ HTTP/Auth Status จริงจาก Log ที่คนที่ 3 คัดมาในหัวข้อ 2.2 และ 3.2 -->

- **ข้อเสนอแนะในการปรับปรุงความปลอดภัย:**
  - **ปรับเปลี่ยนอัลกอริทึมจัดเก็บรหัสผ่าน:** ยกเลิกการใช้ Unsalted MD5 (`users_weak`) และ Unsalted SHA-256 (`users_moderate`) ในหน้า Login 1 และ 2 แล้วเปลี่ยนไปใช้ **Bcrypt (Cost ≥ 12)** หรือ **Argon2id** ที่สร้าง Salt แบบสุ่มเฉพาะแต่ละบัญชี
  - **เพิ่มกลไกป้องกันการโจมตีอัตโนมัติ (Brute-Force / Dictionary Mitigation):** เพิ่มระบบ **Account Lockout** (เช่น ล็อกชั่วคราวเมื่อผิดครบ 5 ครั้ง) และ **Rate Limiting** (จำกัดจำนวน Request ต่อ IP/นาที) ให้กับหน้า Login 1 และ 2 เช่นเดียวกับหน้า Login 3 รวมถึงใช้ Prepared Statements (PDO) เพื่อป้องกัน SQL Injection
  - **บังคับใช้นโยบายรหัสผ่านที่แข็งแกร่ง (Password Policy):** กำหนดความยาวขั้นต่ำ (เช่น ≥ 12 ตัวอักษร) และตรวจสอบกับรายการรหัสผ่านต้องห้าม (Common/Breached Passwords) เพื่อป้องกันไม่ให้ผู้ใช้ตั้งรหัสผ่านง่ายๆ อย่าง `1234` หรือ `password123` ที่ถูกแคร็กได้ง่ายแม้ใช้ Bcrypt
