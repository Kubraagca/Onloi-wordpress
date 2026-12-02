<?php
/**
 * Template Name: Custom Single Post
 * Description: Özel tekil yazı sayfası
 */

get_header(); ?>

<style>
:root {
    --primary-green: #79be20;
    --primary-purple: #24135f;
    --bg-white: #ffffff;
    --text-dark: #333333;
    --text-gray: #666666;
    --light-gray: #f8f9fa;
}

.custom-single-post {
    background: var(--bg-white);
    padding: 60px 0;
}

.post-main-wrapper {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 50px;
    align-items: start;
}

.post-container {
    width: 100%;
}

.post-header {
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 3px solid var(--primary-green);
}

.wp-block-image img {
    border-radius: 15px;
}

.post-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary-purple);
    margin-bottom: 20px;
    line-height: 1.3;
}

.post-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    align-items: center;
    font-size: 0.95rem;
    color: var(--text-gray);
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.meta-item svg {
    width: 18px;
    height: 18px;
    fill: var(--primary-green);
}

.post-categories {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}

.category-badge {
    background: linear-gradient(135deg, var(--primary-green), var(--primary-purple));
    color: white;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
    text-decoration: none;
    transition: transform 0.3s ease;
}

.category-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(121, 190, 32, 0.3);
}

.post-featured-image {
    margin-bottom: 40px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(36, 19, 95, 0.15);
}

.post-featured-image img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.5s ease;
}

.post-featured-image:hover img {
    transform: scale(1.05);
}

.post-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: var(--text-dark);
    margin-bottom: 50px;
}

.post-content p {
    margin-bottom: 1.5rem;
}

.post-content h2 {
    color: var(--primary-purple);
    font-size: 1.8rem;
    margin-top: 2.5rem;
    margin-bottom: 1rem;
    padding-left: 15px;
    border-left: 4px solid var(--primary-green);
}

.post-content h3 {
    color: var(--primary-purple);
    font-size: 1.4rem;
    margin-top: 2rem;
    margin-bottom: 0.8rem;
}

.post-content a {
    color: var(--primary-green);
    text-decoration: none;
    border-bottom: 2px solid transparent;
    transition: border-color 0.3s ease;
}

.post-content a:hover {
    border-bottom-color: var(--primary-green);
}

.post-content blockquote {
    background: var(--light-gray);
    border-left: 5px solid var(--primary-green);
    padding: 20px 30px;
    margin: 30px 0;
    font-style: italic;
    color: var(--text-gray);
}

.post-content ul, .post-content ol {
    margin: 20px 0;
    padding-left: 30px;
}

.post-content li {
    margin-bottom: 10px;
}

.post-tags {
    background: var(--light-gray);
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 40px;
}

.post-tags h3 {
    color: var(--primary-purple);
    font-size: 1.1rem;
    margin-bottom: 15px;
}

.tags-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.tag-link {
    background: white;
    color: var(--primary-purple);
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 0.9rem;
    text-decoration: none;
    border: 2px solid var(--primary-green);
    transition: all 0.3s ease;
}

.tag-link:hover {
    background: var(--primary-green);
    color: white;
    transform: translateY(-2px);
}

.post-navigation {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 50px;
    padding-top: 40px;
    border-top: 2px solid var(--light-gray);
}

.nav-link {
    padding: 20px;
    background: var(--light-gray);
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.nav-link:hover {
    border-color: var(--primary-green);
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(121, 190, 32, 0.2);
}

.nav-link.prev {
    text-align: left;
}

.nav-link.next {
    text-align: right;
}

.nav-label {
    color: var(--primary-green);
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    display: block;
    margin-bottom: 8px;
}

.nav-title {
    color: var(--primary-purple);
    font-weight: 600;
    font-size: 1rem;
}

/* Sidebar Styles */
.post-sidebar {
    position: sticky;
    top: 100px;
}

.sidebar-widget {
    background: white;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(36, 19, 95, 0.08);
    border: 1px solid #f0f0f0;
}

.widget-title {
    color: var(--primary-purple);
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 3px solid var(--primary-green);
    display: flex;
    align-items: center;
    gap: 10px;
}

.widget-title-icon {
    width: 24px;
    height: 24px;
    background: var(--primary-green);
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.9rem;
}

.sidebar-post-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-post-item {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f0f0f0;
}

.sidebar-post-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.sidebar-post-link {
    display: flex;
    gap: 15px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.sidebar-post-link:hover {
    transform: translateX(5px);
}

.sidebar-post-thumbnail {
    flex-shrink: 0;
    width: 80px;
    height: 80px;
    border-radius: 8px;
    overflow: hidden;
}

.sidebar-post-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.sidebar-post-link:hover .sidebar-post-thumbnail img {
    transform: scale(1.1);
}

.sidebar-post-info {
    flex: 1;
}

.sidebar-post-title {
    color: var(--primary-purple);
    font-size: 0.95rem;
    font-weight: 600;
    line-height: 1.4;
    margin-bottom: 8px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.sidebar-post-link:hover .sidebar-post-title {
    color: var(--primary-green);
}

.sidebar-post-date {
    color: var(--text-gray);
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

.sidebar-post-date svg {
    width: 14px;
    height: 14px;
    fill: var(--primary-green);
}

.sidebar-category-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-category-item {
    margin-bottom: 12px;
}

.sidebar-category-item:last-child {
    margin-bottom: 0;
}

.sidebar-category-link {
    display: block;
    padding: 12px 15px;
    background: var(--light-gray);
    border-radius: 8px;
    text-decoration: none;
    color: var(--primary-purple);
    font-weight: 500;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.sidebar-category-link:hover {
    background: var(--primary-green);
    color: white;
    border-left-color: var(--primary-purple);
    transform: translateX(5px);
}

.sidebar-category-count {
    float: right;
    background: white;
    color: var(--primary-green);
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
}

.sidebar-category-link:hover .sidebar-category-count {
    background: var(--primary-purple);
    color: white;
}

@media (max-width: 1200px) {
    .post-main-wrapper {
        grid-template-columns: 1fr 300px;
        gap: 30px;
    }
}

@media (max-width: 992px) {
    .post-main-wrapper {
        grid-template-columns: 1fr;
    }
    
    .post-sidebar {
        position: static;
        margin-top: 50px;
    }
    
    .sidebar-widget {
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
}

@media (max-width: 768px) {
    .post-title {
        font-size: 1.8rem;
    }
    
    .post-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .post-navigation {
        grid-template-columns: 1fr;
    }
    
    .nav-link.next {
        text-align: left;
    }
}

@media (max-width: 480px) {
    .custom-single-post {
        padding: 30px 0;
    }
    
    .post-title {
        font-size: 1.5rem;
    }
    
    .post-content {
        font-size: 1rem;
    }
    
    .sidebar-post-thumbnail {
        width: 60px;
        height: 60px;
    }
    
    .sidebar-post-title {
        font-size: 0.85rem;
    }
}
</style>

<article class="custom-single-post">
    <?php while (have_posts()) : the_post(); ?>
        <div class="post-main-wrapper">
            
            <!-- Main Content -->
            <div class="post-container">
                
                <!-- Post Header -->
                <header class="post-header">
                    <?php if (has_category()) : ?>
                        <div class="post-categories">
                            <?php 
                            $categories = get_the_category();
                            foreach ($categories as $category) {
                                echo '<a href="' . get_category_link($category->term_id) . '" class="category-badge">' . $category->name . '</a>';
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                    
                    <h1 class="post-title"><?php the_title(); ?></h1>
                    
                    <div class="post-meta">
                        <span class="meta-item">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0 96 57.3 96 128s57.3 128 128 128zm-45.7 48C79.8 304 0 383.8 0 482.3 0 498.7 13.3 512 29.7 512h388.6c16.4 0 29.7-13.3 29.7-29.7 0-98.5-79.8-178.3-178.3-178.3h-91.4z"/>
                            </svg>
                            <?php the_author_posts_link(); ?>
                        </span>
                        <span class="meta-item">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <path d="M128 0c17.7 0 32 14.3 32 32v32h128V32c0-17.7 14.3-32 32-32s32 14.3 32 32v32h48c26.5 0 48 21.5 48 48v48H0v-48c0-26.5 21.5-48 48-48h48V32c0-17.7 14.3-32 32-32zM0 192h448v272c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V192zm64 80v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16H80c-8.8 0-16 7.2-16 16zm128 0v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16h-32c-8.8 0-16 7.2-16 16zm144-16c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16h-32zM64 400v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16H80c-8.8 0-16 7.2-16 16zm144-16c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16h-32zm112 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16h-32c-8.8 0-16 7.2-16 16z"/>
                            </svg>
                            <?php echo get_the_date(); ?>
                        </span>
                    </div>
                </header>

                <!-- Featured Image -->
                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-featured-image">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <!-- Post Content -->
                <div class="post-content">
                    <?php the_content(); ?>
                </div>

                <!-- Tags -->
                <?php if (has_tag()) : ?>
                    <div class="post-tags">
                        <h3>Etiketler</h3>
                        <div class="tags-list">
                            <?php 
                            $tags = get_the_tags();
                            foreach ($tags as $tag) {
                                echo '<a href="' . get_tag_link($tag->term_id) . '" class="tag-link">#' . $tag->name . '</a>';
                            }
                            ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Post Navigation -->
                <nav class="post-navigation">
                    <?php
                    $prev_post = get_previous_post();
                    $next_post = get_next_post();
                    ?>
                    
                    <?php if (!empty($prev_post)) : ?>
                        <a href="<?php echo get_permalink($prev_post->ID); ?>" class="nav-link prev">
                            <span class="nav-label">← Önceki Yazı</span>
                            <span class="nav-title"><?php echo $prev_post->post_title; ?></span>
                        </a>
                    <?php else : ?>
                        <div></div>
                    <?php endif; ?>

                    <?php if (!empty($next_post)) : ?>
                        <a href="<?php echo get_permalink($next_post->ID); ?>" class="nav-link next">
                            <span class="nav-label">Sonraki Yazı →</span>
                            <span class="nav-title"><?php echo $next_post->post_title; ?></span>
                        </a>
                    <?php endif; ?>
                </nav>

            </div>

            <!-- Sidebar -->
            <aside class="post-sidebar">
                
                <!-- Son Yazılar Widget -->
                <div class="sidebar-widget">
                    <h3 class="widget-title">
                        <span class="widget-title-icon">📰</span>
                        Son Yazılar
                    </h3>
                    <ul class="sidebar-post-list">
                        <?php
                        $recent_posts = wp_get_recent_posts(array(
                            'numberposts' => 5,
                            'post_status' => 'publish'
                        ));
                        foreach ($recent_posts as $recent) :
                        ?>
                            <li class="sidebar-post-item">
                                <a href="<?php echo get_permalink($recent['ID']); ?>" class="sidebar-post-link">
                                    <?php if (has_post_thumbnail($recent['ID'])) : ?>
                                        <div class="sidebar-post-thumbnail">
                                            <?php echo get_the_post_thumbnail($recent['ID'], 'thumbnail'); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="sidebar-post-info">
                                        <h4 class="sidebar-post-title"><?php echo $recent['post_title']; ?></h4>
                                        <div class="sidebar-post-date">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                <path d="M128 0c17.7 0 32 14.3 32 32v32h128V32c0-17.7 14.3-32 32-32s32 14.3 32 32v32h48c26.5 0 48 21.5 48 48v48H0v-48c0-26.5 21.5-48 48-48h48V32c0-17.7 14.3-32 32-32zM0 192h448v272c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V192z"/>
                                            </svg>
                                            <?php echo get_the_date('d.m.Y', $recent['ID']); ?>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        <?php endforeach; wp_reset_query(); ?>
                    </ul>
                </div>

                <!-- Teknoloji Blogları Kategorisi -->
                <div class="sidebar-widget">
                    <h3 class="widget-title">
                        <span class="widget-title-icon">💻</span>
                        Teknoloji Blogları
                    </h3>
                    <ul class="sidebar-post-list">
                        <?php
                        $tech_posts = new WP_Query(array(
                            'category_name' => 'teknoloji-bloglari', // Kategori slug'ını kendi kategorinize göre değiştirin
                            'posts_per_page' => 5,
                            'post_status' => 'publish'
                        ));
                        if ($tech_posts->have_posts()) :
                            while ($tech_posts->have_posts()) : $tech_posts->the_post();
                        ?>
                            <li class="sidebar-post-item">
                                <a href="<?php the_permalink(); ?>" class="sidebar-post-link">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="sidebar-post-thumbnail">
                                            <?php the_post_thumbnail('thumbnail'); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="sidebar-post-info">
                                        <h4 class="sidebar-post-title"><?php the_title(); ?></h4>
                                        <div class="sidebar-post-date">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                <path d="M128 0c17.7 0 32 14.3 32 32v32h128V32c0-17.7 14.3-32 32-32s32 14.3 32 32v32h48c26.5 0 48 21.5 48 48v48H0v-48c0-26.5 21.5-48 48-48h48V32c0-17.7 14.3-32 32-32zM0 192h448v272c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V192z"/>
                                            </svg>
                                            <?php echo get_the_date('d.m.Y'); ?>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        <?php 
                            endwhile;
                        endif;
                        wp_reset_postdata();
                        ?>
                    </ul>
                </div>

                <!-- Bizden Haberler Kategorisi -->
                <div class="sidebar-widget">
                    <h3 class="widget-title">
                        <span class="widget-title-icon">📢</span>
                        Bizden Haberler
                    </h3>
                    <ul class="sidebar-post-list">
                        <?php
                        $news_posts = new WP_Query(array(
                            'category_name' => 'bizden-haberler', // Kategori slug'ını kendi kategorinize göre değiştirin
                            'posts_per_page' => 5,
                            'post_status' => 'publish'
                        ));
                        if ($news_posts->have_posts()) :
                            while ($news_posts->have_posts()) : $news_posts->the_post();
                        ?>
                            <li class="sidebar-post-item">
                                <a href="<?php the_permalink(); ?>" class="sidebar-post-link">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="sidebar-post-thumbnail">
                                            <?php the_post_thumbnail('thumbnail'); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="sidebar-post-info">
                                        <h4 class="sidebar-post-title"><?php the_title(); ?></h4>
                                        <div class="sidebar-post-date">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                <path d="M128 0c17.7 0 32 14.3 32 32v32h128V32c0-17.7 14.3-32 32-32s32 14.3 32 32v32h48c26.5 0 48 21.5 48 48v48H0v-48c0-26.5 21.5-48 48-48h48V32c0-17.7 14.3-32 32-32zM0 192h448v272c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V192z"/>
                                            </svg>
                                            <?php echo get_the_date('d.m.Y'); ?>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        <?php 
                            endwhile;
                        endif;
                        wp_reset_postdata();
                        ?>
                    </ul>
                </div>

            </aside>

        </div>
    <?php endwhile; ?>
</article>

<?php get_footer(); ?>