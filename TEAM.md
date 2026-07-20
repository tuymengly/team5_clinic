# Team Guide (read this first)

We are 3 people. Goal: work in parallel **without breaking each other**.

## 1. Who does what

### Lead (Mengly) — core system

You own shared files. Others must **ask before editing** these:

- `auth/`
- `config/`
- `middleware/`
- `includes/`
- `modules/dashboard/`
- `sql.sql`
- `index.php`

### Member A — example modules

- `modules/patients/`
- `modules/doctors/`

### Member B — example modules

- `modules/appointments/`
- `modules/departments/`
- `assets/` (CSS/JS only if needed)

> Lead can re-assign modules anytime. Update this file when roles change.

---

## 2. Daily workflow (copy-paste)

### Start work

```bash
git checkout main
git pull origin main
git checkout your-branch-name
git merge main
```

### While coding

```bash
git add .
git commit -m "Short clear message"
git push
```

### Finish a task

1. Push your branch.
2. On GitHub → **Pull requests** → **New pull request**.
3. Base: `main` ← Compare: `your-branch`.
4. Write what you did.
5. Wait for lead (or teammate) to review and merge.
6. After merge, everyone runs:

```bash
git checkout main
git pull origin main
```

---

## 3. Branch rules

| Branch | Who uses it | Purpose |
|--------|-------------|---------|
| `main` | Everyone (read/merge only) | Stable working code |
| `mengly-core` | Mengly | Core system |
| `member-branch` | Each member | Their feature only |

**Do not:**

- Push to `main` directly
- Work on someone else's branch
- Edit folders you do not own (unless lead says yes)
- Commit passwords or secrets

**Do:**

- Small commits with clear messages
- Pull `main` often
- Ask in group chat if unsure

---

## 4. Commit message examples

Good:

- `Add patient create form validation`
- `Fix login redirect after auth`
- `Update appointments list UI`

Bad:

- `update`
- `fix`
- `asdf`

---

## 5. If you get a conflict

1. Do **not** panic.
2. Message the lead.
3. Lead helps merge.

Usually conflicts happen when two people edit the same file. That is why we split folders.

---

## 6. Order of work (important)

Finish in this order when possible:

1. Database (`sql.sql`) + config
2. Auth + middleware
3. Layout (`includes/`)
4. Dashboard + index
5. Feature modules (patients, doctors, appointments...)

If auth/DB is not ready, feature modules will break.

---

## 7. How lead manages the team

Lead responsibilities:

1. Keep `main` clean and working.
2. Review Pull Requests before merge.
3. Assign clear tasks (one module / one folder).
4. Help members with Git when stuck.
5. After each merge, tell everyone: **pull main**.

Member responsibilities:

1. Work only on assigned folders.
2. Push every day (even small progress).
3. Open PR when a task is done.
4. Do not rewrite teammate files.

---

## 8. First day checklist (all 3)

- [ ] Accept GitHub invite
- [ ] Clone repo
- [ ] Create personal branch from `main`
- [ ] Import `sql.sql` in phpMyAdmin
- [ ] Open site on localhost
- [ ] Read this file fully
- [ ] Confirm your assigned folders in group chat
