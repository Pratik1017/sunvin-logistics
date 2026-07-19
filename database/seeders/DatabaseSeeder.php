<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\BlogPost;
use App\Models\Driver;
use App\Models\Hub;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Permission;
use App\Models\RolePermission;
use App\Models\Shipment;
use App\Models\TrackingLog;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $permissionMap = [
            'manage_drivers' => 'Manage Drivers',
            'manage_vehicles' => 'Manage Vehicles',
            'manage_warehouses' => 'Manage Warehouses',
            'manage_hubs' => 'Manage Hubs',
            'manage_customers' => 'Manage Customers',
            'manage_payments' => 'Manage Payments',
            'manage_invoices' => 'Manage Invoices',
            'view_tracking_logs' => 'View Tracking Logs',
            'manage_pickup_requests' => 'Manage Pickup Requests',
            'manage_blog' => 'Manage Blog',
        ];

        foreach ($permissionMap as $slug => $name) {
            Permission::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@agcxpress.com'],
            [
                'name' => 'AGC Super Admin',
                'phone' => '9000000001',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        $customerUser = User::updateOrCreate(
            ['email' => 'client@agcxpress.com'],
            [
                'name' => 'Acme Client',
                'phone' => '9000000002',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'is_active' => true,
            ]
        );

        $driverUser = User::updateOrCreate(
            ['email' => 'driver@agcxpress.com'],
            [
                'name' => 'Driver One',
                'phone' => '9000000003',
                'password' => Hash::make('password'),
                'role' => 'driver',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'ops@agcxpress.com'],
            [
                'name' => 'Operations Manager',
                'phone' => '9000000004',
                'password' => Hash::make('password'),
                'role' => 'operations_manager',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'hub@agcxpress.com'],
            [
                'name' => 'Hub Manager',
                'phone' => '9000000005',
                'password' => Hash::make('password'),
                'role' => 'hub_manager',
                'is_active' => true,
            ]
        );

        $customer = Customer::updateOrCreate(
            ['user_id' => $customerUser->id],
            [
                'company_name' => 'Acme Industries',
                'gst_number' => '27ABCDE1234F1Z5',
                'address' => 'Chakan MIDC, Pune',
                'billing_type' => 'corporate_credit',
                'credit_limit' => 250000,
            ]
        );

        $originHub = Hub::updateOrCreate(
            ['city_code' => 'PNQ'],
            [
                'name' => 'Pune Origin Hub',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'address' => 'Chakan, Pune',
                'contact_number' => '0200000000',
            ]
        );

        $destinationHub = Hub::updateOrCreate(
            ['city_code' => 'MUM'],
            [
                'name' => 'Mumbai Destination Hub',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'address' => 'Andheri, Mumbai',
                'contact_number' => '0220000000',
            ]
        );

        $driver = Driver::updateOrCreate(
            ['user_id' => $driverUser->id],
            [
                'employee_code' => 'DRV-001',
                'license_number' => 'MH1420230011223',
                'license_expiry' => now()->addYears(3)->toDateString(),
                'vehicle_type' => 'Mini Truck',
                'rating' => 4.8,
            ]
        );

        $shipment = Shipment::updateOrCreate(
            ['tracking_id' => 'AGC-PNQ-000321'],
            [
                'customer_id' => $customer->id,
                'origin_hub_id' => $originHub->id,
                'destination_hub_id' => $destinationHub->id,
                'driver_id' => $driver->id,
                'service_type' => 'Intercity Delivery',
                'status' => 'in_transit',
                'sender_name' => 'Acme Dispatch',
                'sender_phone' => '9000000010',
                'pickup_address' => 'Chakan MIDC, Pune',
                'receiver_name' => 'Mumbai Consignee',
                'receiver_phone' => '9000000020',
                'delivery_address' => 'Andheri East, Mumbai',
                'weight_kg' => 14.5,
                'charge_amount' => 580,
                'pickup_scheduled_at' => now()->subDay(),
            ]
        );

        $payment = Payment::updateOrCreate(
            ['shipment_id' => $shipment->id, 'customer_id' => $customer->id],
            [
                'payment_type' => 'prepaid',
                'payment_mode' => 'upi',
                'amount' => 684.40,
                'status' => 'paid',
                'transaction_ref' => 'AGCTXN0001',
            ]
        );

        Invoice::updateOrCreate(
            ['invoice_number' => 'AGC-INV-0001'],
            [
                'customer_id' => $customer->id,
                'shipment_id' => $shipment->id,
                'taxable_amount' => 580,
                'gst_percent' => 18,
                'gst_amount' => 104.40,
                'total_amount' => 684.40,
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->addDays(15)->toDateString(),
                'status' => $payment->status === 'paid' ? 'paid' : 'issued',
            ]
        );

        $roleToPermissions = [
            'operations_manager' => array_keys($permissionMap),
            'hub_manager' => ['manage_warehouses', 'manage_hubs', 'view_tracking_logs', 'manage_pickup_requests'],
        ];

        foreach ($roleToPermissions as $role => $permissionSlugs) {
            foreach ($permissionSlugs as $slug) {
                $permission = Permission::where('slug', $slug)->first();
                if ($permission) {
                    RolePermission::updateOrCreate([
                        'role' => $role,
                        'permission_id' => $permission->id,
                    ]);
                }
            }
        }

        TrackingLog::updateOrCreate(
            ['shipment_id' => $shipment->id, 'status' => 'booked'],
            ['remarks' => 'Shipment booked', 'location' => 'Pune', 'updated_by' => $superAdmin->id]
        );

        TrackingLog::updateOrCreate(
            ['shipment_id' => $shipment->id, 'status' => 'picked_up'],
            ['remarks' => 'Parcel collected by driver', 'location' => 'Pune', 'updated_by' => $driverUser->id]
        );

        TrackingLog::updateOrCreate(
            ['shipment_id' => $shipment->id, 'status' => 'in_transit'],
            ['remarks' => 'Linehaul movement started', 'location' => 'Mumbai Highway', 'updated_by' => $driverUser->id]
        );

        $blogSeed = [
            [
                'title' => 'How To Reduce Cargo Delays In Intercity Lanes',
                'slug' => 'reduce-cargo-delays-intercity-lanes',
                'excerpt' => 'A practical framework to reduce transit slippage across high-volume intercity routes.',
                'content' => 'Most cargo delays are caused by weak handoff discipline between hubs. Build lane-level SOPs, enforce scan checkpoints, and define escalation windows per milestone. AGC Xpress teams use route planning plus checkpoint accountability to maintain predictable movement.',
            ],
            [
                'title' => '5 Billing Controls Every Logistics Company Needs',
                'slug' => 'billing-controls-logistics-company-needs',
                'excerpt' => 'Billing quality is service quality. Here are five controls that prevent invoice disputes.',
                'content' => 'Use standardized charge sheets, validate taxable amount before GST, link invoice issuance with delivery milestones, automate due-date reminders, and maintain payment audit history. These controls reduce disputes and improve collections.',
            ],
            [
                'title' => 'Why Real-Time Tracking Builds Customer Trust',
                'slug' => 'why-real-time-tracking-builds-customer-trust',
                'excerpt' => 'Visibility is no longer optional for modern cargo clients.',
                'content' => 'Customers expect transparent milestones from pickup to final delivery. Real-time tracking lowers support queries, improves SLA confidence, and helps customers plan receiving operations effectively.',
            ],
        ];

        foreach ($blogSeed as $post) {
            BlogPost::updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'content' => $post['content'],
                    'status' => 'published',
                    'published_at' => now()->subDays(rand(2, 20)),
                    'author_id' => $superAdmin->id,
                ]
            );
        }
    }
}
