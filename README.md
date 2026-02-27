<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

# Installation du projet

composer create-project laravel/laravel car_management
[!IMPORTANT]
laravel new car_management
cd car_management

# Création des migrations

php artisan make:migration create_vehicules_table
php artisan make:migration create_techniciens_table
php artisan make:migration create_reparations_table
php artisan make:migration create_pieces_table

# Car Management

php artisan make:model Vehicule -mfcsr
php artisan make:model Technicien -mfcsr
php artisan make:model Reparation -mfcsr
php artisan make:model Piece -mfcsr

# Install the auth route

composer require laravel/ui
php artisan ui bootstrap --auth

# install & run npm dependances

npm install && npm run dev

# Install Sanctum

composer require laravel/sanctum

# Install Filament Admin Panel

composer require filament/filament
php artisan vendor:publish --tag=filament-config
php artisan vendor:publish --tag=filament-assets

# Remove filament package

composer remove filament/filament

# Create a Filament Admin User

php artisan make:filament-user

# Create a Filament Resource for the Model

php artisan make:filament-resource {Entity}

# Access the Filament Admin Panel

/admin
gregoiresaba15@gmail.com
87654321