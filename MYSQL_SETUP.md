# MySQL setup for top trades

Top trades on the long timeframes are stored in MySQL through `api-trades.php`. Credentials are not committed. Copy the example and fill it in on the server:

```bash
cp includes/secrets.example.php includes/secrets.php
```

Set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in `includes/secrets.php`, or export the same names as environment variables. Environment variables override the file.

Create the table once:

```
https://h8s.us/api-trades.php?action=init
```

A successful response is `{"success":true,"message":"Database initialized"}`.

Check it:

```
https://h8s.us/api-trades.php?action=stats
https://h8s.us/api-trades.php?action=load
```

If the connection fails, confirm the database user can log in from localhost and that `includes/secrets.php` is on the server. That file is gitignored, so a git deploy will not create it for you. `.htaccess` refuses to serve it over HTTP. PHP can still include it.

## Table `top_trades`

| Column | Type | Description |
| --- | --- | --- |
| id | INT | Auto-increment primary key |
| timeframe | VARCHAR(10) | `30d`, `24h`, `12h`, `8h`, `1h` |
| trade_type | ENUM | `buy` or `sell` |
| price | DECIMAL(20,2) | Trade price in USD |
| size | DECIMAL(20,8) | Trade size in BTC |
| usd_value | DECIMAL(20,2) | Total USD value |
| trade_time | BIGINT | JavaScript timestamp (ms) |
| last_update | BIGINT | Last save timestamp |
| created_at | TIMESTAMP | MySQL creation time |

Unique key: `(timeframe, trade_type, trade_time)`.
