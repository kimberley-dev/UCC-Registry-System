# UCC EduSync – Registry Management System

A comprehensive web application for managing university registry operations, built for the University of the Commonwealth Caribbean (UCC). This system handles students, lecturers, courses, enrollments, schedules, grades, and administrative reports.

**Developed by:** Melissa Johnson, Annekia Brown, Kimberley Miller, Phyllipa Copeland Chambers, Kayla Brown  
*Kimberley Miller implemented the majority of the PHP code and refactored the database schema.*

---

## Features

### 👨‍🎓 Student Portal
- View enrolled courses, grades, and GPA
- Register for available courses each semester
- Personal schedule display (weekly timetable)
- Update profile information (contact details, next of kin)

### 👩‍🏫 Lecturer Portal
- View assigned courses and enrolled students
- Enter and manage grades via a gradebook interface
- View upcoming classes and office hours
- Update personal profile

### 👨‍💼 Admin Portal
- Full CRUD operations for students, lecturers, courses
- Manage course schedules and enrollments
- Generate reports (student performance, enrollment statistics)
- Oversee system settings

---

## Technologies Used

- **Backend:** PHP 8 (procedural with prepared statements)  
- **Database:** MySQL (normalized schema with foreign keys)  
- **Frontend:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons, Font Awesome  
- **Tools:** XAMPP, Git, MySQL Workbench  

---

## Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (or any local PHP/MySQL server)
- Git (optional)

  ### Steps

1. **Clone or download** this repository into your XAMPP `htdocs` folder:
   ```bash
   C:\xampp\htdocs\UCC-Registry-System

2. **Start Apache and MySQL** from the XAMPP Control Panel.

3. **Create the database**:
   - Open phpMyAdmin: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
   - Create a database named `College` (or the name you prefer)
   - Import the provided SQL file: [`database.sql`](database.sql) (located in the root)

4. **Configure database connection**:
   - Open `config.php` and verify the credentials (default XAMPP: username `root`, password empty).

5. **Access the application**:
   - Home page: [http://localhost/UCC-Registry-System/](http://localhost/UCC-Registry-System/)
   - Use the following test credentials:

| Role      | Username | Password     |
|-----------|----------|--------------|
| Admin     | A1001    | admin123     |
| Lecturer  | L2001    | lecturer123  |
| Student   | S1001    | student123   |

> **Note:** Default credentials are not displayed on the login page for security; they are provided here for testing purposes only.

## License
This project is for educational purposes only.

## Screenshots

 Below are key views of the application.

| Login Page | Student Dashboard |
|------------|-------------------|
| ![loginpageall](https://github.com/user-attachments/assets/7ac9d844-61bf-4442-bf35-d68d1541b51f) | ![Student Dashboard](https://github.com/user-attachments/assets/01285bd0-e838-44df-87e8-d10ae5be8bec) |

| Student Courses | Student Grades |
|-----------------|----------------|
| ![Student Courses](https://github.com/user-attachments/assets/9f425f83-b048-4efc-8dda-92882ef2c866) | ![Student Grades](https://github.com/user-attachments/assets/04e23c28-0d2a-433d-aef9-d580804f389c)|

| Student Schedule | Student Profile |
|------------------|-----------------|
| ![Schedule](https://github.com/user-attachments/assets/c4ea8eac-ce5b-4431-b29a-7db0b9280b06) | ![Profile](https://github.com/user-attachments/assets/5066860e-ee62-4054-9012-fae63fc29f2d)|

| Registration (when full) | Admin Dashboard |
|--------------------------|-----------------|
| ![Registration](https://github.com/user-attachments/assets/5b12a5d5-5cd1-4d97-84c2-36a65f1fc1df) | ![Admin Dashboard](https://github.com/user-attachments/assets/ca411f43-0b6b-4073-a1f0-9dc8cc0a51f4)|

| Students Management | Lecturers Management |
|---------------------|----------------------|
| ![Admin Students](https://github.com/user-attachments/assets/24fed9a8-07e9-47e1-9d6f-730d0333c7de)| ![Admin Lecturers](https://github.com/user-attachments/assets/89f6cd1c-87ab-4a54-9406-60336f0d997c)|

| Courses Management | Enrollments Management |
|--------------------|------------------------|
| ![Admin Courses](https://github.com/user-attachments/assets/348ab5fe-5aa5-4bfe-a499-76a6a8777917)| ![Admin Enrollments](https://github.com/user-attachments/assets/ca224586-0f5b-4c87-b697-5c7c92cf8f46)|

| Reports Page | Alert Example (future feature) |
|--------------|--------------------------------|
| ![Admin Reports](https://github.com/user-attachments/assets/23cee6f2-caf9-4bba-bd21-38a3784c9839)| ![Alert](https://github.com/user-attachments/assets/d105d82f-e3f2-437f-9a6e-1a433fc9447c)|

| Lecturer Dashboard | Lecturer Courses |
|--------------------|------------------|
| ![Lecturer Dashboard](https://github.com/user-attachments/assets/74414807-b0f5-4e3e-9c11-735a9c5c4b75)| ![Lecturer Courses](https://github.com/user-attachments/assets/c4ebdbf6-ae71-45e3-9f7d-ae8222868c8d)|

| Gradebook (no assignments) | Lecturer Schedule |
|----------------------------|-------------------|
| ![Gradebook](https://github.com/user-attachments/assets/a96e31cf-0fbf-4c0e-99ce-8bb9a898b6ea)| ![Lecturer Schedule](https://github.com/user-attachments/assets/43d190d2-ca67-4a65-b3e2-e8c9bfd34f0f)|

| Lecturer Profile |
|------------------|
| ![Lecturer Profile](https://github.com/user-attachments/assets/92156516-dce9-470d-aca5-0799c50175c5)|

---

## File Structure

```text
C:\xampp\htdocs\UCC-Registry-System
│
├── config.php
├── courses.php
├── courses_lecturer.php
├── dashboard_admin.php
├── dashboard_lecturer.php
├── dashboard_student.php
├── database.sql
├── database_design.mwb
├── enrollments.php
├── functions.php
├── grades.php
├── grades_lecturer.php
├── index.php
├── lecturers.php
├── login.php
├── Logo.png
├── logout.php
├── my_courses.php
├── process_registration.php
├── profile.php
├── profile_lecturer.php
├── registration.php
├── reports.php
├── schedule.php
├── schedule_lecturer.php
├── students.php
└── students_lecturer.php


