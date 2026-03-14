# Setup

1. Clone the project.

2. Copy `.env.example` to `.env`.

3. Run:
   composer install

4. Create database: `employee_dealer`

5. Run:
   php artisan migrate

6. Start server:
   php artisan serve

7. Open:
   http://127.0.0.1:8000/

---

# Usage

1. Register as **Dealer** or **Employee**.

2. **Employee** can update profile, see dealers list, and update dealer address.

3. **Dealer** can update profile and must fill address on first login.
