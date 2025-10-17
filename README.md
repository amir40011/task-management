# Laravel Project Setup Guide

## Requirements
Make sure you have the following installed on your system:
- PHP >= 8.2
- Composer
- MySQL or any supported database
- Node.js & npm / yarn
- Git

---

## Installation Steps

### 1. Clone the Repository

git clone https://github.com/amir40011/task-management.git
cd your-project

### 2. Install Dependencies

composer install
npm install && npm run dev

### 3. Environment Setup

Copy the .env.example file to .env

cp .env.example .env


### 4. Generate Application Key

php artisan key:generate

### 5. Run Migrations & Seed Database

php artisan migrate

### 6. Start Local Development Server

composer run dev

Visit the application at: http://localhost:8000
