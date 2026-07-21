How to Run the Website:

1. Database Setup:
   - Open SQL Server Management Studio (SSMS).
   - Open the "DBproject.sql" file and execute it. This will safely drop the old database, create the new "ivor_pain_hospital" database, create all tables with proper constraints, and insert all the valid dummy data that meets the rubric requirements.
   
2. Web Server Setup:
   - Ensure you are running a local PHP server (like XAMPP or WAMP).
   - Important: Since you are using SQL Server, make sure your PHP installation has the "pdo_sqlsrv" drivers enabled in your php.ini file.
   - Place all the PHP files (index.php, db.php, patient_record.php, ward_record.php, consultant_record.php, reports.php) and style.css in your web server's root folder (e.g., C:\xampp\htdocs\hospital).

3. Database Connection Configuration:
   - Open "db.php" in a text editor.
   - Modify the `$serverName`, `$uid` (Username), and `$pwd` (Password) variables to match your local SQL Server connection credentials.
   - Note: If you are using Windows Authentication locally, you can usually leave `$uid` and `$pwd` empty. Your server name might be "localhost" or "localhost\SQLEXPRESS" depending on your SSMS setup.

4. Running the Site:
   - Start your Apache server from the XAMPP/WAMP control panel.
   - Open your web browser and navigate to http://localhost/hospital/index.php (adjust the URL based on the folder name you chose).
   - Use the navigation bar at the top to interact with the forms and view the reports.
