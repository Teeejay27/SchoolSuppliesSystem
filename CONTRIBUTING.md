# Contributing

## Development Process

1. Create a branch from `main`:

   ```bash
   git switch -c feature/short-description
   ```

2. Make focused changes and add or update tests.

3. Run checks before committing:

   ```bash
   php artisan test
   npm run build
   ```

4. Commit changes using a clear message:

   ```bash
   git add .
   git commit -m "Add short-description"
   ```

5. Push the branch and open a pull request:

   ```bash
   git push -u origin feature/short-description
   ```

## Pull Requests

Include:

- A summary of the change
- Testing performed
- Screenshots for user-interface changes
- Any migration or configuration requirements

Do not include `.env`, credentials, secrets, `vendor/`, or `node_modules/`.
