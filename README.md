# VideoHub

YouTube-inspired video sharing starter built with PHP 8.3, TiDB (MySQL), Cloudinary, and Render.

## Features in this starter
- Responsive dark video feed and watch page
- User registration/login with password hashing and CSRF tokens
- Automatic creator channel creation
- Cloudinary video upload
- Video search and creator studio
- TiDB schema for users, channels, videos, likes, comments, subscriptions
- Docker/Apache deployment on Render and database health endpoint

This is an initial deployable foundation, not a complete production-scale YouTube replacement. Likes/comments/subscriptions tables are provisioned but their interactive UI/API, email verification, password recovery, moderation, notifications, playlists, Shorts, analytics, and monetization still require implementation. Add rate limiting, upload quotas, moderation, backups, and security review before public launch.

## Setup
1. Create TiDB database `videohub` and run `database/schema.sql`.
2. Set the environment variables in `.env.example` in Render.
3. Add Cloudinary cloud name, API key, and API secret.
4. Create a Render Docker Web Service from this repository.
5. Check `/health.php` after deployment.

Never commit your real database or Cloudinary credentials.
