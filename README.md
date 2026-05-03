# Work Order System

This is a simple Laravel project for managing production work orders.

The application is made for a small production system where users can create, view, edit and delete work orders. Each work order is connected to a machine.

## Features

- User registration
- User login
- Dashboard with simple statistics
- Machine overview
- Create work orders
- View work orders in a table
- Edit work orders
- Delete work orders
- Search work orders by product name
- Filter work orders by status
- Filter work orders by machine
- Logout

## Technologies

- Laravel
- PHP
- MySQL
- Laravel Breeze
- HTML
- CSS
- Composer
- Node.js / NPM

## Database Tables

The project uses three main tables:

1. users - stores registered users
2. machines - stores production machines
3. work_orders - stores production work orders

## Main Pages

- /register - user registration
- /login - user login
- /dashboard - dashboard
- /machines - machine list
- /work-orders - work order list
- /work-orders/create - create new work order
- /work-orders/{id}/edit - edit work order

## How to Run the Project

1. Clone the repository:

git clone https://github.com/your-username/work-order-system.git

2. Enter the project folder:

cd work-order-system

3. Install PHP packages:

composer install

4. Install NPM packages:

npm install

5. Build frontend files:

npm run build

6. Create .env file:

copy .env.example .env

7. Generate application key:

php artisan key:generate

8. Set database in .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=work_order_system
DB_USERNAME=root
DB_PASSWORD=

9. Run migrations:

php artisan migrate

10. Insert test machines:

php artisan db:seed --class=MachineSeeder

11. Start the project:

php artisan serve

12. Open in browser:

http://127.0.0.1:8000

## Test Machines

The project includes these test machines:

- CNC Machine 1
- KUKA Robot 1
- Assembly Line 1

## Author

Petar Mlakić
