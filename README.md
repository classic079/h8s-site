# h8s.us

A personal real-time desk for Bitcoin, headlines, weather, and a few things around the house. The dashboard is live at [h8s.us](https://h8s.us).

![BTC Stalker dashboard on h8s.us](docs/btc-stalker.png)

The screenshot is the deployed site, which is a step ahead of this snapshot (the live page says v13.55; the dashboard in this tree is v13.53). It is one dark (or light) page of Coinbase prices, a headline column, and a weather pill, plus smaller pages for news, a speed camera, and street traffic.

## Features

The main desk (`index.php`) is a single screen:

- **Bitcoin, eight timeframes.** 30 days down to 1 minute. Candles come from the Coinbase Exchange API. Live trades come in on the Coinbase WebSocket, with REST polling if the socket goes quiet.
- **Per-timeframe stats.** High and low, volume bars split into buys and sells, a buy/sell bias gauge, trades per minute, average and median size, and VWAP.
- **Top trades.** The largest buys and sells in each window. New ones flash. The longer windows (30d through 1h) are saved in MySQL through `api-trades.php` so they survive a refresh.
- **Other prices in the header.** ETH, XRP, and ADA from CoinGecko. Gold and WTI crude through a small PHP proxy (`api-proxy.php`) so those API keys stay on the server.
- **Weather.** Current temperature plus today and tomorrow, from OpenWeather, also via the proxy. The ZIP is a setting in the page.
- **Headlines.** A tall news column (world, markets, and crypto feeds) parsed by `api-rss.php`, with a word filter in Settings.
- **Light and dark themes**, remembered in the browser.

Other pages in the repo:

| Page | What it is |
| --- | --- |
| [h8s.us](https://h8s.us) | The desk above |
| `mobile.html` | A phone layout of the same idea |
| `news.html` | Headlines with a Bitcoin ticker |
| `christmas.html` | A two-chart holiday layout |
| `btc-charts.html` | Charts plus optional Home Assistant panels (energy, alerts, a camera) |
| `market-watch.html` | A few stock, crypto, and commodity quotes from Home Assistant |
| `speedcam.html` | Live speed-camera snapshot and today's top speeds |
| `traffic.html` | Street counts, hourly chart, and a sound meter |
| `migrate.php` | One-time Firebase to MySQL copy, if you still have the old database |

Home Assistant and the camera only work when you add the local config files below. They are not part of the public deploy.

## Tech stack

- **Browser:** HTML, CSS, and JavaScript. No framework. Charts are canvas and Chart.js on the extra pages.
- **Market data:** Coinbase Exchange WebSocket and REST. CoinGecko for the alt coins.
- **Server:** PHP on [Hostinger](https://www.hostinger.com), fronted by Cloudflare. `api-trades.php` stores top trades in MySQL. `api-proxy.php` and `api-rss.php` hide third-party keys and cache responses on disk.
- **Optional:** Home Assistant on the LAN for the house panels. A separate camera service for the speed and traffic pages. Firebase was the original store for top trades and is only referenced by the migration page.

## Run it locally

The desk is mostly static. Coinbase and CoinGecko work with no keys. Gold, oil, weather, saved trades, Home Assistant, and the camera need the config files.

```bash
cp includes/secrets.example.php includes/secrets.php
cp config.local.example.js config.local.js
cp speedcam-config.example.json speedcam-config.json
php -S localhost:8000
```

Open [http://localhost:8000/index.php](http://localhost:8000/index.php).

Edit the copies, not the examples. All three copies are gitignored.

`includes/secrets.php` returns an array. The same names work as environment variables, and the environment wins when a variable is set:

- `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` for top trades
- `TWELVE_API_KEY`, `OIL_API_KEY`, `WEATHER_API_KEY` for gold, oil, and weather
- `FIREBASE_DB_URL` for `migrate.php` only (the full `https://….firebaseio.com/topTrades.json` URL)

`config.local.js` sets `window.H8S_CONFIG` (`HA_URL`, `HA_TOKEN`, and the old Firebase web config). The browser downloads that file, so treat it as public to anyone who can open the page.

`speedcam-config.json` is `{ "apiUrl": "https://…" }`. `speedcam.html` and `traffic.html` use it when it is present. Otherwise they call `https://speedcam.h8s.us`.

Create the MySQL table once with `api-trades.php?action=init` after the database credentials are in place. `MYSQL_SETUP.md` has the table layout.

## Built by

John Horn ([@classic079](https://github.com/classic079)). This is a personal dashboard, built and rebuilt in this repo, and left up at [h8s.us](https://h8s.us).
