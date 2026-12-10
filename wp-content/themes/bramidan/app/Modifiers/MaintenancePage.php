<?php

namespace App\Modifiers;

/**
 * Adds a Maintenance page under Tools to toggle maintenance mode.
 *
 * The Administrator dev@pigment.se can open the page and
 * can add other Administrators. An added Administrator can change the mode
 * only. The state is stored in the `pigment_maintenance_mode` option.
 */
class MaintenancePage
{
    /**
     * Option name that stores the maintenance mode state.
     */
    const OPTION_NAME = 'pigment_maintenance_mode';

    /**
     * Option name that stores extra Administrator IDs.
     */
    const USERS_OPTION = 'pigment_maintenance_users';

    /**
     * Email address that can manage the Maintenance page.
     */
    const OWNER_EMAIL = 'dev@pigment.se';

    /**
     * Admin page slug under Tools.
     */
    const PAGE_SLUG = 'pigment-maintenance';

    /**
     * Action name used by admin-post.php to save the form.
     */
    const SAVE_ACTION = 'pigment_save_maintenance';

    /**
     * @var MaintenancePage|null The singleton instance of the MaintenancePage class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the MaintenancePage class.
     *
     * @return MaintenancePage The singleton instance.
     */
    protected static function instance(): MaintenancePage
    {
        return self::$instance ??= new static;
    }


    /**
     * Registers the admin menu, the save handler, and the one-time ACF migration.
     *
     * @return void
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var MaintenancePage $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        static::migrateFromAcf();

        add_action('admin_menu', [$instance, 'addMenuPage']);
        add_action('admin_post_' . self::SAVE_ACTION, [$instance, 'saveMaintenanceMode']);
    }


    /**
     * Checks if maintenance mode is active.
     *
     * @return bool True when maintenance mode is on.
     */
    public static function isActive(): bool
    {
        return (bool) get_option(self::OPTION_NAME, 0);
    }


    /**
     * Checks if the current user can open the Maintenance page.
     *
     * @return bool
     */
    public static function canAccessPage(): bool
    {
        $user = wp_get_current_user();

        if (!self::isAdministrator($user)) {
            return false;
        }

        if (self::hasOwnerEmail($user)) {
            return true;
        }

        return in_array((int) $user->ID, self::allowedUserIds(), true);
    }


    /**
     * Checks if the current user can add or remove Administrators.
     *
     * @return bool
     */
    public static function canManageUsers(): bool
    {
        $user = wp_get_current_user();

        return self::isAdministrator($user) && self::hasOwnerEmail($user);
    }


    /**
     * Copies the former ACF value into the option when the option does not exist.
     *
     * ACF stores Site Settings values in the `options_<name>` option. The raw
     * option is read here so the migration does not depend on ACF functions.
     *
     * @return void
     */
    private static function migrateFromAcf()
    {
        if (get_option(self::OPTION_NAME, null) !== null) {
            return;
        }

        $acf_value = get_option('options_active_maintenance_mode', 0);

        update_option(self::OPTION_NAME, $acf_value ? 1 : 0);
    }


    /**
     * Returns stored Administrator IDs that still have the Administrator role.
     *
     * @return int[]
     */
    private static function allowedUserIds(): array
    {
        $ids = get_option(self::USERS_OPTION, []);

        if (!is_array($ids)) {
            return [];
        }

        $allowed = [];

        foreach ($ids as $id) {
            $user = get_userdata((int) $id);

            if (self::isAdministrator($user)) {
                $allowed[] = (int) $user->ID;
            }
        }

        return array_values(array_unique($allowed));
    }


    /**
     * Checks if the user has the Administrator role.
     *
     * @param \WP_User|false $user User object.
     * @return bool
     */
    private static function isAdministrator($user): bool
    {
        return $user instanceof \WP_User
            && $user->exists()
            && in_array('administrator', (array) $user->roles, true);
    }


    /**
     * Checks if the user email is dev@pigment.se.
     *
     * @param \WP_User|false $user User object.
     * @return bool
     */
    private static function hasOwnerEmail($user): bool
    {
        if (!$user instanceof \WP_User) {
            return false;
        }

        return strtolower((string) $user->user_email) === self::OWNER_EMAIL;
    }


    /**
     * Adds the Maintenance submenu page under Tools.
     *
     * Users who cannot open the page do not see the menu item.
     *
     * @return void
     */
    public function addMenuPage()
    {
        add_submenu_page(
            'tools.php',
            __('Maintenance', 'pigment'),
            __('Maintenance', 'pigment'),
            'manage_options',
            self::PAGE_SLUG,
            [$this, 'renderPage']
        );

        if (!self::canAccessPage()) {
            remove_submenu_page('tools.php', self::PAGE_SLUG);
        }
    }


    /**
     * Renders the Maintenance page and its setting.
     *
     * @return void
     */
    public function renderPage()
    {
        if (!self::canAccessPage()) {
            wp_die(
                esc_html__('You do not have permission to open this page.', 'pigment'),
                '',
                ['response' => 403]
            );
        }

        $is_active = self::isActive();
        $error = isset($_GET['maintenance_error']) ? sanitize_key(wp_unslash($_GET['maintenance_error'])) : '';
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <?php if (isset($_GET['updated']) || isset($_GET['users_updated'])) : ?>
                <div class="notice notice-success is-dismissible">
                    <p><?php esc_html_e('Settings saved.', 'pigment'); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($error !== '') : ?>
                <div class="notice notice-error is-dismissible">
                    <p><?php echo esc_html(self::errorMessage($error)); ?></p>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="<?php echo esc_attr(self::SAVE_ACTION); ?>">
                <input type="hidden" name="pigment_task" value="mode">
                <?php wp_nonce_field(self::SAVE_ACTION); ?>

                <div class="card pigment-maintenance-card">
                    <div class="pigment-maintenance-card__header">
                        <h2 class="title"><?php esc_html_e('Maintenance mode', 'pigment'); ?></h2>
                        <span class="pigment-maintenance-card__status <?php echo $is_active ? 'is-active' : 'is-off'; ?>">
                            <?php echo $is_active ? esc_html__('Active', 'pigment') : esc_html__('Off', 'pigment'); ?>
                        </span>
                    </div>

                    <p class="description">
                        <?php esc_html_e('The dashboard stays available while maintenance mode is active.', 'pigment'); ?>
                    </p>

                    <label class="pigment-switch" for="pigment_active_maintenance_mode">
                        <input
                            type="checkbox"
                            class="pigment-switch__input"
                            id="pigment_active_maintenance_mode"
                            name="active_maintenance_mode"
                            value="1"
                            <?php checked($is_active); ?>
                        >
                        <span class="pigment-switch__track" aria-hidden="true"></span>
                        <span class="pigment-switch__label"><?php esc_html_e('Active maintenance mode', 'pigment'); ?></span>
                    </label>

                    <?php submit_button(__('Save changes', 'pigment')); ?>
                </div>
            </form>

            <?php if (self::canManageUsers()) : ?>
                <?php $this->renderUsersCard(); ?>
            <?php endif; ?>
        </div>
        <?php
    }


    /**
     * Renders the card that adds and removes Administrators.
     *
     * @return void
     */
    private function renderUsersCard()
    {
        $allowed_ids = self::allowedUserIds();
        $by_id = [];

        foreach ($this->administrators() as $user) {
            if (self::hasOwnerEmail($user)) {
                continue;
            }

            $by_id[(int) $user->ID] = $user;
        }

        $users = [];

        foreach ($allowed_ids as $user_id) {
            if (!isset($by_id[$user_id])) {
                continue;
            }

            $users[] = $by_id[$user_id];
            unset($by_id[$user_id]);
        }

        foreach ($by_id as $user) {
            $users[] = $user;
        }
        ?>
        <div class="card pigment-maintenance-card pigment-maintenance-card--editors">
            <h2 class="title"><?php esc_html_e('Maintenance editors', 'pigment'); ?></h2>
            <p class="description">
                <?php esc_html_e('Add an administrator. That user can turn maintenance mode on or off. That user cannot add or remove users.', 'pigment'); ?>
            </p>

            <?php if ($users === []) : ?>
                <p><?php esc_html_e('No other administrators are available.', 'pigment'); ?></p>
            <?php else : ?>
                <table class="widefat striped pigment-maintenance-table">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Username', 'pigment'); ?></th>
                            <th><?php esc_html_e('Name', 'pigment'); ?></th>
                            <th><?php esc_html_e('Email', 'pigment'); ?></th>
                            <th><?php esc_html_e('Action', 'pigment'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user) : ?>
                            <?php $is_added = in_array((int) $user->ID, $allowed_ids, true); ?>
                            <tr>
                                <td>
                                    <span class="pigment-maintenance-user">
                                        <span class="pigment-maintenance-check<?php echo $is_added ? ' is-added' : ''; ?>">
                                            <?php if ($is_added) : ?>
                                                <svg class="pigment-maintenance-check__icon" viewBox="0 0 18 18" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                                    <path fill="currentColor" d="M9 0a9 9 0 1 0 9 9 9 9 0 0 0-9-9zm4.49 6.924l-5.02 5.51a.983.983 0 0 1-1.442 0l-2.48-2.482a.983.983 0 0 1 .008-1.417 1.027 1.027 0 0 1 1.4.02L7.712 10.3l4.3-4.73a1.018 1.018 0 0 1 1.4-.075 1.006 1.006 0 0 1 .078 1.43z"></path>
                                                </svg>
                                                <span class="screen-reader-text"><?php esc_html_e('Added', 'pigment'); ?></span>
                                            <?php endif; ?>
                                        </span>
                                        <?php echo get_avatar($user->ID, 32); ?>
                                        <span><?php echo esc_html($user->user_login); ?></span>
                                    </span>
                                </td>
                                <td><?php echo esc_html($user->display_name); ?></td>
                                <td><?php echo esc_html($user->user_email); ?></td>
                                <td>
                                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                        <input type="hidden" name="action" value="<?php echo esc_attr(self::SAVE_ACTION); ?>">
                                        <input type="hidden" name="pigment_task" value="<?php echo esc_attr($is_added ? 'remove_user' : 'add_user'); ?>">
                                        <input type="hidden" name="user_id" value="<?php echo esc_attr((string) $user->ID); ?>">
                                        <?php wp_nonce_field(self::SAVE_ACTION); ?>
                                        <?php
                                        submit_button(
                                            $is_added ? __('Remove', 'pigment') : __('Add', 'pigment'),
                                            $is_added ? 'delete' : 'secondary',
                                            'submit',
                                            false
                                        );
                                        ?>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <?php
    }


    /**
     * Returns every Administrator, ordered by display name.
     *
     * @return \WP_User[]
     */
    private function administrators(): array
    {
        return get_users([
            'role' => 'administrator',
            'orderby' => 'display_name',
            'order' => 'ASC',
        ]);
    }


    /**
     * Returns a safe message for a known error code.
     *
     * @param string $code Error code from the redirect.
     * @return string
     */
    private static function errorMessage(string $code): string
    {
        $messages = [
            'invalid_user' => __('Select an administrator.', 'pigment'),
            'pigment_email' => __('That user already has access.', 'pigment'),
            'already_added' => __('That user is already on the list.', 'pigment'),
        ];

        return $messages[$code] ?? __('The user was not saved.', 'pigment');
    }


    /**
     * Saves the maintenance mode state or the editor list.
     *
     * @return void
     */
    public function saveMaintenanceMode()
    {
        check_admin_referer(self::SAVE_ACTION);

        if (!self::canAccessPage()) {
            wp_die(
                esc_html__('You do not have permission to change maintenance mode.', 'pigment'),
                '',
                ['response' => 403]
            );
        }

        $task = isset($_POST['pigment_task']) ? sanitize_key(wp_unslash($_POST['pigment_task'])) : 'mode';

        if ($task === 'add_user' || $task === 'remove_user') {
            $this->saveUsers($task);
        }

        update_option(self::OPTION_NAME, isset($_POST['active_maintenance_mode']) ? 1 : 0);

        $this->redirectToPage(['updated' => 1]);
    }


    /**
     * Adds or removes an Administrator. Only dev@pigment.se can do this.
     *
     * @param string $task add_user or remove_user.
     * @return void
     */
    private function saveUsers(string $task)
    {
        if (!self::canManageUsers()) {
            wp_die(
                esc_html__('You do not have permission to change maintenance users.', 'pigment'),
                '',
                ['response' => 403]
            );
        }

        $user_id = isset($_POST['user_id']) ? absint(wp_unslash($_POST['user_id'])) : 0;
        $user = get_userdata($user_id);

        if ($task === 'remove_user') {
            $ids = array_values(array_diff(self::allowedUserIds(), [$user_id]));
            update_option(self::USERS_OPTION, $ids);
            $this->redirectToPage(['users_updated' => 1]);
        }

        if (!self::isAdministrator($user)) {
            $this->redirectToPage(['maintenance_error' => 'invalid_user']);
        }

        if (self::hasOwnerEmail($user)) {
            $this->redirectToPage(['maintenance_error' => 'pigment_email']);
        }

        $ids = self::allowedUserIds();

        if (in_array($user_id, $ids, true)) {
            $this->redirectToPage(['maintenance_error' => 'already_added']);
        }

        $ids[] = $user_id;
        update_option(self::USERS_OPTION, $ids);
        $this->redirectToPage(['users_updated' => 1]);
    }


    /**
     * Sends the user back to the Maintenance page.
     *
     * @param array $args Query arguments.
     * @return void
     */
    private function redirectToPage(array $args)
    {
        wp_safe_redirect(add_query_arg(
            array_merge(['page' => self::PAGE_SLUG], $args),
            admin_url('tools.php')
        ));
        exit;
    }
}
