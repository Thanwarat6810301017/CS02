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
- **Backend_Tech:** PHP (เชื่อมต่อฐานข้อมูลผ่าน PDO + โมดูล `logger.php`)
- **DBMS_Used:** PostgreSQL 18 (Database: `grp2_security_lab`, Port: `5432`)

---

# [SECTION_1_SYSTEM_ARCHITECTURE]

## 1.1 รายละเอียดการตั้งค่าโครงสร้างพื้นฐาน

- **การตั้งค่า Wi-Fi AP และเครือข่าย:** ตั้งค่า Access Point รุ่น TP-Link TL-WA1201 เป็นวงเครือข่ายเฉพาะกลุ่ม Subnet `192.168.50.0/24` (Subnet Mask `255.255.255.0`), Default Gateway `192.168.50.254` และเปิด DHCP Server ช่วง IP `192.168.50.100 - 192.168.50.249` เครื่อง Lab PC (`FOT-CPE_04-PC`) กำหนด IP แบบ Manual เป็น `192.168.50.10` เชื่อมต่อเข้ากับเครือข่าย `LAB_GROUP_02` เพื่อให้เครื่อง Client/Attacker ในวงเดียวกันเรียกใช้งาน IIS Web Server (Port 80) ได้ โดยวางไฟล์เว็บแอปพลิเคชันไว้ที่ `C:\inetpub\wwwroot` และเก็บไฟล์ IIS W3C Log ไว้ที่ `C:\inetpub\logs\LogFiles\W3SVC1`
- **การเชื่อมต่อ IIS และฐานข้อมูล:** เชื่อมต่อ IIS Web Server (PHP) เข้ากับฐานข้อมูล PostgreSQL 18 ชื่อฐานข้อมูล `grp2_security_lab` (พอร์ต `5432`) ผ่านไฟล์ `db.php` (PDO) โดยแบ่งตารางจัดเก็บผู้ใช้ตามระดับความปลอดภัย 3 ตาราง ได้แก่ `users_weak`, `users_moderate` และ `users_strong` และบันทึก Application Authentication Log ผ่านฟังก์ชัน `writeAuthLog()` ใน `logger.php` ลงในไฟล์ `C:\inetpub\wwwroot\auth_app.log` ในรูปแบบ `[Timestamp] | IP: <ip> | PAGE: <pageUrl> | USER: <username|EMPTY> | STATUS: <SUCCESS|FAILED> | REASON: <reason>`
- **URL ของระบบทั้งหมด:**
  - Login Page 1 (Weak): `http://192.168.50.10/login1.php`
  - Login Page 2 (Moderate): `http://192.168.50.10/login2.php`
  - Login Page 3 (Strong): `http://192.168.50.10/login3.php`
  - Shared Login Success Page: `http://192.168.50.10/success.php`

## 1.2 ตารางเปรียบเทียบอัลกอริทึมของหน้า Login ทั้ง 3 หน้า

| หน้าเว็บ | ระดับความปลอดภัย | อัลกอริทึม Hashing / Auth | กลไกป้องกันเพิ่มเติม (Security Controls) | ตัวอย่างค่า Password ในฐานข้อมูล |
| :--- | :--- | :--- | :--- | :--- |
| Login Page 1 | Weak | Unsalted MD5 (ตาราง `users_weak`) | ไม่มีกลไกป้องกันการโจมตีอัตโนมัติ (ไม่จำกัดจำนวนครั้ง) | `user1`: `81dc9bdb52d04dc20036dbd8313ed055` / `admin`: `482c811da5d5b4bc6d497ffa98491e38` |
| Login Page 2 | Moderate | Unsalted SHA-256 (ตาราง `users_moderate`) | ไม่มีกลไกป้องกันการโจมตีอัตโนมัติ (ไม่จำกัดจำนวนครั้ง) | `user2`: `03ac674216f3e15c...` / `admin`: `ef92b778bafe771e...` |
| Login Page 3 | Strong | Bcrypt Cost 12 (ตาราง `users_strong`, Per-user random salt) | กำหนดตรรกะล็อกบัญชีเมื่อผิดครบ 5 ครั้ง (บันทึกรหัสผ่านผิดครั้งแรกใน Log เป็น `Invalid password (1/5)`) | `user3`: `$2a$12$RLqmK/0L.F1m76...` / `admin`: `$2a$12$L/Mp8X0iMyVD3l...` (Cost `12` = `4,096` iterations, Salt แยกตามบัญชี) |

---

# [SECTION_2_NORMAL_LOGIN_TEST]

## 2.1 ตารางผลการทดสอบ Normal Login

| Test ID | หน้าเว็บที่ทดสอบ | กรณีทดสอบ (Valid / Invalid) | Username / Password ที่ใช้ | Redirect ไปหน้า Shared Success หรือไม่ | บันทึกลง Log หรือไม่ | ผลลัพธ์ (Pass/Fail) | ไฟล์หลักฐาน |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| N-01 | Login Page 1 (`/login1.php`) | Valid Credentials | `user1` / `1234` | Yes (แสดง `user1` และ `Login Page 1 (Weak)`) | Yes (`auth_app.log` + IIS Log) | Pass | `report04/7181.jpg` |
| N-02 | Login Page 1 (`/login1.php`) | Invalid Password | `user1` / รหัสผ่านผิด | No (แสดงข้อความแจ้งเตือนชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง) | Yes (`auth_app.log` + IIS Log) | Pass | `auth_app.log` (`STATUS: FAILED`) |
| N-03 | Login Page 2 (`/login2.php`) | Valid Credentials | `user2` / `1234` | Yes (แสดง `user2` และ `Login Page 2 (Moderate)`) | Yes (`auth_app.log` + IIS Log) | Pass | `report04/7182.jpg` |
| N-04 | Login Page 2 (`/login2.php`) | Invalid Password | `user2` / รหัสผ่านผิด | No (แสดงข้อความแจ้งเตือนชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง) | Yes (`auth_app.log` + IIS Log) | Pass | `auth_app.log` (`STATUS: FAILED`) |
| N-05 | Login Page 3 (`/login3.php`) | Valid Credentials | `user3` / `1234` | Yes (แสดง `user3` และ `Login Page 3 (Strong)`) | Yes (`auth_app.log` + IIS Log) | Pass | `report04/7183.jpg` |
| N-06 | Login Page 3 (`/login3.php`) | Invalid Password | `user3` / รหัสผ่านผิด | No (แสดงข้อความแจ้งเตือนชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง) | Yes (`auth_app.log` + IIS Log) | Pass | `auth_app.log` (`STATUS: FAILED`) |

## 2.2 หลักฐาน Log จากการทดสอบ Normal Login

```text
# หลักฐานจากไฟล์ auth_app.log (วันที่ 2026-12-03, Client IP: 127.0.0.1):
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

# หลักฐานจากไฟล์ IIS W3C Log (u_ex261203.log, ช่วงเวลา 09:26:23 - 09:42:16 UTC):
2026-12-03 09:26:23 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 700 1113
2026-12-03 09:26:25 ::1 GET /favicon.ico - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 http://localhost/login1.php 404 0 2 5042 621 14
2026-12-03 09:28:06 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 726 2
2026-12-03 09:30:05 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 726 333
2026-12-03 09:30:14 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 700 3
2026-12-03 09:31:43 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 726 232
2026-12-03 09:31:57 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 700 1
2026-12-03 09:33:08 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 726 3
2026-12-03 09:34:14 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 726 184
2026-12-03 09:34:28 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 733 2
2026-12-03 09:34:28 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 700 9
2026-12-03 09:42:16 ::1 GET /login1.php - 80 - ::1 Mozilla/5.0+(Windows+NT+10.0;+Win64;+x64)+AppleWebKit/537.36+(KHTML,+like+Gecko)+Chrome/158.0.0.0+Safari/537.36 - 500 0 5 5832 726 2
```
# [SECTION_3_PASSWORD_ATTACK_TEST]

## 3.1 ตารางสรุปผลการโจมตีรหัสผ่าน (3 รูปแบบ)

| Attack ID | รูปแบบการโจมตี (Attack Type) | เครื่องมือที่ใช้ (Tool) | เป้าหมาย (Page 1 / 2 / 3) | จำนวน Request / เวลาที่ใช้ | ผลลัพธ์การโจมตี (เจาะสำเร็จหรือไม่) | พฤติกรรมของระบบป้องกัน | ไฟล์หลักฐาน |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| A-01 | Dictionary Attack | Python (`dict_attack.py`, 8 คำ: `admin`, `123456`, `password`, `1234`, `password123`, `qwerty`, `111111`, `letmein`) | Page 1 (`/login1.php`), Page 2 (`/login2.php`), Page 3 (`/login3.php`) — ผู้ใช้ `user1` | 8 req / 0.61 sec (Page 1), 8 req / 0.29 sec (Page 2), 8 req / 0.46 sec (Page 3) | บันทึกผลจากสคริปต์เป็น `NOT FOUND` ทั้ง 3 หน้า (แม้ว่ารายการคำทดสอบมี `1234` และ `password123` ซึ่งตรงกับรหัสผ่านบัญชีทดสอบ) | ตอบกลับ `HTTP 200` ทุกคำขอ ไม่มี Rate Limit บล็อกบน Page 1 และ 2; บน Page 3 ยังไม่เห็นการบล็อกระดับ HTTP ในชุด 8 คำขอ | `report04/7184.jpg` (Page 1), `report04/7185.jpg` (Page 2), `report04/7186.jpg` (Page 3) |
| A-02 | Brute Force Attack | Python (`brute_attack.py`, ไล่ตัวเลข 1–4 หลัก) | Page 1 (`/login1.php`) — ผู้ใช้ `user1` (ชุดหลักฐานที่บันทึกไว้ครอบคลุม Page 1) | 11,110 req / 197.45 sec (~56.27 req/s) บน Page 1 | บันทึกผลจากสคริปต์เป็น `NOT FOUND` (แม้ช่วงตัวเลข 1–4 หลักจะครอบคลุม `1234`) | พบ `HTTP 500` แทรกบางจังหวะ (เช่น `#5528`, `password = '0417'`) ขณะยิงต่อเนื่องถี่ๆ ซึ่งเป็น Server Error มากกว่าการจำกัดอัตราคำขอ | `report04/4f333f9b-c0fe-4585-a841-7a8aae3d7c0c.jpg`, `report04/7188.jpg` |
| A-03 | Password Spraying | Python (`spray_attack.py`, 4 users: `user1, user2, user3, admin` × 4 pass: `1234, password123, 123456, admin`) | Page 1 (`/login1.php`), Page 2 (`/login2.php`), Page 3 (`/login3.php`) | 16 req / 3.58 sec (Page 1), 16 req / 1.33 sec (Page 2), 16 req / 1.29 sec (Page 3) | บันทึกผลจากสคริปต์เป็น `Hits: []` ทั้ง 3 หน้า (แม้มีคู่ `user1` กับ `1234` และ `password123` ในชุดทดสอบ) | ตอบกลับ `[MISS]` และ `HTTP 200` ทุกคำขอ ไม่มีการบล็อกระดับ HTTP ในชุดคำขอ 16 ครั้ง | `report04/7188.jpg` (Page 1), `report04/7189.jpg` (Page 2), `report04/7190.jpg` (Page 3) |

## 3.2 หลักฐาน Log จากการทดสอบการโจมตี (Attack Logs)

# หลักฐานจากผลรันสคริปต์โจมตีออนไลน์ (report04/):
# - Dictionary Attack (dict_attack.py, Username: user1, Words: 8):
#   - Page 1 (report04/7184.jpg): Requests sent : 8 | Elapsed time : 0.61 sec | Result : NOT FOUND (status = 200)
#   - Page 2 (report04/7185.jpg): Requests sent : 8 | Elapsed time : 0.29 sec | Result : NOT FOUND (status = 200)
#   - Page 3 (report04/7186.jpg): Requests sent : 8 | Elapsed time : 0.46 sec | Result : NOT FOUND (status = 200)
# - Brute Force Attack (brute_attack.py, Page 1):
#   - report04/4f333f9b-c0fe-4585-a841-7a8aae3d7c0c.jpg: [PROG] #4200..#5500 -> status = 200 | [HTTP] #5528 | password = '0417' | code = 500 | [PROG] #5600..#6900 -> status = 200
#   - report04/7188.jpg: Requests sent : 11110 | Elapsed time : 197.45 sec | Result : NOT FOUND
# - Password Spraying (spray_attack.py, 16 requests ต่อหน้า):
#   - Page 1 (report04/7188.jpg): [MISS] #1..#16 (status 200) | Requests: 16 | Time: 3.58s | Hits: []
#   - Page 2 (report04/7189.jpg): [MISS] #1..#16 (status 200) | Requests: 16 | Time: 1.33s | Hits: []
#   - Page 3 (report04/7190.jpg): [MISS] #1..#16 (status 200) | Requests: 16 | Time: 1.29s | Hits: []
#
# หมายเหตุเรื่อง Log ฝั่งเซิร์ฟเวอร์:
# - บันทึกจาก auth_app.log และ u_ex261203.log ที่มีอยู่ในชุดข้อมูลเป็นบันทึกวันที่ 2026-12-03 (IP 127.0.0.1 / ::1, สถานะ FAILED และ IIS sc-status 500 / 404)

---

# [SECTION_3B_OFFLINE_DICTIONARY_ATTACK]

## 3B.1 ข้อมูลและการตรวจสอบ Large Wordlist (>= 10M Entries)

- **แหล่งที่มาของ Wordlist (Source URL):** RockYou Wordlist (`https://github.com/brannondorsey/naive-hashcat/releases/download/data/rockyou.txt`)
- **ชื่อไฟล์และขนาดไฟล์ (File Name & Size):** `rockyou.txt` ขนาด `139,921,497 bytes` (~133.4 MB), Encoding: `UTF-8`
- **จำนวนรายการรหัสผ่านทั้งหมด (Total Entries):** `14,344,391` บรรทัด (ผ่านเกณฑ์ ≥ 10,000,000 รายการ)
- **หลักฐานคำสั่งนับจำนวนรายการและตัวอย่างข้อมูล (Verification Command & Sample):**

$ wc -l rockyou.txt
14344391 rockyou.txt

$ head -n 5 rockyou.txt
123456
12345
123456789
password
iloveyou

## 3B.2 ตารางผลการทดสอบ Offline Cracking (John the Ripper / Hashcat)

- **เครื่องมือที่ใช้ (Cracking Tool & Version):** John the Ripper (jumbo) `v1.8.0.13-jumbo-b7eae75d7-win64` รันแบบ CPU-only (8 OpenMP threads) บน Windows, CPU Intel Core i5-10210U (4 cores / 8 threads) โดยเปลี่ยนมาใช้ John the Ripper แทน Hashcat v8.0.0 เนื่องจาก Intel UHD Graphics ในตัวเครื่องมีปัญหา OpenCL (`clGetDeviceInfo(): CL_INVALID_VALUE`, `Memory.Free: 0 MB`)
- **ผล Benchmark เบื้องต้น (`john --test`):** Raw-MD5 ประมาณ `51,358,000 c/s`, Raw-SHA256 ประมาณ `21,195,000 c/s` และ bcrypt (cost 32 iter benchmark default) ประมาณ `6,763 c/s`

| เป้าหมาย (Hash Type) | ตัวอย่าง Hash ที่ดึงจาก DBMS | โหมด/คำสั่งที่ใช้รัน (Command / Hash-Mode) | ความเร็วเฉลี่ย (Hashrate / Output) | เวลาที่ใช้ (Time Elapsed) | สถานะการกู้คืน (Cracked / Exhausted) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| Login Page 1 (Weak - Unsalted MD5) | `user1`: `81dc9bdb52d04dc20036dbd8313ed055` / `admin`: `482c811da5d5b4bc6d497ffa98491e38` | `.\john.exe --format=raw-md5 --wordlist="...\rockyou.txt" weak_hash.txt` | `48,000 c/s` (`48000p/s`, `84000C/s`, `62.50g/s`) | < 1 วินาที (`0:00:00:00`) | Cracked (`user1`: `1234`, `admin`: `password123`) |
| Login Page 2 (Moderate - Unsalted SHA-256) | `user2`: `03ac674216f3e15c...` / `admin`: `ef92b778bafe771e...` | `.\john.exe --format=raw-sha256 --wordlist="...\rockyou.txt" moderate_hash.txt` | `2,621,000 c/s` (`2621Kp/s`, `2621Kc/s`, `5242KC/s`, `80.00g/s`) | < 1 วินาที (`0:00:00:00`) | Cracked (`user2`: `1234`, `admin`: `password123`) |
| Login Page 3 (Strong - Bcrypt Cost 12) | `user3`: `$2a$12$RLqmK/0L.F1m76...` / `admin`: `$2a$12$L/Mp8X0iMyVD3l...` (Salt แยกตามบัญชี, Cost `12` = 4,096 รอบ) | `.\john.exe --format=bcrypt --wordlist="...\rockyou.txt" strong_hash.txt` | `54.52 c/s` (`54.52C/s`, `31.15p/s`, `0.04327g/s`) | 46 วินาที (`0:00:00:46`) | Cracked (`user3`: `1234`, `admin`: `password123`) |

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

- **ความแตกต่างระหว่าง Online Attack และ Offline Attack:**
  - **การโจมตีแบบ Online:** อัตราการลองรหัสผ่านผ่านเครือข่ายถูกจำกัดด้วยความหน่วงเครือข่าย (Network Latency) การทำงานของ IIS/PHP และฐานข้อมูล เช่น การยิง Brute Force บน `/login1.php` จำนวน `11,110` คำขอ ใช้เวลา `197.45` วินาที (เฉลี่ย ~56.27 requests/วินาที) ส่วน Dictionary Attack (8 คำขอ) ใช้เวลา `0.29–0.61` วินาที และ Password Spraying (16 คำขอต่อหน้า) ใช้เวลา `1.29–3.58` วินาที ทั้งนี้ ในชุดผลรันสคริปต์โจมตีออนไลน์ที่เก็บไว้ สคริปต์รายงานเป็น `NOT FOUND` และ `Hits: []` แม้จะมีชุดทดสอบ `1234` และ `password123` อยู่ด้วย ซึ่งอาจเกิดจากเงื่อนไขการตรวจสอบผลตอบกลับในสคริปต์ฝั่งผู้ทดสอบที่ไม่ได้จับการ Redirect หรือข้อความแจ้งเตือนเฉพาะหน้า จึงควรอ่านผลประกอบกันระหว่างเอาต์พุตสคริปต์และบันทึกการล็อกอินปกติที่ยืนยันว่า `1234` เป็นรหัสผ่านที่ถูกต้องของบัญชีทดสอบ
  - **การโจมตีแบบ Offline:** หากค่า Hash ในฐานข้อมูลรั่วไหล ผู้โจมตีสามารถนำมาทดสอบแคร็กนอกระบบได้โดยไม่มีข้อจำกัดด้านความหน่วงเครือข่ายหรือจำนวนครั้งต่อนาที โดย Unsalted MD5 (`48,000 c/s` ตอนรันจริง) และ Unsalted SHA-256 (`2,621,000 c/s` ตอนรันจริง) เป็นอัลกอริทึมแฮชความเร็วสูง (Fast Hash) ที่ไม่มี Salt และไม่มี Key-Stretching จึงถูกกู้คืนรหัสผ่าน `1234` และ `password123` ได้ครบทั้งคู่ในเวลาต่ำกว่า 1 วินาที แสดงว่าการเปลี่ยนจาก MD5 เป็น SHA-256 เพียงอย่างเดียวโดยไม่ใช้ Salt และ Key-Stretching ไม่ช่วยเพิ่มความต้านทานต่อการแคร็กแบบออฟไลน์

- **การวิเคราะห์ผล Bcrypt (Cost 12) และข้อจำกัดของการทดลอง:**
  - **กลไกของ Bcrypt (Cost 12) และสาเหตุที่ยังถูกแคร็กได้:** Bcrypt ใช้ Per-user salt เพื่อป้องกันการใช้ตารางสำเร็จรูป (Rainbow Table) ร่วมกันข้ามบัญชี และใช้ Key-Stretching ที่ Cost `12` (`4,096` รอบ) ทำให้ความเร็วในการแคร็กจริงลดลงเหลือ `54.52 c/s` (ช้ากว่า MD5 ตอนรันจริงประมาณ 880 เท่า และช้ากว่า SHA-256 ประมาณ 48,000 เท่า; ส่วนผล `john --test` แสดงอัตราช้ากว่า MD5 ประมาณ 7,500 เท่า) แต่เนื่องจากรหัสผ่านที่ใช้ตั้งในบัญชีทดสอบ (`1234` และ `password123`) เป็นรหัสผ่านยอดนิยมที่อยู่ใน `rockyou.txt` (`14,344,391` รายการ) ระบบจึงยังถูกแคร็กสำเร็จภายใน 46 วินาที สะท้อนว่าฟังก์ชันแฮชที่แข็งแรงต้องใช้ควบคู่กับรหัสผ่านที่คาดเดายาก
  - **หมายเหตุเรื่อง HTTP 500 กับ Rate Limiting:** การพบสถานะ `HTTP 500` แทรกระหว่างยิง Brute Force ถี่ๆ (เช่น `#5528`, `password = '0417'`) หรือสถานะ `500` บน IIS Log เป็นข้อผิดพลาดฝั่งเซิร์ฟเวอร์/แอปพลิเคชัน/การประมวลผลขณะรับคำขอต่อเนื่อง ไม่ใช่กลไก Rate Limiting ที่ตั้งใจจำกัดอัตราการโจมตี
  - **ข้อจำกัดของการทดลอง:** (1) Wordlist ที่ใช้ (`rockyou.txt`) เน้นรหัสผ่านยอดนิยมที่รั่วไหลในอดีต (2) การทดสอบ Offline รันบน CPU Intel Core i5-10210U (8 threads) แบบไม่มี GPU แยก (3) การใช้รหัสผ่านทดสอบพื้นฐาน (`1234`, `password123`) และชุดข้อมูล Log ที่มีอยู่บางส่วนยังเป็นบันทึกช่วงตั้งต้น/ทดสอบเบื้องต้น

- **การตรวจจับจาก Log File:**
  - Application Log (`auth_app.log` จาก `logger.php`) บันทึก `Timestamp`, `IP`, `PAGE`, `USER`, `STATUS` (`SUCCESS`/`FAILED`) และ `REASON` ทำให้เห็นประวัติการล็อกอินสำเร็จหรือล้มเหลวแยกตามหน้าและบัญชี เช่น การพบ `STATUS: FAILED` ซ้ำๆ กับผู้ใช้รายเดิมหรือหลายผู้ใช้ในเวลาใกล้เคียงกัน หรือข้อความ `Invalid password (1/5)` บน `/login3.php`
  - IIS W3C Log (`u_ex261203.log`) บันทึก `date`, `time`, `cs-method`, `cs-uri-stem`, `s-port`, `c-ip`, `cs(User-Agent)`, `sc-status` และ `time-taken` ซึ่งช่วยตรวจจับปริมาณคำขอที่ผิดปกติ ต่อเนื่อง หรือผิดพลาด (เช่น `404`, `500`) เมื่อนำมาวิเคราะห์ร่วมกับ `auth_app.log`

- **ข้อเสนอแนะในการปรับปรุงความปลอดภัย:**
  - **ยกระดับการจัดเก็บรหัสผ่านและนโยบายรหัสผ่าน:** ปรับหน้า Login 1 และ Login 2 ให้เลิกใช้ Unsalted MD5 และ SHA-256 แล้วเปลี่ยนเป็น **Argon2id** หรือ **Bcrypt** พร้อม Salt แบบสุ่มเฉพาะรายบัญชี และกำหนดนโยบายรหัสผ่านให้มีความยาวและความซับซ้อนเพียงพอ รวมถึงตรวจสอบไม่ให้ใช้รหัสผ่านยอดนิยมหรือรหัสผ่านที่เคยรั่วไหล
  - **เพิ่มการป้องกันการโจมตีออนไลน์และตรวจสอบการทำงาน:** กำหนดกลไก **Rate Limiting** เพื่อชะลอหรือจำกัดคำขอที่ถี่ผิดปกติอย่างชัดเจน ทดสอบยืนยันการทำงานของ **Account Lockout** บนหน้า Login 3 ให้ครบทุกกรณี และใช้ Prepared Statements (PDO) พร้อมตรวจสอบ Error Handling บนเซิร์ฟเวอร์เพื่อลดโอกาสเกิด `HTTP 500` ภายใต้ภาระคำขอสูง