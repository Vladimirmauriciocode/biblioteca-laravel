# 📚 Sistema de Gestión de Biblioteca

Sistema web desarrollado en Laravel para la gestión completa de una biblioteca.

---

## 🚀 Descripción

Aplicación que permite administrar libros, préstamos, reservas y usuarios con control de roles (admin y usuario).

Este sistema fue desarrollado como proyecto profesional para portafolio.

---

## ⚙️ Funcionalidades

### 📚 Libros
- Crear, editar y eliminar libros
- Control de stock
- Relación con categorías

### 📂 Categorías
- Gestión completa de categorías

### 📖 Préstamos
- Registro de préstamos
- Devolución de libros
- Control de disponibilidad

### 📌 Reservas
- Reservar libros sin stock
- Gestión de estado

### 👤 Usuarios
- Registro e inicio de sesión
- Roles (admin / usuario)

### 📊 Dashboard
- Total de libros
- Préstamos activos
- Usuarios registrados
- Libros sin stock

### 📄 Reportes
- Generación de PDF de préstamos

### 📜 Historial
- Historial de préstamos y reservas por usuario

---

## 🛠️ Tecnologías

- Laravel 12
- PHP 8
- MySQL
- Bootstrap

---

## ⚙️ Instalación

1. Clonar repositorio

git clone https://github.com/Vladimirmauriciocode/sistema-biblioteca-laravel.git

2. Instalar dependencias

composer install

3. Configurar entorno

cp .env.example .env  
php artisan key:generate  

4. Configurar base de datos

5. Ejecutar migraciones

php artisan migrate

6. Ejecutar servidor

php artisan serve

---

## 👤 Credenciales de prueba

Admin:
email: juan2@gmail.com 
password: 12345678  

Usuario:
email: user@test.com  
password: 12345678  

---

## 📌 Autor

Desarrollado por Vladimir Arce como proyecto de portafolio para primer empleo en desarrollo de software.