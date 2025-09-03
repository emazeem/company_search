## How to Install and Run This Project
Follow these steps to set up and run this Laravel project on your local machine:

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL  database

### Installation Steps

1. Clone the repository:
   git clone https://github.com/your-username/company_search.git
   cd company_search

2. **Install Composer dependencies:
   composer install

3. Copy the example environment file and configure:
   cp .env.example .env
   Edit `.env` and set your database using database named as (companies_house_sg,companies_house_mx) and other database environment variables as required in config/database.php file.

4. Generate the application key:
   php artisan key:generate

5. Run database migrations:
   php artisan migrate

6. Start the local development server:
   php artisan serve
   The application will be available at http://localhost:8000.
