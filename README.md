# BuddyPress Favorite Notification

Notify BuddyPress members when someone likes their activity or comment, with on-screen popups and email alerts.

## What it does

- Sends a BuddyPress notification to the author when their activity or comment is liked.
- Sends email alerts through BuddyPress Emails, with an unsubscribe link in every message.
- Shows realtime popups through the WordPress Heartbeat API, once the site owner turns them on.
- Shows who liked each activity to logged-in members, with a paged "View all" list.
- Gives the site owner a dashboard with totals and trending activities.
- Offers optional monthly cleanup of old read notifications.
- Lets members turn web notifications, popups and emails on or off.

## Who it is for

Site owners running a BuddyPress community who want members to come back when their posts are liked.

## Where to get it

- [Product page](https://wbcomdesigns.com/downloads/buddypress-favourite-notification/)
- [Free download on WordPress.org](https://wordpress.org/plugins/bp-favorite-notification/)

## Documentation

- [Documentation](https://docs.wbcomdesigns.com/bp-family/buddypress-favourite-notification/)
- [Release notes](https://wbcomdesigns.com/release-notes/buddypress-favourite-notification/)

## Requirements

- WordPress 6.5 or later
- PHP 8.1 or later
- BuddyPress 12.0 or later

## Installation

1. Install and activate BuddyPress.
2. Upload the plugin zip under Plugins > Add New > Upload Plugin, or install it from WordPress.org.
3. Activate it. The plugin folder is `bp-favorite-notification`.

## For developers

- Hook prefix: `bpfn_`
- Text domain: `buddypress-favorite-notification`
- Common hooks: `bpfn_notification_string`, `bpfn_email_tokens`, `bpfn_favorite_display_html`, `bpfn_favorites_modal_per_page`, `bpfn_display_timezone`
- [Hooks reference](https://docs.wbcomdesigns.com/bp-family/buddypress-favourite-notification/developer-guide/hooks-reference/)

## Support

Contact the [Wbcom Designs support team](https://wbcomdesigns.com/support/).

## License

GPLv2 or later.
