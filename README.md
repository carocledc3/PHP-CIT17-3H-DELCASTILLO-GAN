# Student Management System


## Project Information
*CIT17-3H Final Project*

### Group Members

- Del Castillo CRC (Index, Create, Add)
- Gan HLG (Edit, Delete, Styling)

### Technologies Used

- PHP/MySQL for Database Connection
- Bootstrap for Design

## Instructions for Use

### 1. Placing the Repository's Files Correctly

1. Clone the repository
```bash
git clone https://github.com/carocledc3/PHP-CRUD-CIT17-3H-DELCASTILLO-GAN.git php-sms
```
2. Copy the resulting folder `php-sms` into your local XAMPP files directory:
   - Windows: `C:\xampp\htdocs`
   - Mac: `/Applications/XAMPP/htdocs`
   - Linux: `/opt/lampp/htdocs`

### 2. Database Installation Instructions

1. Install XAMPP/LAMPP.
2. Start all three servers (Apache, MySQL, FTPD)
    - In case the Apache web server doesn't start, try configuring it to use a port other than port `80` (e.g. port `84`) 
3. Copy the entire contents of `database.sql` 
4. Navigate to `http://localhost:[your_port_number]/phpmyadmin` on your browser
5. Navigate to the `SQL` tab
6. Paste the entire contents of `database.sql` in the input field and press `Go` to run the query
7. Done!

### 3. Running the Application

1. Make sure all three XAMPP servers are running
2. Navigate to `http://localhost:[your_port_number]/php-sms/` in a browser
3. Done!