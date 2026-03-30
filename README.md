# Laravel Product & Cart Module

This project implements a robust Product and Cart module using Laravel, designed with clean architecture principles.

## Features
- **Products**: View product catalog with stock management.
- **Cart System**: Add items, update quantities, remove items. Session-based user identification.
- **Stock Validation**: Prevents adding or updating items beyond available stock.
- **Coupon System**: Apply flat or percentage discounts with maximum limits and minimum cart total restrictions.
- **Clean Architecture**: Utilizes the Service Pattern and Repository Pattern.

## Design Patterns Used
- **Repository Pattern**: Abstracts data access logic (`ProductRepository`, `CartRepository`, `CouponRepository`).
- **Service Pattern**: Encapsulates core business logic for carts and coupons (`CartService`, `CouponService`), keeping controllers slim.
- **Form Requests**: For comprehensive data validation.
- **API Resources**: To format and control API responses neatly.
- **Custom Exceptions**: Like `InsufficientStockException` and `InvalidCouponException` for structured error handling.

## Requirements
- PHP 8.2+
- Composer
- MySQL

## Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repo_url>
   cd ecommerce-cart-laravel
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Note: Update your `.env` file with proper database credentials.*

4. **Database Migration & Seeding**
   ```bash
   php artisan migrate:fresh --seed
   ```
   *This seeds the database with sample products and coupons (`FLAT500`, `SAVE10`, `FLAT100`).*

5. **Run the server**
   ```bash
   php artisan serve
   ```

## API Endpoints

### Products
- `GET /api/products` - List products (paginated)
- `GET /api/products/{id}` - Show product details

### Cart
- `GET /api/cart` - View cart and totals
- `POST /api/cart/items` - Add item to cart
  - Body: `{"product_id": 1, "quantity": 2}`
- `PUT /api/cart/items/{itemId}` - Update item quantity
  - Body: `{"quantity": 3}`
- `DELETE /api/cart/items/{itemId}` - Remove item
- `POST /api/cart/coupon` - Apply coupon
  - Body: `{"code": "FLAT500"}`
- `DELETE /api/cart/coupon` - Remove coupon

---
*Developed for Machine Test assessment.*
