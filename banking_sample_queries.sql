-- USERS TABLE EXAMPLES
INSERT INTO online_bank.users (full_name, email, password_hash, phone_number, user_type, created_at)
VALUES ('John Doe', 'john@example.com', '$2y$10$hash...', '03001234567', 'customer', NOW());

SELECT * FROM online_bank.users WHERE email = 'john@example.com';

UPDATE online_bank.users SET full_name = 'John D.', phone_number = '03007654321' WHERE user_id = 1;

DELETE FROM online_bank.users WHERE user_id = 1;

-- ACCOUNTS TABLE EXAMPLES
INSERT INTO online_bank.accounts (user_id, account_number, balance, status, last_accessed)
VALUES (1, '1234567890', 10000.00, 'active', NOW());

SELECT * FROM online_bank.accounts WHERE user_id = 1;

UPDATE online_bank.accounts SET balance = balance - 5000 WHERE account_number = '1234567890';

-- BENEFICIARIES TABLE EXAMPLES
INSERT INTO online_bank.beneficiaries (user_id, name, account_number, bank_name, phone_number)
VALUES (1, 'Jane Smith', '9876543210', 'Other Bank', '03001112222');

SELECT * FROM online_bank.beneficiaries WHERE user_id = 1;

-- CARD APPLICATIONS TABLE EXAMPLES
INSERT INTO online_bank.card_applications (user_id, full_name, account_number, card_type, delivery_address, status, applied_at)
VALUES (1, 'John Doe', '1234567890', 'debit', '123 Main St', 'pending', NOW());

UPDATE online_bank.card_applications SET status = 'approved' WHERE id = 1;

-- CHEQUE BOOK APPLICATIONS TABLE EXAMPLES
INSERT INTO online_bank.cheque_book_applications (user_id, full_name, account_number, cheque_book_type, delivery_method, status, applied_at)
VALUES (1, 'John Doe', '1234567890', 'standard', 'home', 'pending', NOW());

UPDATE online_bank.cheque_book_applications SET status = 'denied' WHERE id = 1;

-- BILL PAYMENTS TABLE EXAMPLES
INSERT INTO online_bank.bill_payments (user_id, biller, account_number, amount, status, paid_at)
VALUES (1, 'electricity', '1234567890', 2500.00, 'paid', NOW());

SELECT * FROM online_bank.bill_payments WHERE user_id = 1;

-- FUND TRANSFERS TABLE EXAMPLES
INSERT INTO online_bank.fund_transfers (user_id, beneficiary_account, from_account, amount, status, transferred_at)
VALUES (1, '9876543210', '1234567890', 5000.00, 'pending', NOW());

UPDATE online_bank.fund_transfers SET status = 'success' WHERE id = 1;

-- WITHDRAWALS TABLE EXAMPLES
INSERT INTO online_bank.withdrawals (user_id, full_name, account_number, amount, method, status, requested_at)
VALUES (1, 'John Doe', '1234567890', 2000.00, 'atm', 'pending', NOW());

UPDATE online_bank.withdrawals SET status = 'approved' WHERE id = 1;

-- TRANSACTIONS TABLE EXAMPLES
INSERT INTO online_bank.transactions (user_id, date, beneficiary, account_number, type, amount, status)
VALUES (1, NOW(), 'Jane Smith', '9876543210', 'transfer', 5000.00, 'Completed');

SELECT * FROM online_bank.transactions WHERE user_id = 1 ORDER BY date DESC;

-- LOGIN HISTORY TABLE EXAMPLES
INSERT INTO online_bank.login_history (username, login_time, ip_address, status)
VALUES ('john@example.com', NOW(), '192.168.1.10', 'Success');

SELECT * FROM online_bank.login_history ORDER BY login_time DESC;

-- ACCOUNT LIMITS TABLE EXAMPLES
INSERT INTO online_bank.account_limits (user_id, daily_limit, monthly_limit, atm_limit)
VALUES (1, 50000, 200000, 20000)
ON DUPLICATE KEY UPDATE daily_limit=VALUES(daily_limit), monthly_limit=VALUES(monthly_limit), atm_limit=VALUES(atm_limit);

SELECT * FROM online_bank.account_limits WHERE user_id = 1; 