<?php
/**
 * Desktop megamenu markup (static categories, Hyvä-compatible HTML).
 */

$category_menu_list = bdus_category_menu_list();
$first_category_with_children = bdus_first_category_with_children_index();

$menu_children = static function (array $item): array {
    return $item['children'] ?? [];
};
?>
<div
    x-data="initMenuDesktop"
    x-bind="eventListeners"
    class="hidden lg:block menu-container z-9 navigation"
    @keydown.escape.window="closeCategories"
>
    <div class="menu-wrapper flex items-center gap-6 py-2">
        <div class="drop-menu shrink-0">
            <button
                type="button"
                class="shop-by-categories flex items-center gap-1.5 py-1 font-bold uppercase tracking-wide whitespace-nowrap"
                @click="toggleCategories"
                :aria-expanded="categoriesOpen"
                aria-controls="bb-categories-panel"
                aria-haspopup="true"
            >
                Shop By Categories
                <?php echo bdus_icon('chevron-down', 16, 16, 'arrow-down-ol'); ?>
            </button>

            <div
                id="bb-categories-panel"
                class="bb-categories-panel"
                x-show="categoriesOpen"
                x-transition
                x-cloak
                @click.outside="closeCategories"
            >
                <div class="bb-categories-panel-layout">
                    <nav class="bb-categories-nav-vertical" aria-label="Shop by category">
                        <ul>
                            <?php foreach ($category_menu_list as $category_entry) : ?>
                                <?php
                                $nav_index = (int) $category_entry['navIndex'];
                                $menu_item = $category_entry['item'];
                                $has_children = !empty($category_entry['children']);
                                ?>
                                <li
                                    class="ui-menu-item level0<?php echo $has_children ? ' parent' : ''; ?>"
                                    data-category-index="<?php echo esc_attr((string) $nav_index); ?>"
                                    @mouseenter="setActiveCategory(<?php echo $nav_index; ?>)"
                                    @focusin="setActiveCategory(<?php echo $nav_index; ?>)"
                                >
                                    <a
                                        href="<?php echo esc_url(bdus_store_url($menu_item['path'])); ?>"
                                        class="level-top"
                                        :class="{ 'is-active': activeCategory === <?php echo $nav_index; ?> }"
                                        title="<?php echo esc_attr($menu_item['name']); ?>"
                                        <?php if ($has_children) : ?>
                                            @click.prevent="setActiveCategory(<?php echo $nav_index; ?>)"
                                        <?php endif; ?>
                                    >
                                        <span><?php echo esc_html($menu_item['name']); ?></span>
                                        <?php if ($has_children) : ?>
                                            <?php echo bdus_icon('chevron-right', 18, 18, 'level-top-chevron'); ?>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>

                    <div class="bb-categories-megamenu">
                        <?php foreach ($category_menu_list as $category_entry) : ?>
                            <?php
                            $nav_index = (int) $category_entry['navIndex'];
                            $menu_item = $category_entry['item'];
                            $level1_items = $category_entry['children'];
                            if (empty($level1_items)) {
                                continue;
                            }
                            ?>
                            <div
                                class="bb-megamenu-panel level0 submenu"
                                data-category-index="<?php echo esc_attr((string) $nav_index); ?>"
                                x-show="categoriesOpen && activeCategory === <?php echo $nav_index; ?>"
                                x-transition
                            >
                                <div class="bb-megamenu-content">
                                    <p class="bb-megamenu-title">
                                        <a href="<?php echo esc_url(bdus_store_url($menu_item['path'])); ?>">
                                            <?php echo esc_html(sprintf('View all %s', $menu_item['name'])); ?>
                                        </a>
                                    </p>
                                    <ul class="bb-megamenu-columns mega-columns <?php echo esc_attr(bdus_category_column_class($level1_items)); ?>">
                                        <?php foreach ($level1_items as $level1_item) : ?>
                                            <?php $level2_items = $menu_children($level1_item); ?>
                                            <li class="bb-menu-level-1 ui-menu-item level1<?php echo !empty($level2_items) ? ' parent' : ''; ?>">
                                                <a
                                                    class="bb-menu-level-1-link"
                                                    href="<?php echo esc_url(bdus_store_url($level1_item['path'])); ?>"
                                                    title="<?php echo esc_attr($level1_item['name']); ?>"
                                                >
                                                    <span><?php echo esc_html($level1_item['name']); ?></span>
                                                </a>
                                                <?php if (!empty($level2_items)) : ?>
                                                    <ul class="bb-menu-level-2-list subchildmenu">
                                                        <?php foreach ($level2_items as $level2_item) : ?>
                                                            <?php $level3_items = $menu_children($level2_item); ?>
                                                            <li class="bb-menu-level-2 ui-menu-item level2<?php echo !empty($level3_items) ? ' parent' : ''; ?>">
                                                                <a
                                                                    class="bb-menu-level-2-link"
                                                                    href="<?php echo esc_url(bdus_store_url($level2_item['path'])); ?>"
                                                                    title="<?php echo esc_attr($level2_item['name']); ?>"
                                                                >
                                                                    <span><?php echo esc_html($level2_item['name']); ?></span>
                                                                </a>
                                                                <?php if (!empty($level3_items)) : ?>
                                                                    <ul class="bb-menu-level-3-list subchildmenu">
                                                                        <?php foreach ($level3_items as $level3_item) : ?>
                                                                            <li class="bb-menu-level-3 ui-menu-item level3">
                                                                                <a
                                                                                    class="bb-menu-level-3-link"
                                                                                    href="<?php echo esc_url(bdus_store_url($level3_item['path'])); ?>"
                                                                                    title="<?php echo esc_attr($level3_item['name']); ?>"
                                                                                >
                                                                                    <span><?php echo esc_html($level3_item['name']); ?></span>
                                                                                </a>
                                                                            </li>
                                                                        <?php endforeach; ?>
                                                                    </ul>
                                                                <?php endif; ?>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="custom-menu-block flex-1 min-w-0">
            <ul class="second-menu flex flex-wrap items-center text-sm">
                <?php foreach (bdus_header_quick_links() as $quick_link) : ?>
                    <?php
                    $href = bdus_link_href($quick_link);
                    $is_current = bdus_is_current_nav_link($quick_link['path']);
                    ?>
                    <li>
                        <a
                            href="<?php echo esc_url($href); ?>"
                            class="whitespace-nowrap<?php echo $is_current ? ' is-current' : ''; ?>"
                            <?php echo $is_current ? 'aria-current="page"' : ''; ?>
                        >
                            <?php echo esc_html($quick_link['label']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
