# Architecture

## Stack and why
- **PHP 8 + PDO, no framework:** runs on XAMPP, small enough to explain line by line, prepared statements everywhere.
- **MySQL/MariaDB:** transactions and single-statement atomic updates are what stop code reuse.
- **Plain HTML/CSS:** no build step. Pages are server-rendered, forms use CSRF tokens, output is escaped with `h()`.

## Data model
```mermaid
erDiagram
  users ||--o{ attempts : makes
  users ||--o{ claims : places
  users ||--o{ codes : redeems
  products ||--o{ codes : "printed for"
  rewards ||--o{ claims : "claimed as"
  users { int id PK  string email  string role  int points  bool is_blocked }
  products { int id PK  string name  int points }
  codes { int id PK  string batch  string code_hash UK  string code_hint  string status  int redeemed_by FK }
  attempts { int id PK  int user_id FK  string ip  bool success  string reason }
  rewards { int id PK  string title  int cost  int stock  bool active }
  claims { int id PK  int user_id FK  int reward_id FK  int cost  string status }
```

## Redeem flow
```mermaid
flowchart TD
  A[Customer submits code] --> B{Blocked or rate limited?}
  B -- yes --> X[Refuse and log]
  B -- no --> C{Format and check character valid?}
  C -- no --> X
  C -- yes --> D[HMAC hash the code]
  D --> E["UPDATE codes SET redeemed WHERE hash AND status = unused"]
  E -- "1 row changed" --> F[Add product points, log success]
  E -- "0 rows" --> G[Look up why: not found, used or cancelled] --> X
```

## Key decisions
1. Reuse is blocked by the database, not by PHP checks, so parallel requests cannot both win.
2. Points and stock are guarded inside the `UPDATE` (`points>=cost`, `stock>0`), so they cannot go negative.
3. The owner area is a separate folder guarded by `require_login('owner')`.
