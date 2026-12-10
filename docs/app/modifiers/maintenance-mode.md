# Maintenance Mode

Maintenance mode shows a maintenance page to visitors. It is off by default. You turn it on in the WordPress dashboard under **Tools > Maintenance**.

The feature uses two classes:

- `MaintenanceModeModifier` shows the maintenance page to visitors.
- `MaintenancePage` adds the Tools page and saves the settings.

## Who can open the Maintenance page

The Maintenance menu item shows only for these users:

- The Administrator `dev@pigment.se`. The check ignores letter case.
- An Administrator who was added to the editor list by `dev@pigment.se`.

Other users do not see the menu item. A direct link to the page shows an error.

## Card 1: Maintenance mode

This card turns maintenance mode on or off.

1. Turn the switch on or off.
2. Click **Save changes**.

The status label shows **Active** or **Off**. The label changes after you save. It does not change when you move the switch.

## Card 2: Maintenance editors

Only the Administrator `dev@pigment.se` sees this card.

The table lists the other Administrators. Each row has four columns:

1. A check mark and the username. The check mark shows for added users.
2. The name.
3. The email.
4. **Add** or **Remove**.

Added users appear first, in the order they were added. Users who are not added appear after them.

An added Administrator can open the Maintenance page and change maintenance mode. That user cannot add or remove other users. `dev@pigment.se` does not appear in the table, because that user already has access. Another `@pigment.se` address does not get access on its own.

## What visitors see

When maintenance mode is on:

- Logged-out visitors see the maintenance page with HTTP status 503.
- Logged-in users who cannot edit themes also see the maintenance page.
- Logged-in users who can edit themes see the normal site.

The WordPress dashboard stays available while maintenance mode is on. The check runs only on the public site.

## Stored options

| Option | Purpose |
| --- | --- |
| `pigment_maintenance_mode` | Stores `1` when maintenance mode is on and `0` when it is off. |
| `pigment_maintenance_users` | Stores the IDs of added Administrators. |

## Migration from ACF

Maintenance mode used to be a field on the **Site Settings** options page. On the first load, the theme copies the old value into `pigment_maintenance_mode`. The copy runs only when that option does not exist yet. The old ACF field is removed from the Site Settings field group.
