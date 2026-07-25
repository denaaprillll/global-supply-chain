<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContactMessage;
use Carbon\Carbon;

class ContactMessageSeeder extends Seeder
{
    public function run()
    {
        $messages = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@company.com',
                'company' => 'ABC Corporation',
                'subject' => 'Partnership Inquiry',
                'message' => 'Hello, we are interested in exploring partnership opportunities with your supply chain platform. Could you please provide more information about your services and how we can collaborate?',
                'category' => 'partnership',
                'status' => 'new',
                'created_at' => Carbon::now()->subHours(2),
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.j@techsolutions.com',
                'company' => 'Tech Solutions Inc',
                'subject' => 'Technical Support Request',
                'message' => 'We are experiencing issues with the API integration. The risk assessment endpoint is returning inconsistent data. Please assist us with troubleshooting.',
                'category' => 'support',
                'status' => 'read',
                'read_at' => Carbon::now()->subHour(),
                'created_at' => Carbon::now()->subHours(4),
            ],
            [
                'name' => 'Michael Chen',
                'email' => 'm.chen@logistics.com',
                'company' => 'Global Logistics Ltd',
                'subject' => 'Data Integration Question',
                'message' => 'Hi, we would like to understand how we can integrate our logistics data with your risk assessment platform. What data formats do you support?',
                'category' => 'inquiry',
                'status' => 'replied',
                'replied_at' => Carbon::now()->subHours(6),
                'read_at' => Carbon::now()->subHours(8),
                'created_at' => Carbon::now()->subDay(),
            ],
            [
                'name' => 'Emily Rodriguez',
                'email' => 'e.rodriguez@shipping.com',
                'company' => 'Maritime Shipping Co',
                'subject' => 'Port Risk Assessment',
                'message' => 'We need detailed risk assessments for several ports in Southeast Asia. Can your platform provide real-time risk monitoring for our shipping routes?',
                'category' => 'inquiry',
                'status' => 'new',
                'created_at' => Carbon::now()->subHours(12),
            ],
            [
                'name' => 'David Kim',
                'email' => 'david.kim@supplychain.co.kr',
                'company' => 'Korean Supply Chain Solutions',
                'subject' => 'API Documentation Request',
                'message' => 'Could you please provide comprehensive API documentation? We are particularly interested in the weather data endpoints and disaster tracking capabilities.',
                'category' => 'support',
                'status' => 'read',
                'read_at' => Carbon::now()->subHours(18),
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'name' => 'Lisa Thompson',
                'email' => 'lisa.t@globaltrader.com',
                'company' => 'Global Trade Enterprises',
                'subject' => 'Feedback on Risk Calculation',
                'message' => 'Your risk assessment platform has been very helpful. However, we noticed some discrepancies in the economic risk calculations for European countries. Could you review the methodology?',
                'category' => 'feedback',
                'status' => 'replied',
                'replied_at' => Carbon::now()->subDay(),
                'read_at' => Carbon::now()->subDays(2),
                'created_at' => Carbon::now()->subDays(3),
            ]
        ];

        foreach ($messages as $messageData) {
            ContactMessage::create($messageData);
        }
    }
}