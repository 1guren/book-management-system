ALTER USER 'bookuser'@'%'
IDENTIFIED BY 'your_actual_password';

GRANT ALL PRIVILEGES ON book_management.*
TO 'bookuser'@'%';

FLUSH PRIVILEGES;