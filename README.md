# Laravel Task Portal

This application is built using **Laravel Framework 12.32.5**.

## Installation and Setup

Follow these steps to set up and run the application:

1. **Install dependencies**  
   Open the project terminal and run:  
   
   composer install
(Alternatively, you can use composer update.)

Run database migrations
php artisan migrate

Seed the database
php artisan db:seed

Create a symbolic link for storage
php artisan storage:link

Serve the application
You can start the development server on a custom port (e.g., 3210):
php artisan serve --port=3210


Additional Resources
Web Flow Reference Video:
storage\app\public\SR_Task_Portal.mp4

Postman API Collection JSON:
storage\app\public\task_portal.postman_collection.json
