# 🚀 Breeze + Spatie RBAC Authentication & Authorization (Laravel)  


<strong>Authentication & authorization system built with Laravel, featuring role-based access control (RBAC), social login, and clean architecture using Laravel Breeze and Spatie Permission.</strong>  


<hr/>

This project demonstrates modern Laravel best practices, including:  
- Complete authentication flow
- Role & permission management
- Middleware-based route protection
- Modular and maintainable architecture

Perfect for real-world and enterprise-grade applications.

<hr/>  

## 📌 Features
#### 🔹🔐 Authentication (Laravel Breeze + Customize UI)  
- Login  
- Register  
- Forgot Password  
- Reset Password  
- Email Verification  
- Resend Verification Email  
- Profile Management  
- Fully customized Breeze UI  

#### 🔹🔑 Social Login  
- Login with Google
- Auto user creation
- Secure OAuth flow


#### 🔹🛡 Authorization (RBAC)
- Role-based access control using Spatie package
- Permission grouping
- Middleware-protected routes

#### 🔹🧑‍💼 Admin Panel
- Custom Admin Dashboard
- User Management (CRUD)
- Role Management (CRUD)
- Permission Management (CRUD)
- Permission Group Management (CRUD)
- Profile Management
- Logout  

<hr/>

## 🧰 Tech Stack
- Laravel 12
- Laravel Breeze (Authentication scaffolding)
- Spatie Laravel Permission (RBAC)
- Google OAuth (Social Login)
- Mailtrap SMTP (Email Testing)
- Blade + Bootstrap + CSS
- MySQL

## Demos  

<img src="public/git_images/d1.png" style="width:100%; height:300px;" />
<img src="public/git_images/d2.png" style="width:100%; height:300px;" />
<img src="public/git_images/d3.png" style="width:100%; height:300px;" />
<img src="public/git_images/d4.png" style="width:100%; height:300px;" />
<img src="public/git_images/d5.png" style="width:100%; height:300px;" />
<img src="public/git_images/d6.png" style="width:100%; height:300px;" />
<img src="public/git_images/d7.png" style="width:100%; height:300px;" />
<img src="public/git_images/d8.png" style="width:100%; height:300px;" />
<img src="public/git_images/d9.png" style="width:100%; height:300px;" />
<img src="public/git_images/d10.png" style="width:100%; height:300px;" />  

<hr/>

## ⚙️ Installation

- Clone Repository git clone  
https://github.com/moinulwebdev/laravel-rbac-auth.git  
- Place project in htdocs (XAMPP) or server root  
- Open project on code editor (vs code)
- Start Apache & MySQL (XAMPP)
- Database Setup
Create a new database, name will be <strong>breeze_spatie</strong>  
Then import <strong>breeze_spatie.sql</strong> file into localhost (XAMPP).  

### .env  (setup)
```
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your_email@example.com"
MAIL_FROM_NAME="${APP_NAME}"  
```  

```
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_CLIENT_REDIRECT="${APP_URL}/auth/google/callback"
```
### Install Dependencies  
- composer install

### Run Project     
- php artisan serve (On code editor project directory Terminal)  

<hr/>  

```
Email : superadmin@gmail.com
Password : 12345678
```  
<hr/>

👨‍💻 Author

Md. Moinul Islam  
GitHub : https://github.com/moinulwebdev
