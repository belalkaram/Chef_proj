-- Create newsletters table
CREATE TABLE IF NOT EXISTS `newsletters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletters_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create notifications table
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'info',
  `icon` varchar(255) NOT NULL DEFAULT 'fas fa-info-circle',
  `color` varchar(255) NOT NULL DEFAULT 'text-blue-600',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create users table
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'user',
  `phone` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `avatar` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create recipes table
CREATE TABLE IF NOT EXISTS `recipes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `ingredients` json DEFAULT NULL,
  `steps` json DEFAULT NULL,
  `image_data` longtext DEFAULT NULL,
  `image_type` varchar(50) DEFAULT NULL,
  `cook_time` int(11) DEFAULT NULL,
  `servings` int(11) DEFAULT NULL,
  `tags` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create favorites table
CREATE TABLE IF NOT EXISTS `favorites` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` varchar(255) NOT NULL,
  `recipe_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `favorites_recipe_id_foreign` (`recipe_id`),
  KEY `favorites_device_id_index` (`device_id`),
  CONSTRAINT `favorites_recipe_id_foreign` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create password_reset_tokens table
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create sessions table
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create cache table
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create cache_locks table
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create jobs table
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create job_batches table
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create failed_jobs table
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user
INSERT IGNORE INTO `users` (`id`, `name`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@recipevault.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, NOW(), NOW());

-- Insert sample recipes
INSERT IGNORE INTO `recipes` (`id`, `name`, `ingredients`, `steps`, `cook_time`, `servings`, `tags`, `created_at`, `updated_at`) VALUES
(1, 'Chicken Curry', 
 '["500g chicken breast", "2 onions", "3 cloves garlic", "1 tbsp ginger", "2 tbsp curry powder", "400ml coconut milk", "2 tomatoes", "Salt and pepper", "2 tbsp oil"]',
 '["Heat oil in a large pan", "Add chopped onions and cook until golden", "Add garlic and ginger, cook for 1 minute", "Add curry powder and cook for 30 seconds", "Add chicken pieces and brown on all sides", "Add chopped tomatoes and cook for 5 minutes", "Pour in coconut milk and simmer for 20 minutes", "Season with salt and pepper", "Serve with rice"]',
 30, 4, '["curry", "chicken", "indian", "spicy"]', NOW(), NOW()),

(2, 'Chocolate Cake',
 '["200g dark chocolate", "200g butter", "200g sugar", "4 eggs", "200g flour", "1 tsp baking powder", "100ml milk", "1 tsp vanilla extract"]',
 '["Preheat oven to 180°C", "Melt chocolate and butter together", "Beat eggs and sugar until fluffy", "Mix in melted chocolate mixture", "Fold in flour and baking powder", "Add milk and vanilla", "Pour into greased cake tin", "Bake for 25-30 minutes", "Cool before serving"]',
 35, 8, '["dessert", "chocolate", "cake", "sweet"]', NOW(), NOW()),

(3, 'Caesar Salad',
 '["1 large romaine lettuce", "100g parmesan cheese", "2 slices bread", "2 cloves garlic", "3 tbsp olive oil", "2 tbsp lemon juice", "1 egg yolk", "1 tsp Worcestershire sauce", "Salt and pepper"]',
 '["Cut bread into cubes and toast until golden", "Wash and chop lettuce", "Make dressing by whisking egg yolk, lemon juice, and Worcestershire sauce", "Slowly add olive oil while whisking", "Toss lettuce with dressing", "Add croutons and grated parmesan", "Season with salt and pepper", "Serve immediately"]',
 15, 2, '["salad", "vegetarian", "quick", "healthy"]', NOW(), NOW()),

(4, 'Beef Tacos',
 '["500g ground beef", "1 onion", "2 cloves garlic", "1 tbsp cumin", "1 tbsp chili powder", "8 taco shells", "200g cheddar cheese", "2 tomatoes", "1 lettuce", "1 avocado", "Sour cream"]',
 '["Cook ground beef in a large pan", "Add chopped onion and garlic", "Season with cumin and chili powder", "Cook until beef is browned", "Warm taco shells in oven", "Dice tomatoes and avocado", "Shred lettuce and cheese", "Fill taco shells with beef mixture", "Top with vegetables and sour cream"]',
 20, 4, '["mexican", "beef", "tacos", "quick"]', NOW(), NOW()),

(5, 'Vegetable Stir Fry',
 '["2 bell peppers", "1 broccoli head", "2 carrots", "1 zucchini", "200g snap peas", "3 cloves garlic", "2 tbsp soy sauce", "1 tbsp sesame oil", "2 tbsp vegetable oil", "1 tsp ginger"]',
 '["Cut all vegetables into bite-sized pieces", "Heat vegetable oil in wok or large pan", "Add garlic and ginger, stir for 30 seconds", "Add harder vegetables first (carrots, broccoli)", "Stir fry for 3-4 minutes", "Add remaining vegetables", "Stir fry for another 2-3 minutes", "Add soy sauce and sesame oil", "Serve immediately with rice"]',
 12, 3, '["vegetarian", "healthy", "quick", "asian"]', NOW(), NOW());

-- Insert sample notifications
INSERT IGNORE INTO `notifications` (`id`, `title`, `message`, `type`, `icon`, `color`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 'Welcome to Chef Recipes!', 'Thank you for joining our culinary community. Start exploring amazing recipes!', 'success', 'fas fa-heart', 'text-green-600', 0, NOW(), NOW()),
(2, 'New Recipe Added', 'A new delicious recipe has been added to the collection.', 'info', 'fas fa-plus-circle', 'text-blue-600', 0, NOW(), NOW()),
(3, 'System Update', 'The recipe management system has been updated with new features.', 'warning', 'fas fa-cog', 'text-yellow-600', 0, NOW(), NOW());
