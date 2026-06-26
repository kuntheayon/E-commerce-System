UPDATE users SET password='$2y$10$QfUCgjYlN0rAs37DbB9QTuOzYjqzvxb/UvRUhtdxRiQw3mu4xKVN.' WHERE id IN (1,2);
SELECT id, name, email, LENGTH(password) as pwd_len FROM users;
