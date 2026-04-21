<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public function createNotification(int $userId, string $title, string $message, string $type = 'info'): Notification
    {
        return Notification::create([
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'user_id' => $userId,
            'tenant_id' => auth()->user()->tenant_id,
        ]);
    }
    
    public function createBulkNotification(array $userIds, string $title, string $message, string $type = 'info'): void
    {
        $tenantId = auth()->user()->tenant_id;
        
        foreach ($userIds as $userId) {
            Notification::create([
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'user_id' => $userId,
                'tenant_id' => $tenantId,
            ]);
        }
    }
    
    public function getUserUnreadCount(int $userId): int
    {
        return Notification::where('user_id', $userId)
                           ->where('is_read', false)
                           ->count();
    }
    
    public function markAsRead(int $notificationId, int $userId): void
    {
        Notification::where('id', $notificationId)
                    ->where('user_id', $userId)
                    ->update(['is_read' => true]);
    }
    
    public function markAllAsRead(int $userId): void
    {
        Notification::where('user_id', $userId)
                    ->update(['is_read' => true]);
    }
}