SET FOREIGN_KEY_CHECKS=0;

CREATE DATABASE IF NOT EXISTS mobile_sell CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mobile_sell;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(191) NULL UNIQUE,
  mobile VARCHAR(15) NOT NULL UNIQUE,
  password VARCHAR(255) NULL,
  is_admin BOOLEAN NOT NULL DEFAULT FALSE,
  status ENUM('active','inactive','blocked') NOT NULL DEFAULT 'active',
  email_verified_at TIMESTAMP NULL,
  mobile_verified_at TIMESTAMP NULL,
  last_login_at TIMESTAMP NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  INDEX idx_users_status (status),
  INDEX idx_users_mobile (mobile)
) ENGINE=InnoDB;

CREATE TABLE customer_profiles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL UNIQUE,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NULL,
  date_of_birth DATE NULL,
  gender ENUM('male','female','other','prefer_not_to_say') NULL,
  whatsapp_number VARCHAR(15) NULL,
  preferred_language VARCHAR(10) NOT NULL DEFAULT 'en',
  marketing_consent BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_customer_profiles_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE otp_verifications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  mobile VARCHAR(15) NOT NULL,
  otp_hash VARCHAR(255) NOT NULL,
  purpose ENUM('login','signup','reset','payment','order') NOT NULL,
  attempt_count TINYINT UNSIGNED NOT NULL DEFAULT 0,
  expires_at TIMESTAMP NOT NULL,
  verified_at TIMESTAMP NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  INDEX idx_otp_mobile_purpose (mobile,purpose),
  INDEX idx_otp_expires (expires_at)
) ENGINE=InnoDB;

CREATE TABLE password_reset_tokens (
  email VARCHAR(191) PRIMARY KEY,
  token VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE personal_access_tokens (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tokenable_type VARCHAR(191) NOT NULL,
  tokenable_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(191) NOT NULL,
  token VARCHAR(64) NOT NULL UNIQUE,
  abilities TEXT NULL,
  last_used_at TIMESTAMP NULL,
  expires_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  INDEX idx_pat_tokenable (tokenable_type,tokenable_id)
) ENGINE=InnoDB;

CREATE TABLE addresses (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  user_id BIGINT UNSIGNED NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  mobile VARCHAR(15) NOT NULL,
  address_line_1 VARCHAR(255) NOT NULL,
  address_line_2 VARCHAR(255) NULL,
  landmark VARCHAR(120) NULL,
  pincode VARCHAR(10) NOT NULL,
  city VARCHAR(120) NOT NULL,
  state VARCHAR(120) NOT NULL,
  address_type ENUM('home','office','other') NOT NULL DEFAULT 'home',
  is_default BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  CONSTRAINT fk_addresses_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_addresses_user (user_id),
  INDEX idx_addresses_pincode (pincode)
) ENGINE=InnoDB;

CREATE TABLE cities (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  state VARCHAR(120) NOT NULL,
  country_code CHAR(2) NOT NULL DEFAULT 'IN',
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  express_pickup_enabled BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uk_city_state (name,state,country_code),
  INDEX idx_cities_active (is_active)
) ENGINE=InnoDB;

CREATE TABLE pincodes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pincode VARCHAR(10) NOT NULL UNIQUE,
  city_id BIGINT UNSIGNED NOT NULL,
  area_name VARCHAR(160) NULL,
  is_serviceable BOOLEAN NOT NULL DEFAULT TRUE,
  pickup_enabled BOOLEAN NOT NULL DEFAULT TRUE,
  express_pickup_enabled BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_pincodes_city FOREIGN KEY (city_id)
    REFERENCES cities(id) ON DELETE RESTRICT,
  INDEX idx_pincodes_serviceable (is_serviceable,pickup_enabled)
) ENGINE=InnoDB;

CREATE TABLE service_areas (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  city_id BIGINT UNSIGNED NOT NULL,
  pincode_id BIGINT UNSIGNED NOT NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  pickup_capacity INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_service_areas_city FOREIGN KEY (city_id)
    REFERENCES cities(id) ON DELETE CASCADE,
  CONSTRAINT fk_service_areas_pincode FOREIGN KEY (pincode_id)
    REFERENCES pincodes(id) ON DELETE CASCADE,
  UNIQUE KEY uk_service_area (city_id,pincode_id)
) ENGINE=InnoDB;

CREATE TABLE brands (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL UNIQUE,
  slug VARCHAR(160) NOT NULL UNIQUE,
  logo_url VARCHAR(255) NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  is_popular BOOLEAN NOT NULL DEFAULT FALSE,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  meta_title VARCHAR(180) NULL,
  meta_description VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  INDEX idx_brands_active_popular (is_active,is_popular)
) ENGINE=InnoDB;

CREATE TABLE models (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  brand_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(160) NOT NULL,
  slug VARCHAR(200) NOT NULL,
  image_url VARCHAR(255) NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  is_top_selling BOOLEAN NOT NULL DEFAULT FALSE,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  meta_title VARCHAR(180) NULL,
  meta_description VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  CONSTRAINT fk_models_brand FOREIGN KEY (brand_id)
    REFERENCES brands(id) ON DELETE RESTRICT,
  UNIQUE KEY uk_model_brand_slug (brand_id,slug),
  INDEX idx_models_active (is_active,is_top_selling)
) ENGINE=InnoDB;

CREATE TABLE model_variants (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  model_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(180) NOT NULL,
  ram_gb VARCHAR(20) NULL,
  storage_gb VARCHAR(20) NULL,
  base_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  maximum_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  CONSTRAINT fk_variants_model FOREIGN KEY (model_id)
    REFERENCES models(id) ON DELETE CASCADE,
  UNIQUE KEY uk_variant_model_name (model_id,name),
  INDEX idx_variants_active (is_active)
) ENGINE=InnoDB;

CREATE TABLE catalog_imports (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  imported_by BIGINT UNSIGNED NOT NULL,
  file_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  status ENUM('pending','processing','completed','failed') NOT NULL,
  total_rows INT UNSIGNED NOT NULL DEFAULT 0,
  success_rows INT UNSIGNED NOT NULL DEFAULT 0,
  failed_rows INT UNSIGNED NOT NULL DEFAULT 0,
  error_report JSON NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_catalog_imports_user FOREIGN KEY (imported_by)
    REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE condition_questions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(80) NOT NULL UNIQUE,
  step_number TINYINT UNSIGNED NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT NULL,
  question_type ENUM('single','multiple','boolean','text','number') NOT NULL,
  is_required BOOLEAN NOT NULL DEFAULT TRUE,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  INDEX idx_questions_step (step_number,is_active)
) ENGINE=InnoDB;

CREATE TABLE condition_options (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question_id BIGINT UNSIGNED NOT NULL,
  code VARCHAR(80) NOT NULL,
  label VARCHAR(255) NOT NULL,
  description TEXT NULL,
  image_url VARCHAR(255) NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_condition_options_question FOREIGN KEY (question_id)
    REFERENCES condition_questions(id) ON DELETE CASCADE,
  UNIQUE KEY uk_question_option (question_id,code)
) ENGINE=InnoDB;

CREATE TABLE pricing_rule_versions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  version_number INT UNSIGNED NOT NULL,
  name VARCHAR(120) NOT NULL,
  status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  effective_from TIMESTAMP NULL,
  effective_to TIMESTAMP NULL,
  created_by BIGINT UNSIGNED NOT NULL,
  published_by BIGINT UNSIGNED NULL,
  published_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_pricing_created_by FOREIGN KEY (created_by)
    REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pricing_published_by FOREIGN KEY (published_by)
    REFERENCES users(id) ON DELETE RESTRICT,
  UNIQUE KEY uk_pricing_version (version_number)
) ENGINE=InnoDB;

CREATE TABLE pricing_rules (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pricing_rule_version_id BIGINT UNSIGNED NOT NULL,
  model_variant_id BIGINT UNSIGNED NOT NULL,
  condition_question_id BIGINT UNSIGNED NULL,
  condition_option_id BIGINT UNSIGNED NULL,
  rule_type ENUM('deduction','bonus','fixed_price','percentage') NOT NULL,
  amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  percentage DECIMAL(8,4) NULL,
  minimum_price DECIMAL(12,2) NULL,
  maximum_price DECIMAL(12,2) NULL,
  priority INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_pricing_version FOREIGN KEY (pricing_rule_version_id)
    REFERENCES pricing_rule_versions(id) ON DELETE CASCADE,
  CONSTRAINT fk_pricing_variant FOREIGN KEY (model_variant_id)
    REFERENCES model_variants(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pricing_question FOREIGN KEY (condition_question_id)
    REFERENCES condition_questions(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pricing_option FOREIGN KEY (condition_option_id)
    REFERENCES condition_options(id) ON DELETE RESTRICT,
  INDEX idx_pricing_lookup (
    pricing_rule_version_id,model_variant_id,is_active,priority
  )
) ENGINE=InnoDB;

CREATE TABLE fee_configs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(80) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  fee_type ENUM('fixed','percentage') NOT NULL,
  amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  percentage DECIMAL(8,4) NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE quotes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  quote_number VARCHAR(40) NOT NULL UNIQUE,
  user_id BIGINT UNSIGNED NULL,
  model_variant_id BIGINT UNSIGNED NOT NULL,
  pricing_rule_version_id BIGINT UNSIGNED NOT NULL,
  base_price DECIMAL(12,2) NOT NULL,
  condition_deduction DECIMAL(12,2) NOT NULL DEFAULT 0,
  accessory_bonus DECIMAL(12,2) NOT NULL DEFAULT 0,
  processing_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
  imei_validation_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
  offer_discount DECIMAL(12,2) NOT NULL DEFAULT 0,
  final_price DECIMAL(12,2) NOT NULL,
  status ENUM('draft','active','expired','converted','cancelled') NOT NULL DEFAULT 'draft',
  expires_at TIMESTAMP NULL,
  converted_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_quotes_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_quotes_variant FOREIGN KEY (model_variant_id)
    REFERENCES model_variants(id) ON DELETE RESTRICT,
  CONSTRAINT fk_quotes_pricing FOREIGN KEY (pricing_rule_version_id)
    REFERENCES pricing_rule_versions(id) ON DELETE RESTRICT,
  INDEX idx_quotes_user_status (user_id,status),
  INDEX idx_quotes_expiry (expires_at)
) ENGINE=InnoDB;

CREATE TABLE quote_answers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  quote_id BIGINT UNSIGNED NOT NULL,
  condition_question_id BIGINT UNSIGNED NOT NULL,
  condition_option_id BIGINT UNSIGNED NULL,
  answer_value TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_quote_answers_quote FOREIGN KEY (quote_id)
    REFERENCES quotes(id) ON DELETE CASCADE,
  CONSTRAINT fk_quote_answers_question FOREIGN KEY (condition_question_id)
    REFERENCES condition_questions(id) ON DELETE RESTRICT,
  CONSTRAINT fk_quote_answers_option FOREIGN KEY (condition_option_id)
    REFERENCES condition_options(id) ON DELETE RESTRICT,
  UNIQUE KEY uk_quote_question (quote_id,condition_question_id)
) ENGINE=InnoDB;

CREATE TABLE quote_price_breakdowns (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  quote_id BIGINT UNSIGNED NOT NULL,
  label VARCHAR(120) NOT NULL,
  rule_code VARCHAR(80) NULL,
  amount DECIMAL(12,2) NOT NULL,
  entry_type ENUM('add','deduct','discount') NOT NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_breakdown_quote FOREIGN KEY (quote_id)
    REFERENCES quotes(id) ON DELETE CASCADE,
  INDEX idx_breakdown_quote (quote_id)
) ENGINE=InnoDB;

CREATE TABLE offers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  code VARCHAR(80) NOT NULL UNIQUE,
  name VARCHAR(160) NOT NULL,
  offer_type ENUM('fixed','percentage','voucher') NOT NULL,
  amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  percentage DECIMAL(8,4) NULL,
  minimum_order_amount DECIMAL(12,2) NULL,
  maximum_discount DECIMAL(12,2) NULL,
  starts_at TIMESTAMP NULL,
  ends_at TIMESTAMP NULL,
  usage_limit INT UNSIGNED NULL,
  per_user_limit INT UNSIGNED NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE quote_offers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  quote_id BIGINT UNSIGNED NOT NULL,
  offer_id BIGINT UNSIGNED NOT NULL,
  discount_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  status ENUM('applied','removed','expired') NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_quote_offers_quote FOREIGN KEY (quote_id)
    REFERENCES quotes(id) ON DELETE CASCADE,
  CONSTRAINT fk_quote_offers_offer FOREIGN KEY (offer_id)
    REFERENCES offers(id) ON DELETE RESTRICT,
  UNIQUE KEY uk_quote_offer (quote_id,offer_id)
) ENGINE=InnoDB;

CREATE TABLE vouchers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  offer_id BIGINT UNSIGNED NULL,
  voucher_code VARCHAR(100) NOT NULL UNIQUE,
  provider VARCHAR(120) NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  status ENUM('generated','issued','redeemed','expired','failed') NOT NULL,
  issued_to BIGINT UNSIGNED NULL,
  issued_at TIMESTAMP NULL,
  expires_at TIMESTAMP NULL,
  redeemed_at TIMESTAMP NULL,
  provider_reference VARCHAR(191) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_vouchers_offer FOREIGN KEY (offer_id)
    REFERENCES offers(id) ON DELETE SET NULL,
  CONSTRAINT fk_vouchers_user FOREIGN KEY (issued_to)
    REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  service_number VARCHAR(40) NOT NULL UNIQUE,
  user_id BIGINT UNSIGNED NOT NULL,
  quote_id BIGINT UNSIGNED NOT NULL,
  address_id BIGINT UNSIGNED NOT NULL,
  payment_method_id BIGINT UNSIGNED NULL,
  status VARCHAR(40) NOT NULL,
  base_price DECIMAL(12,2) NOT NULL,
  processing_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
  imei_validation_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
  discount_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  final_amount DECIMAL(12,2) NOT NULL,
  quote_snapshot JSON NOT NULL,
  address_snapshot JSON NOT NULL,
  checkout_id VARCHAR(80) NULL,
  idempotency_key VARCHAR(100) NULL UNIQUE,
  cancelled_at TIMESTAMP NULL,
  cancellation_reason TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT fk_orders_quote FOREIGN KEY (quote_id)
    REFERENCES quotes(id) ON DELETE RESTRICT,
  CONSTRAINT fk_orders_address FOREIGN KEY (address_id)
    REFERENCES addresses(id) ON DELETE RESTRICT,
  CONSTRAINT fk_orders_payment_method FOREIGN KEY (payment_method_id)
    REFERENCES payment_methods(id) ON DELETE RESTRICT,
  INDEX idx_orders_user_status (user_id,status),
  INDEX idx_orders_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE order_status_history (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  from_status VARCHAR(40) NULL,
  to_status VARCHAR(40) NOT NULL,
  reason TEXT NULL,
  changed_by BIGINT UNSIGNED NULL,
  metadata JSON NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_order_status_order FOREIGN KEY (order_id)
    REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_order_status_user FOREIGN KEY (changed_by)
    REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_order_status_order (order_id,created_at)
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  model_variant_id BIGINT UNSIGNED NOT NULL,
  device_name VARCHAR(255) NOT NULL,
  quantity TINYINT UNSIGNED NOT NULL DEFAULT 1,
  original_price DECIMAL(12,2) NOT NULL,
  final_price DECIMAL(12,2) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id)
    REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_order_items_variant FOREIGN KEY (model_variant_id)
    REFERENCES model_variants(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE order_notes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  note TEXT NOT NULL,
  visibility ENUM('internal','customer') NOT NULL DEFAULT 'internal',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_order_notes_order FOREIGN KEY (order_id)
    REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_order_notes_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE pickup_slots (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  city_id BIGINT UNSIGNED NOT NULL,
  pincode_id BIGINT UNSIGNED NULL,
  slot_date DATE NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  pickup_type ENUM('default','express') NOT NULL DEFAULT 'default',
  capacity INT UNSIGNED NOT NULL DEFAULT 1,
  booked_count INT UNSIGNED NOT NULL DEFAULT 0,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_pickup_slots_city FOREIGN KEY (city_id)
    REFERENCES cities(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pickup_slots_pincode FOREIGN KEY (pincode_id)
    REFERENCES pincodes(id) ON DELETE RESTRICT,
  UNIQUE KEY uk_pickup_slot (
    city_id,pincode_id,slot_date,start_time,end_time,pickup_type
  ),
  INDEX idx_pickup_slot_lookup (slot_date,is_active)
) ENGINE=InnoDB;

CREATE TABLE pickup_slot_reservations (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pickup_slot_id BIGINT UNSIGNED NOT NULL,
  order_id BIGINT UNSIGNED NULL,
  reservation_token VARCHAR(100) NOT NULL UNIQUE,
  expires_at TIMESTAMP NOT NULL,
  status ENUM('reserved','confirmed','released','expired') NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_reservation_slot FOREIGN KEY (pickup_slot_id)
    REFERENCES pickup_slots(id) ON DELETE CASCADE,
  CONSTRAINT fk_reservation_order FOREIGN KEY (order_id)
    REFERENCES orders(id) ON DELETE SET NULL,
  INDEX idx_reservation_expiry (expires_at,status)
) ENGINE=InnoDB;

CREATE TABLE pickup_assignments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  agent_id BIGINT UNSIGNED NOT NULL,
  pickup_slot_id BIGINT UNSIGNED NOT NULL,
  assigned_by BIGINT UNSIGNED NOT NULL,
  status ENUM('assigned','accepted','in_progress','completed','failed','reassigned') NOT NULL,
  assigned_at TIMESTAMP NOT NULL,
  accepted_at TIMESTAMP NULL,
  completed_at TIMESTAMP NULL,
  failure_reason TEXT NULL,
  notes TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_pickup_order FOREIGN KEY (order_id)
    REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_pickup_agent FOREIGN KEY (agent_id)
    REFERENCES pickup_agents(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pickup_slot FOREIGN KEY (pickup_slot_id)
    REFERENCES pickup_slots(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pickup_assigned_by FOREIGN KEY (assigned_by)
    REFERENCES users(id) ON DELETE RESTRICT,
  INDEX idx_pickup_assignment_status (status)
) ENGINE=InnoDB;

CREATE TABLE pickup_agents (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL UNIQUE,
  employee_code VARCHAR(80) NOT NULL UNIQUE,
  phone VARCHAR(15) NOT NULL,
  city_id BIGINT UNSIGNED NULL,
  status ENUM('active','inactive','on_leave','blocked') NOT NULL DEFAULT 'active',
  current_latitude DECIMAL(10,7) NULL,
  current_longitude DECIMAL(10,7) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_pickup_agents_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_pickup_agents_city FOREIGN KEY (city_id)
    REFERENCES cities(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE pickup_agent_availability (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  agent_id BIGINT UNSIGNED NOT NULL,
  available_date DATE NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  is_available BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_agent_availability_agent FOREIGN KEY (agent_id)
    REFERENCES pickup_agents(id) ON DELETE CASCADE,
  UNIQUE KEY uk_agent_availability (agent_id,available_date,start_time,end_time)
) ENGINE=InnoDB;

CREATE TABLE inspections (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  order_id BIGINT UNSIGNED NOT NULL,
  agent_id BIGINT UNSIGNED NOT NULL,
  original_quote_amount DECIMAL(12,2) NOT NULL,
  revised_quote_amount DECIMAL(12,2) NULL,
  actual_condition JSON NULL,
  inspection_notes TEXT NULL,
  customer_decision ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  customer_decision_at TIMESTAMP NULL,
  device_identity_verified BOOLEAN NOT NULL DEFAULT FALSE,
  device_returned BOOLEAN NOT NULL DEFAULT FALSE,
  inspected_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_inspections_order FOREIGN KEY (order_id)
    REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_inspections_agent FOREIGN KEY (agent_id)
    REFERENCES pickup_agents(id) ON DELETE RESTRICT,
  UNIQUE KEY uk_inspection_order (order_id)
) ENGINE=InnoDB;

CREATE TABLE inspection_photos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  inspection_id BIGINT UNSIGNED NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  file_type VARCHAR(80) NOT NULL,
  photo_type ENUM('front','back','screen','imei','other') NOT NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_inspection_photos_inspection FOREIGN KEY (inspection_id)
    REFERENCES inspections(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE payment_methods (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(80) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  provider VARCHAR(120) NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE payments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  order_id BIGINT UNSIGNED NOT NULL,
  payment_method_id BIGINT UNSIGNED NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  currency CHAR(3) NOT NULL DEFAULT 'INR',
  status ENUM('pending','processing','completed','failed','refunded','cancelled') NOT NULL,
  provider VARCHAR(120) NULL,
  provider_reference VARCHAR(191) NULL,
  transaction_reference VARCHAR(191) NULL,
  payment_details_encrypted TEXT NULL,
  failure_reason TEXT NULL,
  paid_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_payments_order FOREIGN KEY (order_id)
    REFERENCES orders(id) ON DELETE RESTRICT,
  CONSTRAINT fk_payments_method FOREIGN KEY (payment_method_id)
    REFERENCES payment_methods(id) ON DELETE RESTRICT,
  UNIQUE KEY uk_payment_provider_reference (provider,provider_reference),
  INDEX idx_payments_order_status (order_id,status)
) ENGINE=InnoDB;

CREATE TABLE payment_transactions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  payment_id BIGINT UNSIGNED NOT NULL,
  event_type VARCHAR(80) NOT NULL,
  provider_status VARCHAR(80) NULL,
  provider_payload JSON NULL,
  response_payload JSON NULL,
  is_success BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_payment_transactions_payment FOREIGN KEY (payment_id)
    REFERENCES payments(id) ON DELETE CASCADE,
  INDEX idx_payment_transaction_payment (payment_id,created_at)
) ENGINE=InnoDB;

CREATE TABLE payment_webhook_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  provider VARCHAR(120) NOT NULL,
  event_id VARCHAR(191) NOT NULL,
  event_type VARCHAR(120) NOT NULL,
  payload JSON NOT NULL,
  signature VARCHAR(255) NULL,
  processed_at TIMESTAMP NULL,
  processing_error TEXT NULL,
  created_at TIMESTAMP NULL,
  UNIQUE KEY uk_provider_event (provider,event_id)
) ENGINE=InnoDB;

CREATE TABLE refunds (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  payment_id BIGINT UNSIGNED NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  reason TEXT NULL,
  status ENUM('requested','processing','completed','failed') NOT NULL,
  provider_reference VARCHAR(191) NULL,
  requested_by BIGINT UNSIGNED NOT NULL,
  completed_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_refunds_payment FOREIGN KEY (payment_id)
    REFERENCES payments(id) ON DELETE RESTRICT,
  CONSTRAINT fk_refunds_requested_by FOREIGN KEY (requested_by)
    REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE roles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  display_name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  is_system BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE permissions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  display_name VARCHAR(160) NOT NULL,
  module VARCHAR(80) NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  INDEX idx_permissions_module (module)
) ENGINE=InnoDB;

CREATE TABLE role_user (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  assigned_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_role_user_role FOREIGN KEY (role_id)
    REFERENCES roles(id) ON DELETE CASCADE,
  CONSTRAINT fk_role_user_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_role_user_assigned_by FOREIGN KEY (assigned_by)
    REFERENCES users(id) ON DELETE SET NULL,
  UNIQUE KEY uk_role_user (role_id,user_id)
) ENGINE=InnoDB;

CREATE TABLE permission_role (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  permission_id BIGINT UNSIGNED NOT NULL,
  role_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_permission_role_permission FOREIGN KEY (permission_id)
    REFERENCES permissions(id) ON DELETE CASCADE,
  CONSTRAINT fk_permission_role_role FOREIGN KEY (role_id)
    REFERENCES roles(id) ON DELETE CASCADE,
  UNIQUE KEY uk_permission_role (permission_id,role_id)
) ENGINE=InnoDB;

CREATE TABLE admin_profiles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL UNIQUE,
  employee_code VARCHAR(80) NULL UNIQUE,
  department VARCHAR(120) NULL,
  two_factor_enabled BOOLEAN NOT NULL DEFAULT FALSE,
  two_factor_secret_encrypted TEXT NULL,
  force_password_change BOOLEAN NOT NULL DEFAULT FALSE,
  last_password_change_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_admin_profiles_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notification_templates (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(120) NOT NULL,
  channel ENUM('sms','whatsapp','email','in_app') NOT NULL,
  language VARCHAR(10) NOT NULL DEFAULT 'en',
  subject VARCHAR(255) NULL,
  body TEXT NOT NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uk_notification_template (code,channel,language)
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id CHAR(36) PRIMARY KEY,
  type VARCHAR(191) NOT NULL,
  notifiable_type VARCHAR(191) NOT NULL,
  notifiable_id BIGINT UNSIGNED NOT NULL,
  data JSON NOT NULL,
  read_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  INDEX idx_notifications_notifiable (
    notifiable_type,notifiable_id,read_at
  )
) ENGINE=InnoDB;

CREATE TABLE notification_deliveries (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  template_id BIGINT UNSIGNED NULL,
  channel ENUM('sms','whatsapp','email','in_app') NOT NULL,
  recipient VARCHAR(191) NOT NULL,
  subject VARCHAR(255) NULL,
  body TEXT NOT NULL,
  status ENUM('queued','sent','failed','delivered','bounced') NOT NULL,
  provider VARCHAR(120) NULL,
  provider_reference VARCHAR(191) NULL,
  attempt_count TINYINT UNSIGNED NOT NULL DEFAULT 0,
  error_message TEXT NULL,
  sent_at TIMESTAMP NULL,
  delivered_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_notification_deliveries_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_notification_deliveries_template FOREIGN KEY (template_id)
    REFERENCES notification_templates(id) ON DELETE SET NULL,
  INDEX idx_notification_delivery_status (status,created_at)
) ENGINE=InnoDB;

CREATE TABLE support_tickets (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  ticket_number VARCHAR(40) NOT NULL UNIQUE,
  user_id BIGINT UNSIGNED NULL,
  order_id BIGINT UNSIGNED NULL,
  assigned_to BIGINT UNSIGNED NULL,
  subject VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  category VARCHAR(80) NOT NULL,
  priority ENUM('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
  status ENUM('open','in_progress','waiting','resolved','closed') NOT NULL,
  resolved_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_support_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_support_order FOREIGN KEY (order_id)
    REFERENCES orders(id) ON DELETE SET NULL,
  CONSTRAINT fk_support_assigned FOREIGN KEY (assigned_to)
    REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_support_status_priority (status,priority)
) ENGINE=InnoDB;

CREATE TABLE support_ticket_messages (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ticket_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  message TEXT NOT NULL,
  visibility ENUM('internal','customer') NOT NULL DEFAULT 'customer',
  attachment_path VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_ticket_messages_ticket FOREIGN KEY (ticket_id)
    REFERENCES support_tickets(id) ON DELETE CASCADE,
  CONSTRAINT fk_ticket_messages_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE customer_interactions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  order_id BIGINT UNSIGNED NULL,
  interaction_type ENUM('call','chat','email','whatsapp','system') NOT NULL,
  channel_reference VARCHAR(191) NULL,
  summary TEXT NOT NULL,
  performed_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_customer_interactions_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_customer_interactions_order FOREIGN KEY (order_id)
    REFERENCES orders(id) ON DELETE SET NULL,
  CONSTRAINT fk_customer_interactions_performer FOREIGN KEY (performed_by)
    REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  action VARCHAR(120) NOT NULL,
  entity_type VARCHAR(120) NULL,
  entity_id BIGINT UNSIGNED NULL,
  old_values JSON NULL,
  new_values JSON NULL,
  ip_address VARCHAR(45) NULL,
  user_agent TEXT NULL,
  request_id VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_audit_logs_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_audit_entity (entity_type,entity_id),
  INDEX idx_audit_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE settings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `key` VARCHAR(120) NOT NULL UNIQUE,
  `value` TEXT NULL,
  `type` ENUM('string','integer','boolean','json','decimal') NOT NULL DEFAULT 'string',
  is_public BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE feature_flags (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  is_enabled BOOLEAN NOT NULL DEFAULT FALSE,
  payload JSON NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE failed_jobs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  uuid CHAR(36) NOT NULL UNIQUE,
  connection TEXT NOT NULL,
  queue TEXT NOT NULL,
  payload LONGTEXT NOT NULL,
  exception LONGTEXT NOT NULL,
  failed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE jobs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  queue VARCHAR(191) NOT NULL,
  payload LONGTEXT NOT NULL,
  attempts TINYINT UNSIGNED NOT NULL,
  reserved_at INT UNSIGNED NULL,
  available_at INT UNSIGNED NOT NULL,
  created_at INT UNSIGNED NOT NULL,
  INDEX idx_jobs_queue (queue)
) ENGINE=InnoDB;

CREATE TABLE job_batches (
  id VARCHAR(191) PRIMARY KEY,
  name VARCHAR(191) NOT NULL,
  total_jobs INT NOT NULL,
  pending_jobs INT NOT NULL,
  failed_jobs INT NOT NULL,
  failed_job_ids LONGTEXT NOT NULL,
  options MEDIUMTEXT NULL,
  cancelled_at INT NULL,
  created_at INT NOT NULL,
  finished_at INT NULL
) ENGINE=InnoDB;

CREATE TABLE sessions (
  id VARCHAR(191) PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  ip_address VARCHAR(45) NULL,
  user_agent TEXT NULL,
  payload LONGTEXT NOT NULL,
  last_activity INT NOT NULL,
  INDEX idx_sessions_user (user_id),
  INDEX idx_sessions_activity (last_activity)
) ENGINE=InnoDB;

CREATE TABLE cache (
  `key` VARCHAR(191) PRIMARY KEY,
  `value` MEDIUMTEXT NOT NULL,
  expiration INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE cache_locks (
  `key` VARCHAR(191) PRIMARY KEY,
  owner VARCHAR(191) NOT NULL,
  expiration INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE analytics_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  event_name VARCHAR(120) NOT NULL,
  entity_type VARCHAR(120) NULL,
  entity_id BIGINT UNSIGNED NULL,
  properties JSON NULL,
  session_id VARCHAR(191) NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_analytics_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_analytics_event_created (event_name,created_at)
) ENGINE=InnoDB;

CREATE TABLE daily_report_snapshots (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  report_date DATE NOT NULL,
  city_id BIGINT UNSIGNED NULL,
  total_quotes INT UNSIGNED NOT NULL DEFAULT 0,
  converted_quotes INT UNSIGNED NOT NULL DEFAULT 0,
  total_orders INT UNSIGNED NOT NULL DEFAULT 0,
  completed_orders INT UNSIGNED NOT NULL DEFAULT 0,
  cancelled_orders INT UNSIGNED NOT NULL DEFAULT 0,
  total_payment DECIMAL(12,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_daily_report_city FOREIGN KEY (city_id)
    REFERENCES cities(id) ON DELETE SET NULL,
  UNIQUE KEY uk_daily_report (report_date,city_id)
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS=1;
