-- ============================================================
-- Graceland Tourism - Complete Database Schema
-- MySQL/MariaDB 10.4+ | Charset: utf8mb4
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

CREATE DATABASE IF NOT EXISTS graceland_tourism
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE graceland_tourism;

-- ------------------------------------------------------------
-- ROLES & PERMISSIONS (RBAC)
-- ------------------------------------------------------------
CREATE TABLE roles (
  id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  slug VARCHAR(50) NOT NULL UNIQUE,
  description VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE permissions (
  id SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  slug VARCHAR(100) NOT NULL UNIQUE,
  module VARCHAR(50) NOT NULL,
  description VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE role_permissions (
  role_id TINYINT UNSIGNED NOT NULL,
  permission_id SMALLINT UNSIGNED NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
  FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- USERS
-- ------------------------------------------------------------
CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  role_id TINYINT UNSIGNED NOT NULL DEFAULT 7,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(191) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  password VARCHAR(255) NOT NULL,
  avatar VARCHAR(255) NULL,
  country VARCHAR(100) NULL,
  city VARCHAR(100) NULL,
  address TEXT NULL,
  date_of_birth DATE NULL,
  gender ENUM('male','female','other') NULL,
  preferred_language VARCHAR(5) DEFAULT 'en',
  preferred_currency VARCHAR(3) DEFAULT 'USD',
  email_verified_at TIMESTAMP NULL,
  phone_verified_at TIMESTAMP NULL,
  two_factor_secret VARCHAR(255) NULL,
  two_factor_enabled TINYINT(1) DEFAULT 0,
  loyalty_points INT UNSIGNED DEFAULT 0,
  referral_code VARCHAR(20) UNIQUE,
  referred_by INT UNSIGNED NULL,
  status ENUM('active','inactive','banned','pending') DEFAULT 'pending',
  last_login_at TIMESTAMP NULL,
  last_login_ip VARCHAR(45) NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at TIMESTAMP NULL,
  INDEX idx_users_email (email),
  INDEX idx_users_role (role_id),
  INDEX idx_users_status (status),
  FOREIGN KEY (role_id) REFERENCES roles(id),
  FOREIGN KEY (referred_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE password_resets (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(191) NOT NULL,
  token VARCHAR(255) NOT NULL,
  expires_at TIMESTAMP NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pr_email (email),
  INDEX idx_pr_token (token(64))
) ENGINE=InnoDB;

CREATE TABLE email_verifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  token VARCHAR(255) NOT NULL,
  expires_at TIMESTAMP NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE api_tokens (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  token VARCHAR(255) NOT NULL UNIQUE,
  name VARCHAR(100) NULL,
  abilities JSON NULL,
  last_used_at TIMESTAMP NULL,
  expires_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- LANGUAGES & CURRENCIES
-- ------------------------------------------------------------
CREATE TABLE languages (
  id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(5) NOT NULL UNIQUE,
  name VARCHAR(50) NOT NULL,
  native_name VARCHAR(50) NOT NULL,
  direction ENUM('ltr','rtl') DEFAULT 'ltr',
  is_default TINYINT(1) DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  sort_order TINYINT UNSIGNED DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE currencies (
  id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(3) NOT NULL UNIQUE,
  name VARCHAR(50) NOT NULL,
  symbol VARCHAR(10) NOT NULL,
  exchange_rate DECIMAL(12,6) DEFAULT 1.000000,
  is_default TINYINT(1) DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  decimal_places TINYINT UNSIGNED DEFAULT 2
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- DESTINATIONS
-- ------------------------------------------------------------
CREATE TABLE destinations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(150) NOT NULL UNIQUE,
  country VARCHAR(100) NOT NULL DEFAULT 'Rwanda',
  region VARCHAR(100) NULL,
  short_description VARCHAR(500) NULL,
  description LONGTEXT NULL,
  hero_image VARCHAR(255) NULL,
  thumbnail VARCHAR(255) NULL,
  video_url VARCHAR(500) NULL,
  latitude DECIMAL(10,8) NULL,
  longitude DECIMAL(11,8) NULL,
  climate VARCHAR(100) NULL,
  best_season VARCHAR(100) NULL,
  weather_info TEXT NULL,
  activities JSON NULL,
  meta_title VARCHAR(160) NULL,
  meta_description VARCHAR(320) NULL,
  meta_keywords VARCHAR(255) NULL,
  og_image VARCHAR(255) NULL,
  is_featured TINYINT(1) DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  view_count INT UNSIGNED DEFAULT 0,
  sort_order INT UNSIGNED DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at TIMESTAMP NULL,
  INDEX idx_dest_slug (slug),
  INDEX idx_dest_featured (is_featured),
  INDEX idx_dest_active (is_active),
  FULLTEXT idx_dest_search (name, short_description, description)
) ENGINE=InnoDB;

CREATE TABLE destination_gallery (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  destination_id INT UNSIGNED NOT NULL,
  type ENUM('image','video','drone') DEFAULT 'image',
  file_path VARCHAR(255) NOT NULL,
  title VARCHAR(150) NULL,
  caption VARCHAR(500) NULL,
  alt_text VARCHAR(255) NULL,
  sort_order INT UNSIGNED DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE destination_faqs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  destination_id INT UNSIGNED NOT NULL,
  question VARCHAR(500) NOT NULL,
  answer TEXT NOT NULL,
  sort_order INT UNSIGNED DEFAULT 0,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- CATEGORIES (packages, experiences, safaris, blog)
-- ------------------------------------------------------------
CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  parent_id INT UNSIGNED NULL,
  type ENUM('package','safari','experience','blog','gallery') NOT NULL,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL,
  description TEXT NULL,
  icon VARCHAR(100) NULL,
  image VARCHAR(255) NULL,
  is_active TINYINT(1) DEFAULT 1,
  sort_order INT UNSIGNED DEFAULT 0,
  UNIQUE KEY uk_cat_type_slug (type, slug),
  FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TOUR PACKAGES
-- ------------------------------------------------------------
CREATE TABLE packages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  destination_id INT UNSIGNED NULL,
  category_id INT UNSIGNED NULL,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  short_description VARCHAR(500) NULL,
  description LONGTEXT NULL,
  itinerary LONGTEXT NULL,
  accommodation TEXT NULL,
  meals TEXT NULL,
  transport TEXT NULL,
  included TEXT NULL,
  excluded TEXT NULL,
  cancellation_policy TEXT NULL,
  price DECIMAL(12,2) NOT NULL,
  discount_price DECIMAL(12,2) NULL,
  discount_percent TINYINT UNSIGNED NULL,
  currency VARCHAR(3) DEFAULT 'USD',
  duration_days SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  duration_nights SMALLINT UNSIGNED DEFAULT 0,
  difficulty ENUM('easy','moderate','challenging','extreme') DEFAULT 'easy',
  max_guests SMALLINT UNSIGNED DEFAULT 20,
  min_guests SMALLINT UNSIGNED DEFAULT 1,
  min_age TINYINT UNSIGNED DEFAULT 0,
  hero_image VARCHAR(255) NULL,
  thumbnail VARCHAR(255) NULL,
  video_url VARCHAR(500) NULL,
  package_type ENUM('safari','tour','experience','custom') DEFAULT 'tour',
  safari_type VARCHAR(50) NULL,
  is_featured TINYINT(1) DEFAULT 0,
  is_popular TINYINT(1) DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  average_rating DECIMAL(3,2) DEFAULT 0.00,
  review_count INT UNSIGNED DEFAULT 0,
  booking_count INT UNSIGNED DEFAULT 0,
  view_count INT UNSIGNED DEFAULT 0,
  meta_title VARCHAR(160) NULL,
  meta_description VARCHAR(320) NULL,
  meta_keywords VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at TIMESTAMP NULL,
  INDEX idx_pkg_slug (slug),
  INDEX idx_pkg_price (price),
  INDEX idx_pkg_featured (is_featured),
  INDEX idx_pkg_type (package_type),
  INDEX idx_pkg_dest (destination_id),
  FULLTEXT idx_pkg_search (title, short_description, description),
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE package_gallery (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  package_id INT UNSIGNED NOT NULL,
  type ENUM('image','video') DEFAULT 'image',
  file_path VARCHAR(255) NOT NULL,
  title VARCHAR(150) NULL,
  alt_text VARCHAR(255) NULL,
  sort_order INT UNSIGNED DEFAULT 0,
  FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE package_availability (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  package_id INT UNSIGNED NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  available_slots SMALLINT UNSIGNED NOT NULL,
  price_override DECIMAL(12,2) NULL,
  status ENUM('available','limited','sold_out','cancelled') DEFAULT 'available',
  UNIQUE KEY uk_pkg_dates (package_id, start_date),
  FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE package_extras (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  package_id INT UNSIGNED NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT NULL,
  price DECIMAL(12,2) NOT NULL,
  price_type ENUM('per_person','per_booking','per_day') DEFAULT 'per_person',
  is_active TINYINT(1) DEFAULT 1,
  FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- ACCOMMODATION
-- ------------------------------------------------------------
CREATE TABLE accommodations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  destination_id INT UNSIGNED NULL,
  name VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  type ENUM('hotel','lodge','camping','resort','guesthouse') NOT NULL,
  star_rating TINYINT UNSIGNED DEFAULT 3,
  short_description VARCHAR(500) NULL,
  description LONGTEXT NULL,
  amenities JSON NULL,
  address VARCHAR(255) NULL,
  latitude DECIMAL(10,8) NULL,
  longitude DECIMAL(11,8) NULL,
  price_from DECIMAL(12,2) NOT NULL,
  currency VARCHAR(3) DEFAULT 'USD',
  hero_image VARCHAR(255) NULL,
  thumbnail VARCHAR(255) NULL,
  check_in_time TIME DEFAULT '14:00:00',
  check_out_time TIME DEFAULT '11:00:00',
  is_featured TINYINT(1) DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  average_rating DECIMAL(3,2) DEFAULT 0.00,
  review_count INT UNSIGNED DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at TIMESTAMP NULL,
  INDEX idx_acc_slug (slug),
  INDEX idx_acc_type (type),
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE accommodation_gallery (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  accommodation_id INT UNSIGNED NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  title VARCHAR(150) NULL,
  alt_text VARCHAR(255) NULL,
  sort_order INT UNSIGNED DEFAULT 0,
  FOREIGN KEY (accommodation_id) REFERENCES accommodations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- BOOKINGS
-- ------------------------------------------------------------
CREATE TABLE bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  booking_number VARCHAR(30) NOT NULL UNIQUE,
  user_id INT UNSIGNED NULL,
  package_id INT UNSIGNED NOT NULL,
  availability_id INT UNSIGNED NULL,
  guest_first_name VARCHAR(100) NOT NULL,
  guest_last_name VARCHAR(100) NOT NULL,
  guest_email VARCHAR(191) NOT NULL,
  guest_phone VARCHAR(30) NULL,
  travel_date DATE NOT NULL,
  end_date DATE NULL,
  adults SMALLINT UNSIGNED DEFAULT 1,
  children SMALLINT UNSIGNED DEFAULT 0,
  infants SMALLINT UNSIGNED DEFAULT 0,
  special_requests TEXT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  discount_amount DECIMAL(12,2) DEFAULT 0.00,
  tax_amount DECIMAL(12,2) DEFAULT 0.00,
  extras_amount DECIMAL(12,2) DEFAULT 0.00,
  total_amount DECIMAL(12,2) NOT NULL,
  currency VARCHAR(3) DEFAULT 'USD',
  coupon_id INT UNSIGNED NULL,
  status ENUM('pending','confirmed','paid','cancelled','completed','refunded') DEFAULT 'pending',
  payment_status ENUM('unpaid','partial','paid','refunded') DEFAULT 'unpaid',
  source VARCHAR(50) DEFAULT 'website',
  assigned_guide_id INT UNSIGNED NULL,
  notes TEXT NULL,
  cancelled_at TIMESTAMP NULL,
  cancel_reason TEXT NULL,
  confirmed_at TIMESTAMP NULL,
  completed_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_book_number (booking_number),
  INDEX idx_book_user (user_id),
  INDEX idx_book_status (status),
  INDEX idx_book_date (travel_date),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (package_id) REFERENCES packages(id),
  FOREIGN KEY (availability_id) REFERENCES package_availability(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE booking_extras (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_id INT UNSIGNED NOT NULL,
  extra_id INT UNSIGNED NULL,
  name VARCHAR(150) NOT NULL,
  quantity SMALLINT UNSIGNED DEFAULT 1,
  unit_price DECIMAL(12,2) NOT NULL,
  total_price DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
  FOREIGN KEY (extra_id) REFERENCES package_extras(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE booking_guests (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_id INT UNSIGNED NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(191) NULL,
  phone VARCHAR(30) NULL,
  date_of_birth DATE NULL,
  passport_number VARCHAR(50) NULL,
  nationality VARCHAR(100) NULL,
  guest_type ENUM('adult','child','infant') DEFAULT 'adult',
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- PAYMENTS & INVOICES
-- ------------------------------------------------------------
CREATE TABLE payments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  booking_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  transaction_id VARCHAR(100) NULL,
  payment_method ENUM('stripe','paypal','visa','mastercard','mtn_momo','airtel_money','bank_transfer','cash') NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  currency VARCHAR(3) DEFAULT 'USD',
  status ENUM('pending','processing','completed','failed','refunded','cancelled') DEFAULT 'pending',
  gateway_response JSON NULL,
  paid_at TIMESTAMP NULL,
  refunded_at TIMESTAMP NULL,
  refund_amount DECIMAL(12,2) NULL,
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_pay_booking (booking_id),
  INDEX idx_pay_status (status),
  INDEX idx_pay_method (payment_method),
  FOREIGN KEY (booking_id) REFERENCES bookings(id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE invoices (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  invoice_number VARCHAR(30) NOT NULL UNIQUE,
  booking_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  tax_amount DECIMAL(12,2) DEFAULT 0.00,
  discount_amount DECIMAL(12,2) DEFAULT 0.00,
  total_amount DECIMAL(12,2) NOT NULL,
  currency VARCHAR(3) DEFAULT 'USD',
  status ENUM('draft','sent','paid','overdue','cancelled') DEFAULT 'draft',
  due_date DATE NULL,
  pdf_path VARCHAR(255) NULL,
  sent_at TIMESTAMP NULL,
  paid_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- COUPONS & TAXES
-- ------------------------------------------------------------
CREATE TABLE coupons (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  type ENUM('percentage','fixed') NOT NULL,
  value DECIMAL(12,2) NOT NULL,
  min_amount DECIMAL(12,2) DEFAULT 0.00,
  max_discount DECIMAL(12,2) NULL,
  usage_limit INT UNSIGNED NULL,
  used_count INT UNSIGNED DEFAULT 0,
  per_user_limit TINYINT UNSIGNED DEFAULT 1,
  starts_at TIMESTAMP NULL,
  expires_at TIMESTAMP NULL,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE taxes (
  id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  rate DECIMAL(5,2) NOT NULL,
  type ENUM('inclusive','exclusive') DEFAULT 'exclusive',
  is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- REVIEWS & TESTIMONIALS
-- ------------------------------------------------------------
CREATE TABLE reviews (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  package_id INT UNSIGNED NULL,
  destination_id INT UNSIGNED NULL,
  accommodation_id INT UNSIGNED NULL,
  booking_id INT UNSIGNED NULL,
  rating TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
  title VARCHAR(200) NULL,
  comment TEXT NOT NULL,
  images JSON NULL,
  is_verified TINYINT(1) DEFAULT 0,
  is_approved TINYINT(1) DEFAULT 0,
  helpful_count INT UNSIGNED DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_rev_package (package_id),
  INDEX idx_rev_approved (is_approved),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
  FOREIGN KEY (accommodation_id) REFERENCES accommodations(id) ON DELETE CASCADE,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE testimonials (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  title VARCHAR(150) NULL,
  country VARCHAR(100) NULL,
  avatar VARCHAR(255) NULL,
  content TEXT NOT NULL,
  rating TINYINT UNSIGNED DEFAULT 5,
  package_name VARCHAR(200) NULL,
  is_featured TINYINT(1) DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  sort_order INT UNSIGNED DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- BLOG
-- ------------------------------------------------------------
CREATE TABLE blog_posts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  author_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NULL,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  excerpt VARCHAR(500) NULL,
  content LONGTEXT NOT NULL,
  featured_image VARCHAR(255) NULL,
  meta_title VARCHAR(160) NULL,
  meta_description VARCHAR(320) NULL,
  meta_keywords VARCHAR(255) NULL,
  status ENUM('draft','published','archived') DEFAULT 'draft',
  is_featured TINYINT(1) DEFAULT 0,
  view_count INT UNSIGNED DEFAULT 0,
  published_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at TIMESTAMP NULL,
  INDEX idx_blog_slug (slug),
  INDEX idx_blog_status (status),
  FULLTEXT idx_blog_search (title, excerpt, content),
  FOREIGN KEY (author_id) REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE blog_comments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  post_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  parent_id INT UNSIGNED NULL,
  author_name VARCHAR(100) NULL,
  author_email VARCHAR(191) NULL,
  content TEXT NOT NULL,
  is_approved TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (post_id) REFERENCES blog_posts(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (parent_id) REFERENCES blog_comments(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE blog_tags (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  slug VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE blog_post_tags (
  post_id INT UNSIGNED NOT NULL,
  tag_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (post_id, tag_id),
  FOREIGN KEY (post_id) REFERENCES blog_posts(id) ON DELETE CASCADE,
  FOREIGN KEY (tag_id) REFERENCES blog_tags(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- GALLERY
-- ------------------------------------------------------------
CREATE TABLE gallery_albums (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  slug VARCHAR(150) NOT NULL UNIQUE,
  description TEXT NULL,
  cover_image VARCHAR(255) NULL,
  category_id INT UNSIGNED NULL,
  is_active TINYINT(1) DEFAULT 1,
  sort_order INT UNSIGNED DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE gallery_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  album_id INT UNSIGNED NULL,
  type ENUM('image','video','drone','virtual_tour') DEFAULT 'image',
  file_path VARCHAR(255) NOT NULL,
  thumbnail VARCHAR(255) NULL,
  title VARCHAR(150) NULL,
  caption VARCHAR(500) NULL,
  alt_text VARCHAR(255) NULL,
  destination_id INT UNSIGNED NULL,
  is_featured TINYINT(1) DEFAULT 0,
  sort_order INT UNSIGNED DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (album_id) REFERENCES gallery_albums(id) ON DELETE SET NULL,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- FAQs
-- ------------------------------------------------------------
CREATE TABLE faqs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category VARCHAR(100) NOT NULL DEFAULT 'general',
  question VARCHAR(500) NOT NULL,
  answer TEXT NOT NULL,
  is_active TINYINT(1) DEFAULT 1,
  sort_order INT UNSIGNED DEFAULT 0,
  view_count INT UNSIGNED DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FULLTEXT idx_faq_search (question, answer)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- EMPLOYEES, GUIDES, FLEET
-- ------------------------------------------------------------
CREATE TABLE employees (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  employee_number VARCHAR(30) UNIQUE,
  department VARCHAR(100) NULL,
  position VARCHAR(100) NULL,
  hire_date DATE NULL,
  salary DECIMAL(12,2) NULL,
  status ENUM('active','inactive','terminated') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE tour_guides (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  bio TEXT NULL,
  specialties JSON NULL,
  languages JSON NULL,
  experience_years TINYINT UNSIGNED DEFAULT 0,
  license_number VARCHAR(50) NULL,
  rating DECIMAL(3,2) DEFAULT 0.00,
  is_available TINYINT(1) DEFAULT 1,
  avatar VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE vehicles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  type ENUM('safari_van','land_cruiser','minibus','coach','boat','helicopter') NOT NULL,
  plate_number VARCHAR(30) UNIQUE,
  capacity SMALLINT UNSIGNED DEFAULT 4,
  year SMALLINT UNSIGNED NULL,
  status ENUM('available','in_use','maintenance','retired') DEFAULT 'available',
  image VARCHAR(255) NULL,
  features JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- WISHLISTS, NOTIFICATIONS, MESSAGES
-- ------------------------------------------------------------
CREATE TABLE wishlists (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  package_id INT UNSIGNED NULL,
  destination_id INT UNSIGNED NULL,
  accommodation_id INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_wish (user_id, package_id, destination_id, accommodation_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
  FOREIGN KEY (accommodation_id) REFERENCES accommodations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  type VARCHAR(50) NOT NULL,
  title VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  data JSON NULL,
  channel ENUM('in_app','email','sms','whatsapp') DEFAULT 'in_app',
  is_read TINYINT(1) DEFAULT 0,
  read_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_notif_user (user_id, is_read),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sender_id INT UNSIGNED NULL,
  receiver_id INT UNSIGNED NULL,
  name VARCHAR(100) NULL,
  email VARCHAR(191) NULL,
  phone VARCHAR(30) NULL,
  subject VARCHAR(255) NOT NULL,
  body TEXT NOT NULL,
  type ENUM('contact','inquiry','support','internal') DEFAULT 'contact',
  status ENUM('new','read','replied','archived') DEFAULT 'new',
  parent_id INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (parent_id) REFERENCES messages(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- NEWSLETTER, SETTINGS, MENUS
-- ------------------------------------------------------------
CREATE TABLE subscribers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(191) NOT NULL UNIQUE,
  name VARCHAR(100) NULL,
  status ENUM('active','unsubscribed') DEFAULT 'active',
  token VARCHAR(100) NULL,
  subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  unsubscribed_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE settings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `group` VARCHAR(50) NOT NULL DEFAULT 'general',
  `key` VARCHAR(100) NOT NULL,
  `value` LONGTEXT NULL,
  type ENUM('string','text','number','boolean','json','file') DEFAULT 'string',
  UNIQUE KEY uk_settings (`group`, `key`)
) ENGINE=InnoDB;

CREATE TABLE menus (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  location VARCHAR(50) NOT NULL,
  items JSON NOT NULL,
  is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE email_templates (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  subject VARCHAR(255) NOT NULL,
  body LONGTEXT NOT NULL,
  variables JSON NULL,
  is_active TINYINT(1) DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TEAM, AWARDS, PARTNERS, STATS
-- ------------------------------------------------------------
CREATE TABLE team_members (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  position VARCHAR(150) NOT NULL,
  bio TEXT NULL,
  avatar VARCHAR(255) NULL,
  email VARCHAR(191) NULL,
  social_links JSON NULL,
  is_active TINYINT(1) DEFAULT 1,
  sort_order INT UNSIGNED DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE awards (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  issuer VARCHAR(150) NULL,
  year YEAR NULL,
  image VARCHAR(255) NULL,
  description TEXT NULL,
  sort_order INT UNSIGNED DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE partners (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  logo VARCHAR(255) NOT NULL,
  website VARCHAR(255) NULL,
  is_active TINYINT(1) DEFAULT 1,
  sort_order INT UNSIGNED DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE site_statistics (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(100) NOT NULL,
  value VARCHAR(50) NOT NULL,
  icon VARCHAR(100) NULL,
  sort_order INT UNSIGNED DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- AUDIT & SYSTEM LOGS
-- ------------------------------------------------------------
CREATE TABLE audit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  action VARCHAR(100) NOT NULL,
  model_type VARCHAR(100) NULL,
  model_id INT UNSIGNED NULL,
  old_values JSON NULL,
  new_values JSON NULL,
  ip_address VARCHAR(45) NULL,
  user_agent VARCHAR(500) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_audit_user (user_id),
  INDEX idx_audit_action (action),
  INDEX idx_audit_date (created_at),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE system_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  level ENUM('debug','info','warning','error','critical') DEFAULT 'info',
  channel VARCHAR(50) DEFAULT 'app',
  message TEXT NOT NULL,
  context JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_slog_level (level),
  INDEX idx_slog_date (created_at)
) ENGINE=InnoDB;

CREATE TABLE page_views (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  page_url VARCHAR(500) NOT NULL,
  page_type VARCHAR(50) NULL,
  reference_id INT UNSIGNED NULL,
  session_id VARCHAR(100) NULL,
  user_id INT UNSIGNED NULL,
  ip_address VARCHAR(45) NULL,
  user_agent VARCHAR(500) NULL,
  referrer VARCHAR(500) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pv_date (created_at),
  INDEX idx_pv_type (page_type, reference_id)
) ENGINE=InnoDB;

CREATE TABLE rate_limits (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `key` VARCHAR(191) NOT NULL,
  hits INT UNSIGNED DEFAULT 1,
  expires_at TIMESTAMP NOT NULL,
  INDEX idx_rl_key (`key`),
  INDEX idx_rl_expires (expires_at)
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;
