CREATE DATABASE IF NOT EXISTS english_course CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE english_course;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    level VARCHAR(50) NOT NULL,
    duration INT UNSIGNED NOT NULL,
    price DECIMAL(12,0) UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    role ENUM('admin','student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(14,0) UNSIGNED NOT NULL,
    status ENUM('pending','paid','cancelled') DEFAULT 'pending' NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    course_id INT NOT NULL,
    course_name VARCHAR(200) NOT NULL,
    price DECIMAL(12,0) UNSIGNED NOT NULL,
    UNIQUE (order_id, course_id),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id)
) ENGINE=InnoDB;

INSERT IGNORE INTO categories(id,name,description) VALUES
(1,'Tiếng Anh giao tiếp','Phản xạ và tự tin trong giao tiếp hằng ngày'),
(2,'IELTS','Rèn luyện 4 kỹ năng theo mục tiêu band điểm'),
(3,'TOEIC','Luyện thi TOEIC cho sinh viên và người đi làm'),
(4,'Tiếng Anh công sở','Sử dụng tiếng Anh hiệu quả tại nơi làm việc');

INSERT IGNORE INTO courses(id,category_id,name,level,duration,price,description) VALUES
(1,1,'Giao tiếp tiếng Anh căn bản','A1 – A2',8,690000,'Xây dựng nền tảng phát âm, từ vựng và mẫu câu giao tiếp. Luyện tập các tình huống chào hỏi, mua sắm, hỏi đường và giới thiệu bản thân.'),
(2,2,'IELTS Foundation','4.0 – 5.0',10,1290000,'Làm quen với cấu trúc bài thi IELTS, xây dựng kỹ năng nghe, nói, đọc và viết từ nền tảng.'),
(3,3,'TOEIC 550+','Cơ bản',8,890000,'Hệ thống ngữ pháp và từ vựng, luyện Listening & Reading với các dạng bài TOEIC phổ biến.'),
(4,2,'IELTS Intensive 6.5+','Trung cấp',12,2190000,'Phát triển kỹ năng làm bài, chiến lược quản lý thời gian và luyện tập đề IELTS theo chủ điểm.'),
(5,4,'English for Work','B1 – B2',6,990000,'Thực hành email, cuộc họp, thuyết trình và giao tiếp chuyên nghiệp bằng tiếng Anh.'),
(6,1,'Speaking & Pronunciation','A2 – B1',6,790000,'Cải thiện phát âm, ngữ điệu và sự tự tin khi nói qua các chủ đề gần gũi.');

INSERT IGNORE INTO users(name,email,password,role) VALUES
('Quản trị viên','admin@english.vn','$2y$12$SzmjlP9h4MpKN1nJuids1OHMPB3X5GRl/41WYdkDe9CRzpHbK3Z/y','admin'),
('Học viên demo','student@english.vn','$2y$12$hW9fCzDmsfCAqMA0PsqWUOA8866ZDusnFiiT2yCERxgegwgRJ9GZa','student');
