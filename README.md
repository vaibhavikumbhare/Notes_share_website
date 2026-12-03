# Student Notes Sharing System (Containerized + DevOps-Lite)

A PHP + MariaDB/MySQL web portal where students upload, browse, rate, and download study notes with an **Admin Approval** workflow—modernized from local XAMPP into a **systematic, containerized DevOps-Lite project** while keeping full XAMPP compatibility.

---

## Project Structure

```text
Project_dbms/
├── index.php, login.php, register.php, ...   # Web application pages (PHP)
├── health.php                                # JSON healthcheck endpoint (/health.php)
├── Config/db.php                             # Environment-aware DB connection (Docker + XAMPP)
├── Storage/notes/                            # Uploaded PDF study notes
├── sqlcode/code.txt                          # Original DBMS lab SQL queries & schema
│
├── devops/                                   # Organized DevOps-Lite suite
│   ├── docker/
│   │   ├── Dockerfile                        # PHP 8.2 + Apache image
│   │   ├── docker-compose.yml                # Multi-container YAML (app + db + phpmyadmin)
│   │   ├── .env.example                      # Environment variables template
│   │   ├── php.ini                           # 10MB upload limit & hardened PHP settings
│   │   ├── apache-security.conf              # Blocks Config/, devops/, sqlcode/, dir listings
│   │   └── entrypoint.sh                     # Syncs Linux symlinks & Storage permissions
│   ├── database/
│   │   └── init.sql                          # Auto-seeded schema + bcrypt demo accounts
│   ├── scripts/
│   │   ├── devops.ps1                        # One-command PowerShell DevOps CLI
│   │   └── smoke-test.ps1                    # Automated endpoint & security checks
│   ├── docs/
│   │   ├── ARCHITECTURE.md                   # Diagrams & DevOps-Lite presentation guide
│   │   └── REQUIREMENTS.md                   # Stack, PHP extensions & runtime prerequisites
│   └── Makefile                              # Make commands for Linux/macOS/WSL
│
├── .github/workflows/ci-cd.yml               # GitHub Actions CI/CD pipeline YAML
├── composer.json                             # PHP version & extension requirements
├── .dockerignore                             # Docker build exclusions
├── .gitattributes                            # Cross-platform line-ending rules
├── .gitignore                                # Git exclusions
└── README.md                                 # Project overview & quickstart
```

---

## Quick Start (Docker)

Run from the project root (`Project_dbms/`):

```powershell
# 1. Start app + MariaDB containers (auto-creates devops/docker/.env)
.\devops\scripts\devops.ps1 up

# 2. Verify health & security routes
.\devops\scripts\devops.ps1 test
```

Or run Docker Compose directly:

```bash
cp devops/docker/.env.example devops/docker/.env
docker compose -f devops/docker/docker-compose.yml up -d --build
```

**Access URLs:**
- **Student Notes Portal**: `http://localhost:8080`
- **Health Endpoint**: `http://localhost:8080/health.php`
- **phpMyAdmin (optional)**: run `.\devops\scripts\devops.ps1 up-tools` and open `http://localhost:8081`

---

## Demo Accounts (Pre-seeded by `devops/database/init.sql`)

| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@example.com` | `demo789` |
| **Student** | `amit@example.com` | `demo123` |
| **Student** | `priya@example.com` | `demo456` |

---

## Further Documentation
- [DevOps Architecture & Presentation Guide](devops/docs/ARCHITECTURE.md)
- [System & PHP Requirements](devops/docs/REQUIREMENTS.md)
- [GitHub Actions CI/CD Pipeline](.github/workflows/ci-cd.yml)
