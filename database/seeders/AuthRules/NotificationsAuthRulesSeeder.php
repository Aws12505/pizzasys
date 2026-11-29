<?php

namespace Database\Seeders\AuthRules;

/**
 * NotificationsPizza: announcements and the signed-in user's own notifications.
 * Announcements carry no store, so the admin routes are global checks.
 */
class NotificationsAuthRulesSeeder extends AuthRuleSeeder
{
    protected function service(): string
    {
        return 'Notifications';
    }

    protected function rules(): array
    {
        return [
            // ── Announcements: admin ─────────────────────────────────────────
            // Unified calendar feed: announcements are for everyone, like the visible feed.
            ['GET', '/announcements/calendar/feed', 'none'],
            ['GET', '/announcements', 'none', ['manage announcements']],
            ['POST', '/announcements', 'none', ['manage announcements']],
            ['GET', '/announcements/*', 'none', ['manage announcements']],
            ['PUT', '/announcements/*', 'none', ['manage announcements']],
            ['DELETE', '/announcements/*', 'none', ['manage announcements']],

            // ── Announcements: the caller's own feed ─────────────────────────
            // GET /announcements/* (admin show) also matches these two paths, so
            // they sit at priority 0 to be checked first.
            ['GET', '/announcements/visible', 'none', [], 'priority' => 0],
            ['GET', '/announcements/unseen', 'none', [], 'priority' => 0],
            ['POST', '/announcements/mark-seen', 'none'],

            // ── Announcements: media, likes and comments (NotificationsPizza 2026-11-20) ──
            // Media (an uploaded image or GIF, the Giphy picker, a chunked video) is
            // shared by an announcement and by a comment, so any signed-in user may
            // upload it. Likes and comments are everyone's; the service checks that a
            // comment is deleted only by whoever wrote it.
            ['POST', '/announcements/media/image', 'none'],
            ['GET', '/announcements/media/gifs/trending', 'none'],
            ['GET', '/announcements/media/gifs/search', 'none'],
            ['POST', '/announcements/media/video/uploads', 'none'],
            ['POST', '/announcements/media/video/uploads/*/chunks/*', 'none'],
            ['DELETE', '/announcements/media/video/uploads/*', 'none'],
            ['POST', '/announcements/*/like', 'none'],
            ['GET', '/announcements/*/comments', 'none'],
            ['POST', '/announcements/*/comments', 'none'],
            ['DELETE', '/announcements/announcement/comments/*', 'none'],
            ['POST', '/announcements/announcement/comments/*/like', 'none'],

            // ── Notifications: filtered to the caller ────────────────────────
            ['GET', '/notifications', 'none'],
            ['GET', '/notifications/unread', 'none'],
            ['POST', '/notifications/read-all', 'none'],
            ['POST', '/notifications/*/read', 'none'],
            ['GET', '/broadcasting/auth', 'none'],
            ['POST', '/broadcasting/auth', 'none'],
        ];
    }
}
