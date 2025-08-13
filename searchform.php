<?php
/**
 * Template for displaying search forms
 *
 * @package schooletics-v2
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div class="flex">
        <input type="search" 
               class="search-field flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
               placeholder="<?php echo esc_attr_x('Search...', 'placeholder', 'schooletics-v2'); ?>" 
               value="<?php echo get_search_query(); ?>" 
               name="s" />
        <button type="submit" 
                class="search-submit bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-r-lg font-semibold transition-colors">
            <i class="fas fa-search"></i>
            <span class="sr-only"><?php echo _x('Search', 'submit button', 'schooletics-v2'); ?></span>
        </button>
    </div>
</form>