# LiveChat Support System

A real-time embeddable live chat support system built with Laravel, Reverb, and Echo.
Similar to Intercom or Crisp — visitors chat with support agents in real time.

---

## What This System Does

- Visitors open a chat widget on any website and send messages
- Messages are automatically routed to the correct department (Billing, Technical, Sales, General)
- Support agents receive messages in real time without page refresh
- Agents reply instantly — visitors see replies without refreshing
- Admin manages agents and monitors all conversations

---

## Requirements

Before you start, make sure your computer has these installed:

| Tool | Version | Download |
|------|---------|----------|
| PHP | 8.2 or higher | https://www.php.net/downloads |
| Composer | Latest | https://getcomposer.org |
| Node.js | 18 or higher | https://nodejs.org |
| MySQL | 8.0 or higher | https://www.mysql.com/downloads |
| Git | Latest | https://git-scm.com |

To check if you have them, open Terminal (Mac/Linux) or Command Prompt (Windows) and run:

```bash
php --version
composer --version
node --version
mysql --version
git --version
```

---

## Step 1 — Clone The Project

```bash
git clone https://github.com/yourrepo/livechat.git
cd livechat
```

---

## Step 2 — Install PHP Dependencies

```bash
composer install
```

This downloads all Laravel packages. May take 2-3 minutes.

---

## Step 3 — Install JavaScript Dependencies

```bash
npm install
```

---

## Step 4 — Create Environment File

```bash
cp .env.example .env
```

Then open the `.env` file in any text editor and update these values:

```env
APP_NAME=LiveChat
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=livechat
DB_USERNAME=root
DB_PASSWORD=your_mysql_password_here
```

Leave everything else as default for now.

---

## Step 5 — Generate App Key

```bash
php artisan key:generate
```

---

## Step 6 — Create The Database

Open MySQL and create a new database:

```sql
CREATE DATABASE livechat;
```

Or use phpMyAdmin:
1. Open phpMyAdmin in browser
2. Click "New" on the left sidebar
3. Type `livechat` as the database name
4. Click "Create"

---

## Step 7 — Run Migrations and Seeders

This creates all the tables and adds default data:

```bash
php artisan migrate --seed
```

This will create:
- All database tables
- 4 departments (Billing, Technical, Sales, General)
- 1 admin account (see login details below)

---

## Step 8 — Build Frontend Assets

```bash
npm run build
```

---

## Step 9 — Start The System

You need **4 terminal windows** open at the same time.

Open 4 separate terminal windows and run one command in each:

**Terminal 1 — Laravel Server:**
```bash
php artisan serve
```

**Terminal 2 — WebSocket Server (Reverb):**
```bash
php artisan reverb:start
```

**Terminal 3 — Queue Worker:**
```bash
php artisan queue:work
```

**Terminal 4 — Frontend Assets (development only):**
```bash
npm run dev
```

---

## Step 10 — Open The System

Once all 4 terminals are running, open your browser:

| Page | URL |
|------|-----|
| Admin Login | http://127.0.0.1:8000/login |
| Admin Dashboard | http://127.0.0.1:8000/admin/dashboard |
| Agent Dashboard | http://127.0.0.1:8000/agent/dashboard |
| Chat Widget Test | http://127.0.0.1:8000/test.html |

---

## Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@test.com | password |

> **Important:** Change this password immediately after first login.

---

## How To Create Agent Accounts

1. Login as admin at http://127.0.0.1:8000/login
2. Go to **Agents** in the sidebar
3. Click **Create Agent**
4. Fill in name, email, password
5. Select which department(s) the agent handles
6. Click **Save**

The agent can then login at http://127.0.0.1:8000/login with their credentials.

---

## How To Test The Chat Widget

1. Make sure all 4 terminals are running
2. Open http://127.0.0.1:8000/test.html in one browser tab
3. Open http://127.0.0.1:8000/login in another tab and login as an agent
4. In the test page, click **"Chat with us"** bubble
5. Select a department
6. Type a message and send
7. The agent dashboard will show the message in real time

---

## How To Embed The Widget On Any Website

Add this single line before the `</body>` tag of any website:

```html
<script src="http://127.0.0.1:8000/widget.js"></script>
```

For production, replace `127.0.0.1:8000` with your actual domain:

```html
<script src="https://yourchatdomain.com/widget.js"></script>
```

---

## Departments

The system comes with 4 departments pre-configured:

| Department | Handles | Keywords |
|------------|---------|----------|
| Billing & Payments | Invoices, refunds, charges | bill, payment, refund, invoice |
| Technical Support | Bugs, errors, broken features | bug, error, broken, issue |
| Sales | Pricing, demos, purchases | price, demo, buy, purchase |
| General | Everything else | help, question, support |

Messages are **automatically routed** to the correct department based on keywords in the visitor's first message.

---

## Troubleshooting

### "Real-time messages not working"
Make sure all 4 terminals are running. The most common cause is Terminal 2 (Reverb) not running.

### "500 Internal Server Error"
Run:
```bash
php artisan config:clear
php artisan cache:clear
```

### "Database connection refused"
Check your `.env` file — make sure `DB_USERNAME` and `DB_PASSWORD` match your MySQL setup.

### "Page not found (404)"
Make sure Terminal 1 (`php artisan serve`) is running.

### "npm: command not found"
Install Node.js from https://nodejs.org and try again.

### "composer: command not found"
Install Composer from https://getcomposer.org and try again.

---

## Project Structure

```
livechat/
├── app/
│   ├── Events/
│   │   ├── MessageSent.php          ← fires when message is sent
│   │   └── AgentStatusChanged.php   ← fires when agent goes online/offline
│   ├── Models/
│   │   ├── Guest.php                ← anonymous visitors
│   │   ├── Conversation.php         ← chat sessions
│   │   ├── Message.php              ← individual messages
│   │   └── Department.php           ← billing, technical, sales, general
│   ├── Services/
│   │   └── MessageRouter.php        ← auto-detects department from message
│   └── Http/Controllers/
│       ├── Api/                     ← visitor-facing API endpoints
│       ├── Admin/                   ← admin dashboard controllers
│       └── Agent/                   ← agent dashboard controllers
├── public/
│   ├── widget.js                    ← embeddable chat widget
│   └── test.html                    ← widget test page
├── resources/views/
│   ├── admin/                       ← admin dashboard pages
│   └── agent/                       ← agent dashboard pages
└── routes/
    ├── api.php                      ← visitor API routes
    ├── web.php                      ← admin + agent web routes
    └── channels.php                 ← WebSocket channel authorization
```

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 11 (PHP) |
| WebSocket Server | Laravel Reverb |
| Frontend (widget) | Vanilla JavaScript |
| Frontend (dashboard) | Blade + Alpine.js + Tailwind CSS |
| Database | MySQL |
— Queue | Laravel Queues + Database driver |
| Real-time | Laravel Echo + Pusher JS |

---

## Need Help?

Contact the developer or open an issue on the repository.

Email: admin@test.com
password: password
