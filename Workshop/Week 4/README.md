# Week 4 — Course management

This project continues the Week 2 Student Learning Resource Platform. Course cards now use the Course table through PDO. Add, edit and delete pages manage courses, with an optional uploaded image.

## Database setup

1. Open [phpMyAdmin](https://fullstack.bicnepal.edu.np/phpmyadmin/index.php?route=/sql&pos=0&db=np02cs4a250099&table=Course) and select the Course table.
2. Check Structure for CourseID, CourseName, Description and CourseImage. If CourseImage is missing, run course-image.sql in the SQL tab.
3. Copy config.php.example to config.php and enter your own username and password. The database name is set to np02cs4a250099 from the supplied link. Confirm it matches your account. Keep config.php private.
4. For local PHP, the example expects the workshop's database connection on 127.0.0.1:3307. The hosted PHP application uses localhost:3306. Follow your college's connection instructions for local access.

## Run and test

From the workshop folder, run php -S localhost:8000 and open http://localhost:8000. The temporary db-test.php page should display Connected when the database is available. Remove it after testing.

Check the course list, add a course with an image, edit it, and delete it through the confirmation page. Test an empty name and description as well. The forms retain entered text when validation fails.

## Hosting

Publish the workshop folder using your college's workshop hosting instructions. Ensure config.php is configured on the host and uploads/ is writable by PHP. The handout's student site address is https://fullstack-student.bicnepal.edu.np/~<username>/workshops/workshop/ . Use the actual folder name in the address if you publish under week4 instead.
