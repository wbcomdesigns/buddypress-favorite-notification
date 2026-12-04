# What's New in 2.2.2

Version 2.2.2 fixes how grouped like notifications are cleared, finishes the "liked" wording in the admin screens, and makes the plugin install into the same folder everywhere. It is a safe update with no settings to change.

## Update notes

- **Requirements are unchanged:** BuddyPress 12.0 or later, PHP 8.1 or later, WordPress 6.5 or later.
- **One folder name everywhere.** The download now installs into the `bp-favorite-notification` folder, the same as WordPress.org. If a site ends up with a second copy in another folder (for example the older `buddypress-favorite-notification`), only one copy loads and the site keeps working. Delete the older copy from **Plugins** once the update is active.

## Grouped notifications clear together

When several members like your posts, the bell groups their notifications. Opening that group, or dismissing its real-time pop-up, now marks every notification in the group as read, so the bell count drops to match.

## Accessibility

With **No icon** on the **Display** tab, the liked-by count reads as text, for example "2 Likes". That text is now also the button's name, so voice-control users can say what they see to open the list.

## Wording and dates

- The admin screens now say "liked" everywhere, matching what members see.
- The last and next automatic cleanup times on the **Tools** tab, and the dates in the recent likes list, are shown in your site's timezone.

## For developers

The new filter `bpfn_display_timezone` sets the timezone the plugin's dates are shown in. See [Hooks reference](../developer-guide/hooks-reference.md).

## Retest after updating

1. Like two posts by the same member from two other accounts, then open the grouped notification as that member. The bell count drops by both.
2. On **Display**, choose **No icon** and check that the liked-by count reads as text.
3. Open **Tools** and check the cleanup times match your site clock.
