# Medac - Plataforma de Estética Avanzada con IA

Medac es una aplicación web de vanguardia diseñada para la gestión de clínicas de cirugía estética de élite, integrando inteligencia artificial nativa para mejorar la experiencia del paciente y la eficiencia administrativa.

## 🚀 Sobre la Aplicación

Esta aplicación combina un frontend altamente visual y moderno con un backend robusto para la gestión de recursos. Su propósito es servir como puente entre la tecnología médica de punta y los pacientes que buscan resultados excepcionales en Tijuana.

### Características Principales

-   **Backend Administrativo**: Panel de control profesional construido con **FilamentPHP v4** para la gestión de usuarios y agentes de IA.
-   **Gestión de Agentes de IA**: CRUD completo para configurar múltiples agentes, permitiendo definir nombres, modelos (Gemini 1.5 Pro/Flash) y prompts de sistema específicos.
-   **Evaluador de IA (Frontend)**: Herramienta interactiva en la landing page que utiliza lógica predictiva para recomendar procedimientos quirúrgicos basados en el perfil del usuario.
-   **Chatbot Inteligente**: Asistente virtual para resolver dudas frecuentes y guiar a los pacientes.
-   **Arquitectura de Enlaces**: Integración bidireccional perfecta entre la zona pública y el área de administración.

## 🛠️ Arquitectura Técnica

La plataforma sigue una arquitectura moderna basada en el ecosistema **Laravel 13**.

-   **Framework**: [Laravel 13.x](https://laravel.com) (Released 2026).
-   **PHP**: 8.4+ (Laravel Herd).
-   **Admin Panel**: [FilamentPHP v4](https://filamentphp.com).
-   **Base de Datos**: SQLite (almacenamiento local optimizado).
-   **IA SDK**: SDK Nativo de Laravel 13 (Provider-agnostic).
-   **Frontend**: Blade + TailwindCSS con diseño Neumórfico/Glassmorphism.
-   **IA Provider**: Configurado inicialmente para **Google Gemini**.

## 📁 Estructura del Proyecto

-   `app/Filament/Resources`: Definiciones de los recursos administrativos (Users, AiAgents).
-   `app/Models`: Modelos Eloquent para la persistencia de datos.
-   `resources/views/welcome.blade.php`: Landing page principal unificada.
-   `database/migrations`: Definición del esquema de la base de datos para agentes y usuarios.
-   `.env`: Configuración del SDK de IA y entorno global.

## ⚙️ Instalación y Configuración

1.  Clonar el repositorio.
2.  Ejecutar `composer install`.
3.  Configurar las variables de entorno en `.env`:
    ```env
    GEMINI_API_KEY=tu_api_key
    GEMINI_MODEL=gemini-1.5-flash
    ```
4.  Ejecutar migraciones: `php artisan migrate`.
5.  Iniciar el servidor: `php artisan serve`.

## 🔒 Seguridad y Acceso

El backend está protegido por el sistema de autenticación nativo de Filament.
-   **Ruta Admin**: `/admin`
-   **Default Admin**: `admin@admin.com` / `password`

---
&copy; 2026 Medac - Tecnología al servicio de la belleza.
