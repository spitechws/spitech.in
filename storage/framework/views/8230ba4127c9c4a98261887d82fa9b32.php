

<?php $__env->startSection('title', $post->title . ' - SpiTech Blog'); ?>
<?php $__env->startSection('description', $post->short_description); ?>
<?php $__env->startSection('keywords', implode(', ', $post->tags ?? [])); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .blog-single {
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 5px 30px rgba(0,0,0,0.08);
    }
    
    .blog-img img {
        border-radius: 12px;
        width: 100%;
        height: auto;
    }
    
    .blog-tag {
        display: inline-block;
        padding: 6px 15px;
        background: var(--theme-color2);
        color: #fff;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 15px;
    }
    
    .blog-meta {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 25px;
        padding-bottom: 25px;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .blog-meta a {
        color: #666;
        text-decoration: none;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
    }
    
    .blog-meta a:hover {
        color: var(--theme-color2);
    }
    
    .blog-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--theme-color1);
        margin-bottom: 25px;
        line-height: 1.3;
    }
    
    .blog-text {
        font-size: 1rem;
        line-height: 1.8;
        color: #333;
        margin-bottom: 20px;
    }
    
    .blog-text h2 {
        font-size:20px;
        font-weight: 700;
        color: var(--theme-color1);
        margin-top: 30px;
        margin-bottom: 15px;
    }
    
    .blog-text h3 {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--theme-color1);
        margin-top: 25px;
        margin-bottom: 12px;
    }
    
    .blog-text p {
        margin-bottom: 18px;
    }
    
    .blog-text ul,
    .blog-text ol {
        margin: 20px 0;
        padding-left: 20px;
    }
    
    .blog-text li {
        margin-bottom: 10px;
        line-height: 1.7;
    }
    
    .blog-text blockquote {
        background: #f8f9fa;
        border-left: 4px solid var(--theme-color2);
        padding: 20px 25px;
        margin: 25px 0;
        border-radius: 8px;
        font-style: italic;
        color: #555;
    }
    
    .vs-quote {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-left: 5px solid var(--theme-color2);
        padding: 30px;
        margin: 30px 0;
        border-radius: 12px;
        position: relative;
    }
    
    .vs-quote p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
        font-style: italic;
        margin-bottom: 15px;
    }
    
    .vs-quote cite {
        font-weight: 700;
        color: var(--theme-color1);
        font-style: normal;
        display: block;
        margin-bottom: 5px;
    }
    
    .quote-icon {
        position: absolute;
        top: 20px;
        right: 20px;
        opacity: 0.1;
    }
    
    @media (max-width: 768px) {
        .blog-single {
            padding: 25px;
        }
        
        .blog-title {
            font-size: 1.5rem;
        }
        
        .blog-text {
            font-size: 0.95rem;
        }
        
        .blog-text h2 {
            font-size: 20px;
        }
        
        .blog-text h3 {
            font-size: 1.1rem;
        }
       
    }
     p{
          color: black;
        }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!--==============================
    Breadcrumb Section
==============================-->
<section class="breadcrumb-section" style="background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); padding: 40px 0; position: relative; z-index: 10;">
  <div class="container" style="position: relative; z-index: 11;">
    <?php
        $breadcrumbPage = 'blog-details';
        $breadcrumbData = ['blog_title' => $post->title];
    ?>
    <?php echo $__env->make('frontend.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</section>

<!--==============================
    Blog Area
==============================-->
<section class="vs-blog-wrapper blog-details space-extra-bottom space" style="position: relative; z-index: 1;">
  <div class="container">
    <div class="row">
      <div class="col-xl-8 col-lg-7">
        <div class="vs-blog blog-single">
          <!-- Blog Featured Image -->
          <div class="blog-img mb-40 wow animate__fadeInUp" data-wow-delay="0.35s" style="position: relative; z-index: 1;">
            <?php if($post->featured_image): ?>
            <img src="<?php echo e(asset('storage/' . $post->featured_image)); ?>" alt="<?php echo e($post->title); ?>" style="position: relative; z-index: 1;">
            <?php endif; ?>
            <?php if($post->category): ?>
            <div class="blog-tag"><?php echo e($post->category); ?></div>
            <?php endif; ?>
            <div class="blog-meta">
              <a href="#"><i class="fas fa-calendar-alt"></i><?php echo e($post->published_at->format('d F, Y')); ?></a>
              <a href="#"><i class="fas fa-user"></i><?php echo e($post->author_name); ?></a>
              <?php if($post->tags && is_array($post->tags)): ?>
              <a href="#"><i class="fas fa-tags"></i><?php echo e(implode(', ', array_slice($post->tags, 0, 3))); ?></a>
              <?php endif; ?>
              <a href="#"><i class="fas fa-eye"></i>(<?php echo e($post->view_count); ?>) Views</a>
            </div>
          </div>

          <!-- Blog Content -->
          <div class="blog-content">
            <h2 class="blog-title wow animate__fadeInUp" data-wow-delay="0.35s"><?php echo e($post->title); ?></h2>
            
            <div class="blog-text wow animate__fadeInUp" data-wow-delay="0.35s">
              <?php echo $post->content; ?>

            </div>
            
          
          </div>
        </div>
      </div>
      
      <!-- Sidebar -->
      <div class="col-xl-4 col-lg-5">
        <div class="sidebar-widget">
          <!-- Search Widget -->
          <div class="widget widget_search wow animate__fadeInUp" data-wow-delay="0.35s">
            <h3 class="widget_title title-shep">Search</h3>
            <form class="search-form" action="<?php echo e(route('blog')); ?>" method="GET">
              <input type="text" name="search" placeholder="Search articles...">
              <button class="vs-btn" type="submit"><i class="fas fa-search"></i></button>
            </form>
          </div>
          
          <!-- Recent Posts -->
          <?php if(isset($relatedPosts) && $relatedPosts->count() > 0): ?>
          <div class="widget wow animate__fadeInUp" data-wow-delay="0.45s">
            <h3 class="widget_title title-shep">Related Posts</h3>
            <div class="recent-post-wrap">
              <?php $__currentLoopData = $relatedPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedPost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="recent-post">
                <div class="recent-thumb">
                  <a href="<?php echo e(route('blog.show', $relatedPost->slug)); ?>">
                    <img src="<?php echo e(asset('storage/' . $relatedPost->featured_image)); ?>" alt="<?php echo e($relatedPost->title); ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                  </a>
                </div>
                <div class="recent-detail">
                  <a href="<?php echo e(route('blog.show', $relatedPost->slug)); ?>">
                    <h5 class="recent-post-title" style="font-size: 0.95rem; line-height: 1.4;"><?php echo e(Str::limit($relatedPost->title, 60)); ?></h5>
                  </a>
                  <p style="font-size: 0.85rem; color: #666; margin-top: 5px;">
                    <i class="fas fa-calendar-alt"></i> <?php echo e($relatedPost->published_at->format('M d, Y')); ?>

                  </p>
                </div>
              </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>
          <?php endif; ?>
          
          <!-- Categories -->
          <div class="widget wow animate__fadeInUp" data-wow-delay="0.55s">
            <h3 class="widget_title title-shep">Categories</h3>
            <ul class="category-list">
              <?php
                  $categories = \App\Models\BlogPost::select('category')
                      ->where('is_published', true)
                      ->whereNotNull('category')
                      ->distinct()
                      ->limit(5)
                      ->pluck('category');
              ?>
              <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li><a href="<?php echo e(route('blog')); ?>?category=<?php echo e(urlencode($category)); ?>"><?php echo e($category); ?></a></li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  // Initialize wow.js for animations
  new WOW().init();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH F:\server\www\server\dynamic\spitech_website\resources\views/frontend/pages/blog-details.blade.php ENDPATH**/ ?>