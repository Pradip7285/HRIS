<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class NotificationController extends BaseController
{
    public function index(): string
    {
        $notifications = $this->db->table('notifications')
            ->where('user_id', session()->get('user_id'))
            ->orderBy('created_at', 'DESC')
            ->limit(50)
            ->get()->getResultArray();

        return view('partials/notifications', $this->viewData([
            'pageTitle'     => 'Notifications',
            'notifications' => $notifications,
        ]));
    }

    public function count(): ResponseInterface
    {
        $count = $this->db->table('notifications')
            ->where('user_id', session()->get('user_id'))
            ->where('is_read', 0)
            ->countAllResults();
        return $this->response->setJSON(['count' => $count]);
    }

    public function markRead(int $id): ResponseInterface
    {
        $this->db->table('notifications')
            ->where('id', $id)
            ->where('user_id', session()->get('user_id'))
            ->update(['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')]);
        return $this->jsonSuccess('Marked as read.');
    }

    public function markAllRead(): ResponseInterface
    {
        $this->db->table('notifications')
            ->where('user_id', session()->get('user_id'))
            ->update(['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')]);
        return $this->jsonSuccess('All notifications marked as read.');
    }
}
