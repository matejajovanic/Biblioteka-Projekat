<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Models\Message;

class ChatController extends Controller
{
    // ---- User side ----

    public function index(): void
    {
        $this->requireLogin();
        $conversations = Message::getConversationsForUser(Auth::id());
        $this->view('user.chat', [
            'pageTitle' => 'Poruke bibliotekaru',
            'conversations' => $conversations,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function send(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('chat');
        }

        $subject = htmlspecialchars(trim($_POST['subject'] ?? ''), ENT_QUOTES, 'UTF-8');
        $message = htmlspecialchars(trim($_POST['message'] ?? ''), ENT_QUOTES, 'UTF-8');

        if (empty($message)) {
            Session::setFlash('error', 'Poruka ne može biti prazna.');
            $this->redirect('chat');
        }

        // receiver_id NULL means it goes to librarian pool
        Message::send(Auth::id(), null, $message, $subject ?: null);
        Session::setFlash('success', 'Poruka je poslata. Bibliotekar će vam uskoro odgovoriti.');
        $this->redirect('chat');
    }

    public function thread(): void
    {
        $this->requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $msg = Message::findById($id);

        if (!$msg || ($msg->sender_id !== Auth::id() && $msg->receiver_id !== Auth::id())) {
            Session::setFlash('error', 'Poruka nije pronađena.');
            $this->redirect('chat');
        }

        $thread = Message::getThread($id);
        $this->view('user.chat-thread', [
            'pageTitle' => 'Razgovor',
            'thread' => $thread,
            'messageId' => $id,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function reply(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('chat');
        }

        $parentId = (int)($_POST['parent_id'] ?? 0);
        $message = htmlspecialchars(trim($_POST['message'] ?? ''), ENT_QUOTES, 'UTF-8');
        $parent = Message::findById($parentId);

        if (!$parent || empty($message)) {
            Session::setFlash('error', 'Greška pri slanju.');
            $this->redirect('chat');
        }

        $receiverId = ($parent->sender_id === Auth::id()) ? $parent->receiver_id : $parent->sender_id;
        Message::send(Auth::id(), $receiverId, $message, null, $parentId);
        Session::setFlash('success', 'Odgovor je poslat.');
        $this->redirect('chat/thread?id=' . $parentId);
    }

    // ---- Librarian side ----

    public function librarianIndex(): void
    {
        $this->requireRole('librarian');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $result = Message::getAllForLibrarians($page);
        $unread = Message::countUnreadForLibrarians();

        $this->view('librarian.chat', [
            'pageTitle' => 'Poruke korisnika',
            'messages' => $result['messages'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'currentPage' => $page,
            'unread' => $unread,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function librarianThread(): void
    {
        $this->requireRole('librarian');
        $id = (int)($_GET['id'] ?? 0);
        $msg = Message::findById($id);

        if (!$msg) {
            Session::setFlash('error', 'Poruka nije pronađena.');
            $this->redirect('librarian/chat');
        }

        Message::markAsRead($id);
        $thread = Message::getThread($id);

        $this->view('librarian.chat-thread', [
            'pageTitle' => 'Razgovor sa korisnikom',
            'thread' => $thread,
            'messageId' => $id,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function librarianReply(): void
    {
        $this->requireRole('librarian');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('librarian/chat');
        }

        $parentId = (int)($_POST['parent_id'] ?? 0);
        $message = htmlspecialchars(trim($_POST['message'] ?? ''), ENT_QUOTES, 'UTF-8');
        $parent = Message::findById($parentId);

        if (!$parent || empty($message)) {
            Session::setFlash('error', 'Greška.');
            $this->redirect('librarian/chat');
        }

        Message::send(Auth::id(), $parent->sender_id, $message, null, $parentId);

        // Notify user
        \App\Models\Notification::create($parent->sender_id, 'Nova poruka', 'Bibliotekar je odgovorio na vašu poruku.', 'general');

        Session::setFlash('success', 'Odgovor je poslat.');
        $this->redirect('librarian/chat/thread?id=' . $parentId);
    }
}
