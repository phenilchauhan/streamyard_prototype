# StreamYard Prototype

## Features
- Multi-camera live streaming (basic local demo)
- Upload and play videos
- Pre-recorded stream scheduling
- Basic host/guest interface

## Requirements
- PHP >= 8.1
- Laravel >= 10
- MySQL
- Node.js & npm
- Composer

## Setup
1. Clone the repo:
```bash
git clone <repo_url>
cd streamyard_prototype
```

2. Install dependencies:
```bash
composer install
npm install
npm run dev
```

3. Configure `.env` with your database and run migrations:
```bash
php artisan migrate
php artisan storage:link
```

4. Run server:
```bash
php artisan serve
```

5. Visit: `http://127.0.0.1:8000`

## Notes
- WebRTC multi-user signaling not fully implemented (requires WebSocket server)
- Pre-recorded video streaming supported via uploaded MP4 files
