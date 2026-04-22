# TransAuct v2 — Premium Transportation Auction Platform

A full-featured, dark-themed PHP + MySQL auction platform for vehicles & freight.

---

## ⚡ Setup (XAMPP — 3 Steps)

**Step 1** — Copy folder  
Paste `transauct2/` into `C:\xampp\htdocs\`

**Step 2** — Import database  
Open `http://localhost/phpmyadmin` → Create DB named `transauct2` → Import `database.sql`

**Step 3** — Open browser  
Visit `http://localhost/`

---

## 🔐 Demo Accounts (password: `password`)

| Role   | Email                    | Access                          |
|--------|--------------------------|---------------------------------|
| Admin  | admin@transauct.com      | Full platform control           |
| Seller | seller@transauct.com     | List vehicles & freight         |
| Buyer  | buyer@transauct.com      | Bid, watchlist, pay             |

---

## ✨ Features

### Buyers
- Browse & search auctions (by type, location, sort)
- Place bids with real-time countdown timer
- Buy Now (instant purchase at fixed price)
- Watchlist (save favourite auctions ❤️)
- Submit payment after bid is accepted
- Notification bell for bid updates

### Sellers
- List vehicles or freight with category, location, duration
- Set starting price + optional Buy Now price
- Track all listings & bid counts
- Get notified when bids arrive

### Admin
- Approve / reject seller listings
- Feature/unfeature listings (⭐ badge)
- Accept / reject buyer bids
- Confirm payments with reference tracking
- Manage & verify users
- Dashboard with live stats

---

## 📁 File Structure

```
transauct2/
├── index.php           — Browse auctions (hero + search + grid)
├── auction.php         — Auction detail + live countdown + bid form
├── login.php           — Sign in (one-click demo buttons)
├── register.php        — Register as buyer or seller
├── post_auction.php    — Seller: list new item
├── my_listings.php     — Seller: manage own listings
├── my_bids.php         — Buyer: track bids + pay
├── watchlist.php       — Buyer: saved auctions
├── notifications.php   — All notifications
├── logout.php
├── database.sql        — Full schema + seed data
├── includes/
│   ├── db.php          — Config, helpers, session
│   ├── header.php      — Nav, styles (full CSS system)
│   └── footer.php
└── admin/
    ├── index.php       — Dashboard with stats
    ├── auctions.php    — Approve/reject/feature listings
    ├── bids.php        — Accept/reject bids
    ├── payments.php    — Confirm payments
    └── users.php       — Manage users
```

---

## 🔧 DB Config

Edit `includes/db.php`:
```php
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');        // blank for XAMPP default
define('DB_NAME','transauct2');
```

---

## 🚀 Deploy to Infinityfree

1. Export DB from phpMyAdmin → Save as `.sql`
2. Upload all files via FTP (FileZilla) to `/htdocs/`
3. Create MySQL DB in Infinityfree control panel
4. Import SQL via their phpMyAdmin
5. Update `includes/db.php` with their credentials
6. Update any absolute paths (`/`) to match your domain

---

## 🎨 Design System

- **Font**: Syne (headings) + DM Sans (body) + JetBrains Mono (numbers)
- **Theme**: Dark — `#080810` base with `#6c63ff` / `#ff6584` accent
- **Cards**: Glass-morphism surfaces with subtle borders
- **Animations**: fadeUp entrance, pulse for live indicators, countdown timer
