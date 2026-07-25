<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Use raw SQL to safely add indexes only if they don't exist
        
        // Countries table indexes
        $this->addIndexIfNotExists('countries', 'countries_created_at_idx', 'created_at');
        $this->addIndexIfNotExists('countries', 'countries_updated_at_idx', 'updated_at');
        $this->addIndexIfNotExists('countries', 'countries_iso_code_idx', 'iso_code');
        
        // Ports table indexes  
        $this->addIndexIfNotExists('ports', 'ports_country_id_idx', 'country_id');
        $this->addIndexIfNotExists('ports', 'ports_created_at_idx', 'created_at');
        $this->addIndexIfNotExists('ports', 'ports_updated_at_idx', 'updated_at');
        
        // Articles table indexes
        $this->addIndexIfNotExists('articles', 'articles_created_at_idx', 'created_at');
        $this->addIndexIfNotExists('articles', 'articles_updated_at_idx', 'updated_at');
        $this->addIndexIfNotExists('articles', 'articles_status_idx', 'status');
        $this->addIndexIfNotExists('articles', 'articles_category_idx', 'category');
        $this->addIndexIfNotExists('articles', 'articles_published_at_idx', 'published_at');
        
        // Contact messages table indexes
        $this->addIndexIfNotExists('contact_messages', 'contact_messages_status_idx', 'status');
        $this->addIndexIfNotExists('contact_messages', 'contact_messages_created_at_idx', 'created_at');
        $this->addIndexIfNotExists('contact_messages', 'contact_messages_read_at_idx', 'read_at');
        $this->addIndexIfNotExists('contact_messages', 'contact_messages_replied_at_idx', 'replied_at');
        $this->addIndexIfNotExists('contact_messages', 'contact_messages_category_idx', 'category');
        $this->addIndexIfNotExists('contact_messages', 'contact_messages_email_idx', 'email');
        
        // Activity logs table indexes
        $this->addIndexIfNotExists('activity_logs', 'activity_logs_user_id_idx', 'user_id');
        $this->addIndexIfNotExists('activity_logs', 'activity_logs_action_idx', 'action');
        $this->addIndexIfNotExists('activity_logs', 'activity_logs_created_at_idx', 'created_at');
        $this->addIndexIfNotExists('activity_logs', 'activity_logs_model_type_idx', 'model_type');
        $this->addIndexIfNotExists('activity_logs', 'activity_logs_ip_address_idx', 'ip_address');
        
        // Exchange rates table indexes
        $this->addIndexIfNotExists('exchange_rates', 'exchange_rates_from_currency_idx', 'from_currency');
        $this->addIndexIfNotExists('exchange_rates', 'exchange_rates_to_currency_idx', 'to_currency');
        $this->addIndexIfNotExists('exchange_rates', 'exchange_rates_date_idx', 'date');
        $this->addIndexIfNotExists('exchange_rates', 'exchange_rates_created_at_idx', 'created_at');
        
        // Disaster records table indexes
        $this->addIndexIfNotExists('disaster_records', 'disaster_records_country_id_idx', 'country_id');
        $this->addIndexIfNotExists('disaster_records', 'disaster_records_disaster_type_idx', 'disaster_type');
        $this->addIndexIfNotExists('disaster_records', 'disaster_records_date_occurred_idx', 'date_occurred');
        $this->addIndexIfNotExists('disaster_records', 'disaster_records_severity_level_idx', 'severity_level');
        $this->addIndexIfNotExists('disaster_records', 'disaster_records_created_at_idx', 'created_at');
        
        // Composite indexes for performance
        $this->addCompositeIndexIfNotExists('articles', 'articles_status_created_composite_idx', ['status', 'created_at']);
        $this->addCompositeIndexIfNotExists('articles', 'articles_category_published_composite_idx', ['category', 'published_at']);
        $this->addCompositeIndexIfNotExists('contact_messages', 'contact_messages_status_created_composite_idx', ['status', 'created_at']);
    }
    
    /**
     * Add index if it doesn't exist
     */
    private function addIndexIfNotExists($table, $indexName, $column)
    {
        try {
            $exists = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
            if (empty($exists)) {
                DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` (`{$column}`)");
                echo "Added index {$indexName} on {$table}.{$column}\n";
            } else {
                echo "Index {$indexName} already exists on {$table}.{$column}\n";
            }
        } catch (\Exception $e) {
            echo "Failed to add index {$indexName} on {$table}.{$column}: " . $e->getMessage() . "\n";
        }
    }
    
    /**
     * Add composite index if it doesn't exist
     */
    private function addCompositeIndexIfNotExists($table, $indexName, $columns)
    {
        try {
            $exists = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
            if (empty($exists)) {
                $columnList = '`' . implode('`, `', $columns) . '`';
                DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` ({$columnList})");
                echo "Added composite index {$indexName} on {$table}\n";
            } else {
                echo "Composite index {$indexName} already exists on {$table}\n";
            }
        } catch (\Exception $e) {
            echo "Failed to add composite index {$indexName} on {$table}: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Indexes can be dropped individually if needed
        // For safety, we won't auto-drop them in rollback
        echo "Migration rollback: Indexes left intact for safety\n";
    }
};
