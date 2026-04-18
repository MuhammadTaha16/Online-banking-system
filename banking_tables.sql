-- USERS TABLE
CREATE TABLE online_bank.users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20),
    address VARCHAR(255),
    user_type ENUM('customer', 'admin') DEFAULT 'customer',
    account_status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    last_login DATETIME,
    is_email_verified BOOLEAN DEFAULT FALSE,
    is_phone_verified BOOLEAN DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ACCOUNTS TABLE
CREATE TABLE online_bank.accounts (
    account_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    account_number VARCHAR(30) NOT NULL UNIQUE,
    balance DECIMAL(15,2) DEFAULT 0,
    status ENUM('active', 'inactive', 'blocked') DEFAULT 'active',
    last_accessed DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_transaction_date DATETIME,
    FOREIGN KEY (user_id) REFERENCES online_bank.users(user_id)
);

-- BENEFICIARIES TABLE
CREATE TABLE beneficiaries (
    beneficiary_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    account_number VARCHAR(30) NOT NULL,
    bank_name VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES online_bank.users(user_id)
);

-- CARD APPLICATIONS TABLE
CREATE TABLE card_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(30) NOT NULL,
    card_type ENUM('debit', 'credit') NOT NULL,
    delivery_address VARCHAR(255) NOT NULL,
    status ENUM('pending', 'approved', 'denied') DEFAULT 'pending',
    applied_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES online_bank.users(user_id)
);

-- CHEQUE BOOK APPLICATIONS TABLE
CREATE TABLE cheque_book_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(30) NOT NULL,
    cheque_book_type ENUM('standard', 'premium') NOT NULL,
    delivery_method ENUM('branch', 'home') NOT NULL,
    status ENUM('pending', 'approved', 'denied') DEFAULT 'pending',
    applied_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES online_bank.users(user_id)
);

-- BILL PAYMENTS TABLE
CREATE TABLE bill_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    biller ENUM('electricity', 'water', 'internet', 'phone') NOT NULL,
    account_number VARCHAR(30) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    status ENUM('paid', 'failed') DEFAULT 'paid',
    paid_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES online_bank.users(user_id)
);

-- FUND TRANSFERS TABLE
CREATE TABLE fund_transfers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    beneficiary_account VARCHAR(30) NOT NULL,
    from_account VARCHAR(30) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    status ENUM('pending', 'success', 'failed') DEFAULT 'pending',
    transferred_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES online_bank.users(user_id)
);

-- WITHDRAWALS TABLE
CREATE TABLE withdrawals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(30) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    method ENUM('atm', 'branch', 'online') NOT NULL,
    status ENUM('pending', 'approved', 'denied') DEFAULT 'pending',
    requested_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES online_bank.users(user_id)
);

-- TRANSACTIONS TABLE
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    beneficiary VARCHAR(100),
    account_number VARCHAR(30),
    type ENUM('deposit', 'withdrawal', 'transfer', 'bill') NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    status ENUM('Completed', 'Failed', 'Pending', 'Success') DEFAULT 'Completed',
    FOREIGN KEY (user_id) REFERENCES online_bank.users(user_id)
);

-- LOGIN HISTORY TABLE
CREATE TABLE login_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    login_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    status ENUM('Success', 'Failed') NOT NULL
);

-- ACCOUNT LIMITS TABLE
CREATE TABLE account_limits (
    user_id INT PRIMARY KEY,
    daily_limit DECIMAL(15,2) DEFAULT 0,
    monthly_limit DECIMAL(15,2) DEFAULT 0,
    atm_limit DECIMAL(15,2) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES online_bank.users(user_id)
); 