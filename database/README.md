# Database

## Schema

Apply the schema once:

```bash
mysql -u root -p < database/migrations/001_schema.sql
```

Or from MySQL client:

```sql
source /path/to/proyecto_Luna/database/migrations/001_schema.sql
```

## Seed admin (run once)

Create the initial admin user. **Do not commit `.env` with real credentials.**

From project root:

```bash
php database/seeds/01_admin.php admin@example.com "YourSecurePassword"
```

Or set in `.env` (and run without args):

```
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=YourSecurePassword
```

Then:

```bash
php database/seeds/01_admin.php
```

Password must be at least 8 characters. The script uses Argon2id (PHP 8.2).
