# LedgerPay

> Multi-product fintech super-app: wallet, virtual cards, virtual numbers.

`React Native (Expo)` · `PHP 8.3` · `MySQL`

---

## Overview

LedgerPay is built as a modular super-app. A public marketing site acquires users, a central web app hosts
a wallet and account settings, and every product — virtual cards, virtual numbers, social boost — plugs
into that shell without touching the core.

## Features

- Central wallet with transaction history
- Modular product registry so new services ship without redesign
- Virtual card and virtual number product surfaces
- KYC-aware onboarding flows

## Tech Stack

- React Native (Expo)
- PHP 8.3
- MySQL

## Project Structure

```
ledgerpay/
├── `website/` — marketing site and API
├── `mobile/` — Expo app
├── `brand/` — identity assets
├── `prd.md` — product requirements
```

## Getting Started

```bash
git clone https://github.com/codebyhweb/ledgerpay
```

```
see `prd.md` for scope, then `website/` for the API
```

## Configuration

Secrets are never committed. Copy `.env.example` to `.env` and supply your own values.



## License

MIT — see [LICENSE](LICENSE).

---

Built by [CodeByHWeb](https://github.com/codebyhweb).
