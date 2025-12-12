<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Merchant;

class MigrateMerchantCategories extends Command
{
    protected $signature = 'migrate:merchant-categories';
    protected $description = 'Migrate merchant product categories from string to JSON';

    public function handle()
    {
        $merchants = Merchant::all();
        
        foreach ($merchants as $merchant) {
            // Handle product_category migration
            if ($merchant->product_category && !is_array($merchant->product_category)) {
                // Convert string to array
                $categories = [];
                
                if (is_string($merchant->product_category)) {
                    // Check if it's JSON string
                    if (json_decode($merchant->product_category)) {
                        $categories = json_decode($merchant->product_category, true);
                    } else {
                        // Comma separated string
                        $categories = explode(',', $merchant->product_category);
                        $categories = array_map('trim', $categories);
                        $categories = array_filter($categories);
                    }
                }
                
                $merchant->product_category = $categories;
            }
            
            // Handle NRC images if it's a string
            if ($merchant->nrc_images && is_string($merchant->nrc_images)) {
                // Check if it's JSON string
                if (!json_decode($merchant->nrc_images)) {
                    // Convert to proper JSON array
                    $nrcImages = explode(',', $merchant->nrc_images);
                    $nrcImages = array_map('trim', $nrcImages);
                    $nrcImages = array_filter($nrcImages);
                    
                    if (!empty($nrcImages)) {
                        $merchant->nrc_images = $nrcImages;
                    }
                }
            }
            
            $merchant->save();
            $this->info("Migrated merchant ID: {$merchant->id}");
        }
        
        $this->info('Migration completed!');
    }
}