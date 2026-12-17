CREATE DATABASE student_registration;

USE student_registration;

CREATE TABLE students (

    id INT AUTO_INCREMENT PRIMARY KEY,

    first_name VARCHAR(60) NOT NULL,
    last_name VARCHAR(60) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(20) NOT NULL,

    cnic VARCHAR(20) NOT NULL UNIQUE,
    nationality VARCHAR(80),
    religion VARCHAR(80),

    profile_picture VARCHAR(255),

    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    whatsapp VARCHAR(30),

    current_address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    province VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20),
    permanent_address TEXT NOT NULL,

    guardian_name VARCHAR(150) NOT NULL,
    guardian_relation VARCHAR(40) NOT NULL,
    guardian_occupation VARCHAR(100),
    guardian_phone VARCHAR(30) NOT NULL,
    emergency_phone VARCHAR(30) NOT NULL,

    previous_institute VARCHAR(180) NOT NULL,
    qualification VARCHAR(80) NOT NULL,
    result VARCHAR(50) NOT NULL,
    program VARCHAR(120) NOT NULL,

    shift VARCHAR(30),
    session_name VARCHAR(40),

    academic_document VARCHAR(255),
    cnic_document VARCHAR(255),

    username VARCHAR(30) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);
