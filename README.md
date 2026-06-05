# Scholarship Hours Management System
ระบบจัดการชั่วโมงทุนการศึกษา

ระบบเว็บแอปพลิเคชันสำหรับบริหารจัดการชั่วโมงกิจกรรมและทุนการศึกษาของนักศึกษา พัฒนาด้วย Laravel 11

---

## ฟีเจอร์หลัก

### Administrator (ผู้ดูแลระบบ)
- จัดการสิทธิ์และ Role ของผู้ใช้งานทั้งหมด (Administrator / Staff / Student)
- ดูข้อมูลโปรไฟล์นักศึกษา
- เปลี่ยนรหัสผ่านของผู้ใช้งาน
- ลบบัญชีผู้ใช้งาน

### Staff (เจ้าหน้าที่)
- จัดการทุนการศึกษา (เพิ่ม / แก้ไข / ลบ / ดูรายละเอียด)
- จัดการกิจกรรม (เพิ่ม / แก้ไข / ลบ)
- ตรวจสอบและอนุมัติ/ปฏิเสธชั่วโมงกิจกรรมของนักศึกษา
- ตรวจสอบใบสมัครทุนของนักศึกษา (อนุมัติ / ปฏิเสธ / ส่งกลับแก้ไข)
- ดูรายงานสรุปชั่วโมงกิจกรรม

### Student (นักศึกษา)
- ดูรายการทุนการศึกษาที่เปิดรับสมัคร
- สมัครทุนการศึกษาและแนบเอกสาร
- บันทึกชั่วโมงกิจกรรม พร้อมแนบไฟล์หลักฐาน
- ติดตามสถานะชั่วโมงและทุนที่สมัครไว้
- แก้ไขใบสมัครทุนในกรณีถูกส่งกลับ
- จัดการโปรไฟล์และเปลี่ยนรหัสผ่านตัวเอง

---

## Tech Stack

- **Backend:** Laravel 11 (PHP)
- **Frontend:** Blade Templates, Tailwind CSS
- **Database:** MySQL
- **Authentication:** Laravel Auth (Session-based)
- **Queue/Cache/Session:** Database driver

---

## การติดตั้ง

```bash
# 1. Clone โปรเจค
git clone https://github.com/deeunlock1/dee.git
cd dee

# 2. ติดตั้ง dependencies
composer install
npm install

# 3. ตั้งค่า environment
cp .env.example .env
php artisan key:generate

# 4. ตั้งค่าฐานข้อมูลใน .env
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

# 5. รัน migration
php artisan migrate

# 6. Build assets
npm run build

# 7. รัน server
php artisan serve
```

---

## Role ของผู้ใช้งาน

| Role | คำอธิบาย |
|---|---|
| `administrator` | ผู้ดูแลระบบ จัดการ user ทั้งหมด |
| `staff` | เจ้าหน้าที่ จัดการทุนและตรวจสอบชั่วโมง |
| `student` | นักศึกษา บันทึกชั่วโมงและสมัครทุน |

---

## บัญชีทดสอบ (Test Accounts)

> รหัสผ่านทุกบัญชี: `123456789`

| Role | Email |
|---|---|
| Administrator | admin1@gmail.com |
| Staff | a123@gmail.com |
| Student | dee123@gmail.com |

---

## โครงสร้างฐานข้อมูล

| ตาราง | คำอธิบาย |
|---|---|
| `users` | ข้อมูลผู้ใช้งานและ role |
| `students` | ข้อมูลส่วนตัวนักศึกษา |
| `scholarships` | ข้อมูลทุนการศึกษา |
| `activities` | กิจกรรมที่เปิดให้บันทึกชั่วโมง |
| `work_hours` | บันทึกชั่วโมงกิจกรรมของนักศึกษา |
| `work_documents` | ไฟล์หลักฐานแนบกับชั่วโมง |
| `scholarship_applications` | ใบสมัครทุนของนักศึกษา |
