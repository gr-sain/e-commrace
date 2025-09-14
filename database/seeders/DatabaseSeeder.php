<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        // Create regular user
        User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        // Create categories
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Latest electronic gadgets and devices'
        ]);

        $clothing = Category::create([
            'name' => 'Clothing',
            'slug' => 'clothing',
            'description' => 'Fashionable clothing for all'
        ]);

        $books = Category::create([
            'name' => 'Books',
            'slug' => 'books',
            'description' => 'Books of all genres'
        ]);

        // Create subcategories
        Category::create([
            'name' => 'Smartphones',
            'slug' => 'smartphones',
            'parent_id' => $electronics->id,
            'description' => 'Latest smartphones'
        ]);

        Category::create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'parent_id' => $electronics->id,
            'description' => 'Powerful laptops for work and play'
        ]);

        // Create products
        Product::create([
            'name' => 'iPhone 13 Pro',
            'description' => 'Latest iPhone with advanced camera system',
            'price' => 999.99,
            'stock' => 50,
            'category_id' => $electronics->id,
            'image' => null
        ]);

        Product::create([
            'name' => 'Samsung Galaxy S21',
            'description' => 'Powerful Android smartphone',
            'price' => 899.99,
            'stock' => 30,
            'category_id' => $electronics->id,
            'image' => null
        ]);

        Product::create([
            'name' => 'MacBook Pro',
            'description' => 'Professional laptop for creatives',
            'price' => 1999.99,
            'stock' => 20,
            'category_id' => $electronics->id,
            'image' => null
        ]);

        Product::create([
            'name' => 'Men\'s T-Shirt',
            'description' => 'Comfortable cotton t-shirt',
            'price' => 24.99,
            'stock' => 100,
            'category_id' => $clothing->id,
            'image' => null
        ]);

        Product::create([
            'name' => 'Programming Book',
            'description' => 'Learn programming with this comprehensive guide',
            'price' => 39.99,
            'stock' => 75,
            'category_id' => $books->id,
            'image' => null
        ]);
    }
}