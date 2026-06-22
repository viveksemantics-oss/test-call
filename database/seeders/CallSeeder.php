<?php

namespace Database\Seeders;

use App\Models\CallRecord;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CallSeeder extends Seeder
{
    public function run()
    {
        $user = User::first();
        
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password')
            ]);
        }
        
        // Create contacts
        $contacts = Contact::factory()->count(20)->create([
            'user_id' => $user->id
        ]);
        
        // Create call records
        foreach ($contacts as $contact) {
            $statuses = ['pending', 'completed', 'not_picked', 'voicemail', 'busy', 'callback_later'];
            
            for ($i = 0; $i < rand(1, 5); $i++) {
                CallRecord::create([
                    'user_id' => $user->id,
                    'contact_id' => $contact->id,
                    'call_type' => 'outgoing',
                    'call_start_time' => now()->subDays(rand(0, 30)),
                    'call_end_time' => now()->subDays(rand(0, 30))->addMinutes(rand(1, 15)),
                    'call_duration' => rand(30, 900),
                    'status' => $statuses[array_rand($statuses)],
                    'notes' => 'Sample call note ' . rand(1, 100),
                    'next_follow_up' => rand(0, 1) ? now()->addDays(rand(1, 7)) : null,
                    'follow_up_reason' => 'Follow up needed',
                    'created_at' => now()->subDays(rand(0, 30))
                ]);
            }
        }
    }
}