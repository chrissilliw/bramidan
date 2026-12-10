<?php

/**
 * Desktop Menu.
 */

use App\ThemeHelper;

$menu_locations = get_nav_menu_locations();
$menu_items = [];
if (isset($menu_locations['primary_menu'])) {
    $menu_items = ThemeHelper::getMenuArray($menu_locations['primary_menu']);
}
?>
<?php if (!empty($menu_items)) : ?>
    <ul class="hidden lg:flex flex-wrap flex-1 px-6">
        <?php foreach ($menu_items as $item) :
            $item_classes = ThemeHelper::getMenuItemClassArray($item, true, true);
            $item->classes = $item_classes;
        ?>
            <li class="<?php echo esc_attr(implode(' ', $item_classes)); ?> mx-3 xl:mx-4 py-1 group/menu-item relative">
                <a href="<?php echo esc_url($item->url); ?>" <?php echo ThemeHelper::getMenuItemAttributes($item); ?> class="font-semibold text-anthracite hover:text-accent-text group-[.current-menu-item]/menu-item:text-accent-text"><?php echo esc_html($item->title); ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
