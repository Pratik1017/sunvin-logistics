<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use App\Models\CareerJob;
use App\Models\Notification;

class PlatformUpdatesController extends Controller
{
    public function index()
    {
        $apiChanges = [
            [
                'method' => 'POST',
                'endpoint' => '/careers/apply',
                'route_name' => 'careers.apply',
                'scope' => 'Public',
                'description' => 'Career apply API supports profile form submission with resume link/file.',
            ],
            [
                'method' => 'POST',
                'endpoint' => '/admin/careers/applications/{application}',
                'route_name' => 'admin.careers.applications.update',
                'scope' => 'Admin',
                'description' => 'Update application status and reply. Sends applicant email update.',
            ],
            [
                'method' => 'DELETE',
                'endpoint' => '/admin/careers/applications/{application}',
                'route_name' => 'admin.careers.applications.destroy',
                'scope' => 'Admin',
                'description' => 'Delete specific candidate job application.',
            ],
            [
                'method' => 'DELETE',
                'endpoint' => '/admin/careers/{career}',
                'route_name' => 'admin.careers.destroy',
                'scope' => 'Admin',
                'description' => 'Delete job post. Blocked when applications exist unless force delete is used.',
            ],
            [
                'method' => 'DELETE',
                'endpoint' => '/admin/notifications/{notification}',
                'route_name' => 'admin.notifications.delete',
                'scope' => 'Admin',
                'description' => 'Delete one notification (ownership-protected).',
            ],
            [
                'method' => 'DELETE',
                'endpoint' => '/admin/notifications',
                'route_name' => 'admin.notifications.clear',
                'scope' => 'Admin',
                'description' => 'Bulk clear all notifications for logged-in admin.',
            ],
            [
                'method' => 'DELETE',
                'endpoint' => '/client/notifications',
                'route_name' => 'client.notifications.clear',
                'scope' => 'Client',
                'description' => 'Bulk clear all notifications for client user.',
            ],
            [
                'method' => 'DELETE',
                'endpoint' => '/driver/notifications',
                'route_name' => 'driver.notifications.clear',
                'scope' => 'Driver',
                'description' => 'Bulk clear all notifications for driver user.',
            ],
        ];

        $featureUpdates = [
            [
                'feature' => 'Careers Module (Dynamic)',
                'status' => 'Live',
                'panel' => 'Admin > Careers Management',
                'details' => 'Post/edit/delete jobs, manage applicants, and update candidate status/replies.',
            ],
            [
                'feature' => 'Applicant Reply Notification Email',
                'status' => 'Live',
                'panel' => 'Admin > Careers Management',
                'details' => 'When admin updates applicant status/reply, candidate receives email update.',
            ],
            [
                'feature' => 'Resume Upload Support',
                'status' => 'Live',
                'panel' => 'Public Careers + Admin Careers',
                'details' => 'Applicants can submit resume link or upload resume file; admin can open/download.',
            ],
            [
                'feature' => 'Role Notification Delete',
                'status' => 'Live',
                'panel' => 'Admin/Client/Driver Dashboards',
                'details' => 'Each role can delete individual notifications with ownership checks.',
            ],
            [
                'feature' => 'Role Notification Clear All',
                'status' => 'Live',
                'panel' => 'Admin/Client/Driver Dashboards',
                'details' => 'Each role can clear all their notifications in one action.',
            ],
            [
                'feature' => 'Notification Queue Processing',
                'status' => 'Partial',
                'panel' => 'Backend Service',
                'details' => 'Email channel sends real messages; SMS and WhatsApp are logged placeholders.',
            ],
            [
                'feature' => 'Document Center (Quotation + Notice)',
                'status' => 'Live',
                'panel' => 'Admin > Document Center',
                'details' => 'Generate/download quotation and branded notice PDFs for operations/admin.',
            ],
            [
                'feature' => 'Access Management',
                'status' => 'Live',
                'panel' => 'Admin > Access Management',
                'details' => 'Create driver, warehouse login, and operations manager accounts.',
            ],
        ];

        $notificationSummary = [
            'total' => Notification::count(),
            'queued' => Notification::where('status', 'queued')->count(),
            'sent' => Notification::where('status', 'sent')->count(),
            'failed' => Notification::where('status', 'failed')->count(),
        ];

        $channelSummary = Notification::query()
            ->selectRaw('channel, COUNT(*) as total')
            ->groupBy('channel')
            ->pluck('total', 'channel')
            ->toArray();

        $recentNotificationUpdates = Notification::with('user')
            ->latest()
            ->take(12)
            ->get();

        $emailConfig = [
            'mailer' => (string) config('mail.default'),
            'from_address' => (string) config('mail.from.address'),
            'from_name' => (string) config('mail.from.name'),
            'smtp_host' => (string) config('mail.mailers.smtp.host'),
            'smtp_port' => (string) config('mail.mailers.smtp.port'),
        ];

        $recentDataChanges = collect()
            ->merge(
                CareerJob::query()->latest('updated_at')->take(8)->get()->map(function (CareerJob $job) {
                    return [
                        'module' => 'Career Job',
                        'record' => $job->title,
                        'change_type' => $job->created_at?->equalTo($job->updated_at) ? 'Created' : 'Updated',
                        'changed_at' => $job->updated_at,
                    ];
                })
            )
            ->merge(
                CareerApplication::query()->latest('updated_at')->take(8)->get()->map(function (CareerApplication $application) {
                    return [
                        'module' => 'Career Application',
                        'record' => $application->full_name . ' (' . $application->email . ')',
                        'change_type' => $application->created_at?->equalTo($application->updated_at) ? 'Created' : 'Updated',
                        'changed_at' => $application->updated_at,
                    ];
                })
            )
            ->merge(
                Notification::query()->latest('updated_at')->take(8)->get()->map(function (Notification $notification) {
                    return [
                        'module' => 'Notification',
                        'record' => strtoupper((string) $notification->event_type) . ' via ' . strtoupper((string) $notification->channel),
                        'change_type' => $notification->created_at?->equalTo($notification->updated_at) ? 'Created' : 'Updated',
                        'changed_at' => $notification->updated_at,
                    ];
                })
            )
            ->sortByDesc('changed_at')
            ->take(18)
            ->values();

        return view('admin.platform_updates', [
            'apiChanges' => $apiChanges,
            'featureUpdates' => $featureUpdates,
            'notificationSummary' => $notificationSummary,
            'channelSummary' => $channelSummary,
            'recentNotificationUpdates' => $recentNotificationUpdates,
            'emailConfig' => $emailConfig,
            'recentDataChanges' => $recentDataChanges,
            'generatedAt' => now(),
        ]);
    }
}
