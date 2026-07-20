# Team5 Clinic — Appointment System

PHP clinic appointment system (XAMPP + MySQL).

## Team

| Role | GitHub | Branch | Owns |
|------|--------|--------|------|
| Lead | @tuymengly | `mengly-core` | `auth/`, `config/`, `middleware/`, `includes/`, `modules/dashboard/`, `sql.sql`, `index.php` |
| Member 2 | *(add username)* | `member2-name` | *(assign modules)* |
| Member 3 | *(add username)* | `member3-name` | *(assign modules)* |

Read **[TEAM.md](TEAM.md)** before you write any code.

## Folder structure

```text
Team5-Clinic/
├── api/                 # API endpoints
├── assets/              # CSS, JS
├── auth/                # Login, register, logout
├── config/              # Database config
├── includes/            # Header, sidebar, footer
├── middleware/          # Auth guard
├── modules/
│   ├── appointments/
│   ├── dashboard/
│   ├── departments/
│   ├── doctors/
│   └── patients/
├── index.php
├── sql.sql
├── README.md
└── TEAM.md
```

## Setup (each member)

1. Install XAMPP (Apache + MySQL).
2. Clone this repo into `htdocs`:

   ```bash
   git clone https://github.com/tuymengly/team5_clinic.git
   cd team5_clinic
   ```

3. Create your branch (once):

   ```bash
   git checkout main
   git pull origin main
   git checkout -b your-name-feature
   git push -u origin your-name-feature
   ```

4. Import database:
   - Open phpMyAdmin → Import → choose `sql.sql`

5. Check `config/db.php` (XAMPP default: user `root`, empty password).

6. Open: `http://localhost/team5_clinic/`

## Important rules

- Never push directly to `main`.
- Work only on **your branch**.
- Open a **Pull Request** when finished.
- Pull `main` before you start new work.
