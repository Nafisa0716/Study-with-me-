# Group Study Platform (Laravel 12, PHP 8.2)

A modular, real-time group study website with teams, matching, invitations, sessions, chat, collaborative whiteboard, flashcards, quizzes, playlist, Pomodoro, shared notes, tips, and rankings.

## Requirements
- PHP 8.2 (XAMPP) with OpenSSL and PDO
- SQLite (bundled) or MySQL
- Pusher account (for broadcasting) – or set driver to `log` for local testing

## Setup
1) Copy env and generate key
```bash
copy .env.example .env
C:\xampp\php\php.exe artisan key:generate
```

2) Configure database (SQLite default works). Ensure `database/database.sqlite` exists (already in repo).

3) Broadcasting (recommended): set in `.env`
```
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-key
PUSHER_APP_SECRET=your-secret
PUSHER_APP_CLUSTER=your-cluster
APP_URL=http://localhost:8000
```

4) Migrate and seed
```bash
C:\xampp\php\php.exe artisan migrate --force
C:\xampp\php\php.exe artisan db:seed --force
C:\xampp\php\php.exe artisan storage:link
```

5) Serve
```bash
C:\xampp\php\php.exe artisan serve
```
Open `http://localhost:8000`

## Features
- Auth (register/login/reset/logout)
- Teams, availability, preferred courses, matching, invitations (auto session on accept), sessions (≤10 members)
- Real-time chat (themes), collaborative whiteboard (pen/eraser/rectangle/text/undo, history reload), playlist (HTML5), notes (links/text/uploads), Pomodoro with cat 🎉
- Flashcards and quizzes with scoring; points, leaderboard, and dashboard chart
- Playful theme and responsive UI (Blade + Livewire components)

## Tips
- Real-time uses CDN Echo/Pusher; npm build is optional
- To test real-time, open two browsers/logins in the same session

## License
MIT

