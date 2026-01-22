# Laravel Keystone

This project is a boilerplate for creating an API-only Laravel application, designed to help you quickly set up registration and login endpoints with secure Two-Factor Authentication (2FA) and token-based authentication out of the box.

## Features

- **API-Only Laravel Setup**: No web routes or frontend scaffolding; focused entirely on secure API endpoints.
- **User Registration**: Robust registration endpoints with validation and email flows.
- **User Login**: Secure login with password authentication, returning personal access tokens for authenticated sessions.
- **2FA (Two-Factor Authentication)**: Optional (but recommended) two-factor authentication using email or app-based OTPs for an added layer of security.
- **Token-Based Authentication**: Uses Laravel Sanctum/Passport for issuing and managing access tokens.
- **Modular Controllers**: Separation of concerns with dedicated controllers for registration and login requests.

## Getting Started

1. **Clone the repository**
    ```bash
    git clone https://github.com/your-username/laravel-keystone.git
    cd laravel-keystone
    ```

2. **Install dependencies**
    ```bash
    composer install
    ```

3. **Copy and configure your environment**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    Update database and mail settings in `.env` as needed.

4. **Run migrations**
    ```bash
    php artisan migrate
    ```

5. **Set up mail (for 2FA via email)**
   Configure your mail driver/settings in `.env` for proper delivery of OTP codes.

6. **Serve the application**
    ```bash
    php artisan serve
    ```

## API Endpoints

The main authentication endpoints are:
- `POST /api/register` — Register a new user.
- `POST /api/login` — Log in with credentials and receive a token.
- `POST /api/register-request` — Initiate registration flow (e.g., send 2FA/OTP).
- `POST /api/login-request` — Initiate login flow with 2FA.

Endpoints are defined in `routes/api.php` and are ready for extension.

## 2FA and Tokens

- Upon login or registration, users can be required to validate with an OTP.
- After successful authentication, a unique token is generated and returned, to be used in the `Authorization: Bearer <token>` header for all subsequent requests.

## Customization

- Change the default locale, fallback locale, or timezone as needed in `config/app.php`.
- Implement additional endpoints as required by your application.

---

This project is the ideal starting point for modern, secure, authentication-centric Laravel API backends. Fork and adapt as your requirements evolve!



