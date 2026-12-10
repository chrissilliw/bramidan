<?php get_header(); ?>

<main class="container mx-auto py-20 px-6">
    <form action="<?php echo esc_attr(site_url() . '/wp-login.php?action=postpass'); ?>" method="POST" class="max-w-sm text-center mx-auto">
        <strong><?php echo esc_html(App\PluginSupports\Polylang::pll__('Vänligen ange lösenord för att komma åt innehållet på denna sida:')); ?></strong>

        <div class="pt-6 pb-2">
            <label for="post-password">
                <input name="post_password" id="post-password" type="password" size="20" maxlength="20" class="border border-black rounded-sm py-2 px-6 w-full text-center" placeholder="<?php echo esc_attr(App\PluginSupports\Polylang::pll__('Lösenord')); ?>" />
            </label>
        </div>
        <div class="flex justify-center">
            <input type="submit" name="Submit" value="<?php echo esc_attr(App\PluginSupports\Polylang::pll__('Ange lösenord')); ?>" class="text-green-900 py-2 px-4 border border-green-500 rounded-sm w-full bg-green-400 cursor-pointer hover:bg-green-500 transition-all" />
        </div>
    </form>
</main>

<?php get_footer(); ?>
