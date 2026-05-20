<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Hall;
use App\Models\Kosha;
use App\Models\Artist;
use App\Models\Security;
use App\Models\Meal;
use App\Models\Photography;
use App\Models\Booking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@efrah.com'],
            [
                'name' => 'مدير النظام',
                'password' => Hash::make('password'),
                'user_type' => 'admin',
            ]
        );

        // 2. Create Providers
        $provider1 = User::firstOrCreate(
            ['email' => 'provider1@efrah.com'],
            [
                'name' => 'شركة الافراح الذهبية',
                'business_name' => 'الافراح الذهبية',
                'password' => Hash::make('password'),
                'user_type' => 'provider',
                'selected_services' => json_encode(['halls', 'koshas'])
            ]
        );

        $provider2 = User::firstOrCreate(
            ['email' => 'provider2@efrah.com'],
            [
                'name' => 'استديو ومطابخ ليالينا',
                'business_name' => 'ليالينا',
                'password' => Hash::make('password'),
                'user_type' => 'provider',
                'selected_services' => json_encode(['meals', 'photographies'])
            ]
        );

        // 3. Create Customers
        $customer1 = User::firstOrCreate(
            ['email' => 'customer1@efrah.com'],
            [
                'name' => 'احمد العميل',
                'password' => Hash::make('password'),
                'user_type' => 'user',
            ]
        );
        
        $customer2 = User::firstOrCreate(
            ['email' => 'customer2@efrah.com'],
            [
                'name' => 'سارة العميل',
                'password' => Hash::make('password'),
                'user_type' => 'user',
            ]
        );

        // 4. Create Services for Provider 1 (Halls & Koshas)
        $hall1 = Hall::create([
            'name' => 'قاعة اللؤلؤة الكبرى',
            'phone' => '0501112223',
            'address' => 'الرياض - العليا',
            'details' => 'قاعة فخمة تتسع لـ 500 شخص مع أرقى التجهيزات',
            'price' => 15000,
            'guest_count' => 500,
            'user_id' => $provider1->id,
            'image' => null
        ]);

        $kosha1 = Kosha::create([
            'name' => 'كوشة الملكية',
            'phone' => '0501112223',
            'address' => 'الرياض',
            'details' => 'كوشة بتصميم ملكي فاخر بالورود الطبيعية',
            'price' => 3000,
            'user_id' => $provider1->id,
            'image' => null
        ]);

        // Create Services for Provider 2 (Meals & Photography)
        $meal1 = Meal::create([
            'name' => 'بوفيه مفتوح VIP',
            'phone' => '0504445556',
            'address' => 'جدة',
            'details' => 'بوفيه يشمل تشكيلة من المأكولات الشرقية والغربية بالإضافة للحلويات',
            'price' => 200, // Price per person, presumably
            'user_id' => $provider2->id,
            'image' => null
        ]);

        $photo1 = Photography::create([
            'name' => 'باقة التصوير السينمائي',
            'phone' => '0504445556',
            'address' => 'جدة',
            'details' => 'تصوير فيديو وصور فوتوغرافية مع ألبوم فاخر',
            'type_of_photography' => 'فيديو وصور',
            'price' => 5000,
            'user_id' => $provider2->id,
            'image' => null
        ]);

        // 5. Create Bookings
        Booking::create([
            'user_id' => $customer1->id,
            'provider_id' => $provider1->id,
            'service_type' => 'halls',
            'service_id' => $hall1->id,
            'customer_name' => 'احمد العميل',
            'phone' => '0555555555',
            'email' => 'customer1@efrah.com',
            'booking_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
            'occasion_type' => 'زواج',
            'gender' => 'mixed',
            'notes' => 'نرجو تجهيز القاعة مبكراً',
            'status' => 'pending',
            'payment_status' => 'unpaid'
        ]);

        Booking::create([
            'user_id' => $customer2->id,
            'provider_id' => $provider2->id,
            'service_type' => 'photographies',
            'service_id' => $photo1->id,
            'customer_name' => 'سارة العميل',
            'phone' => '0555555556',
            'email' => 'customer2@efrah.com',
            'booking_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
            'occasion_type' => 'ملكة',
            'gender' => 'female',
            'notes' => 'تصوير التركيز على التفاصيل',
            'status' => 'confirmed',
            'payment_status' => 'verified'
        ]);
        
        Booking::create([
            'user_id' => $customer1->id,
            'provider_id' => $provider2->id,
            'service_type' => 'meals',
            'service_id' => $meal1->id,
            'customer_name' => 'احمد العميل',
            'phone' => '0555555555',
            'email' => 'customer1@efrah.com',
            'booking_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
            'occasion_type' => 'زواج',
            'gender' => 'mixed',
            'notes' => 'بوفيه لـ 500 شخص',
            'status' => 'pending',
            'payment_status' => 'pending_verification'
        ]);
    }
}
