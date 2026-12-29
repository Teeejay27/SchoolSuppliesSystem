# User Guide

This guide explains how to use the School Supplies Management System by role.

## Logging In

1. Open the application URL.
2. Select **Login**.
3. Enter the email and password assigned to your account.
4. Select **Log in**.

After login, the system directs you to the dashboard for your account role.

## Administrator

Administrators manage products, users, and feedback.

### Product Management

1. Open **Products** from the navigation bar.
2. Select **Create** or **Add Product**.
3. Enter the product name, description, price, category, stock, and stock threshold.
4. Save the product.
5. Use the product edit or delete action to update or remove it.

### User Management

1. Open **Users**.
2. Create a user with a name, email, password, and role.
3. Use the edit action to update user details or role.
4. Use the delete action only when the account should no longer exist.

### Feedback

Open **View Feedback** to review submitted feedback and remove entries that are no longer needed.

## Staff

Staff members process customer orders and review inventory.

### Processing an Order

1. Open **Orders**.
2. Select an order to view its items and customer details.
3. Update the order status according to the processing stage.

### Inventory

Open **Inventory** to review products and identify items that need restocking.

## Customer

Customers browse products, manage a cart, place orders, and review order history.

### Placing an Order

1. Open **Products**.
2. Select a product to view details.
3. Add the desired quantity to the cart.
4. Open **Cart** and review quantities and totals.
5. Proceed through checkout.
6. Open **Orders** or **Order History** to review the order.

### Sending Feedback

1. Open **Feedback**.
2. Enter the feedback details.
3. Submit the form.

## Troubleshooting

### Login Fails

- Confirm the email and password.
- Confirm the account exists in the database.
- Run `php artisan db:seed` in a local development database if seeded accounts are missing.

### Database Connection Error

- Confirm MySQL is running.
- Confirm the database name and credentials in `.env`.
- Confirm the database exists.

### Blank Page or Missing Styles

```bash
php artisan optimize:clear
npm install
npm run build
php artisan serve
```

### Permission or Cache Error

On Windows, confirm the application directory is writable. In development, clear caches with:

```bash
php artisan optimize:clear
```
