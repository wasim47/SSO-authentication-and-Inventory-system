# Multi-Login SSO + Inventory Management System

## **Project Overview**

This repository contains two main tasks:

1. **Task 1: Multi-Login System (SSO)**  
   - Allows a user to log in once via an **Auth Server** and automatically access **Ecommerce** and **Foodpanda** apps without re-entering credentials.

2. **Task 2: Inventory Management System**  
   - Tracks **products**, **sales**, **expenses**, and generates **date-wise financial reports** with total sales, total expenses, and net profit.

## **Technologies Used**

- PHP 8+ / Laravel 12.0  
- MySQL Database  
- Bootstrap 5.3.0 (Frontend UI)  
- Composer / Artisan CLI  

## **Task 1: Multi-Login SSO**

### **Architecture**

|-- Auth Service - Central Authentication System
|--Both App - Handles Registration & Login via SSO
|-- Provides SSO APIs for Login and Registration
|
[Ecommerce App] 
|-- Registration and Login via SSO
|-- Products/Orders

[Foodpanda App]
|-- Registration and Login via SSO
|-- Restaurants/Locations


### **Database Design**

- `zavisoft_sso`: Laravel Common Tables, Users table  
- `zavisoft_ecommerce`: Laravel Common Tables, Products, Orders  
- `zavisoft_foodpanda`: Laravel Common Tables, Restaurants, Locations  
- `zavisoft_inventory`: Laravel Common Tables, Products, Sale, Sale Item, Expense , Journal Entries, Journal Lines 

### **Flow**

1. User registers via **Auth Server** → stored in `auth_db`.  
2. User logs in → Auth API returns a token.  
3. Token stored in session in Ecommerce / Foodpanda app.  
4. All actions (create product/order) use **auth_user_id** from token.  

### **Routes Example (Ecommerce and Food Panda)**

```php
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

 -- After Login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

```
Features

- Registration & login via central Auth Server
- SSO token-based authentication
- Dashboard with logout

Access:
/ → View Regisgration Page
/register → Regisgration via SSO 
/ → View Login Page
/login → Login via SSO 
/dashboard → View Dashbaord


### **Task 2: Inventory Management System**

### **Database Design** 
- `zavisoft_inventory`: Laravel Common Tables, Products, Sale, Sale Item, Expense , Journal Entries, Journal Lines 

Routes:
```php
    Route::prefix('product')->controller(ProductController::class)->group(function() {
        Route::get('/index', 'index')->name('product.index');
        Route::get('/create', 'create')->name('product.create');
        Route::post('/store', 'store')->name('product.store');
    });

    // Sales
    Route::prefix('sale')->controller(SaleController::class)->group(function() {
        Route::get('/create', 'create')->name('sale.create');
        Route::post('/store', 'store')->name('sale.store');
    });

    // Expenses
    Route::prefix('expense')->controller(ExpenseController::class)->group(function() {
        Route::get('/create', 'create')->name('expense.create');
        Route::post('/store', 'store')->name('expense.store');
    });

    // Financial Report
    Route::prefix('report')->controller(FinancialReportController::class)->group(function() {
        Route::get('/financial', 'index')->name('financial.report');
    });
```

Features

- Product Entry
- Product Sale
- Expense Entry
- Financial Report Generate with Date filter


Access:
/product/index → View Products
/product/create → Add Products
/sale/create → Create Sale
/expense/create → Add Expense
/report/financial → Financial Report





### ** Setup Instructions **

git clone <repo-url>
cd project
composer install
cp .env.example .env
php artisan migrate
php artisan serve

Add below line in .env file for ecommerce and foodpanda app

## AUTH_SERVER_URL=http://127.0.0.1:8000/api

SSO must login first with http://127.0.0.1:8000 url 

Login / Registratoin for ecommerce and foodpanda app via SSO
