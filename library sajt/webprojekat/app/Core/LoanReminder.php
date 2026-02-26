<?php

namespace App\Core;

use App\Models\Loan;
use App\Models\Notification;

class LoanReminder
{
    /**
     * Proverava rokove i šalje podsetnik - poziva se jednom dnevno
     */
    public static function check(): void
    {
        // Pokreni jednom dnevno (čuva se u sesiji)
        $today = date('Y-m-d');
        if (isset($_SESSION['last_reminder_check']) && $_SESSION['last_reminder_check'] === $today) {
            return;
        }
        $_SESSION['last_reminder_check'] = $today;

        // Ažuriraj prekoračene
        Loan::updateOverdue();

        // Knjige kojima ističe rok za 3 dana
        $dueSoon = Loan::getDueSoon(3);

        $db = Database::getInstance();

        foreach ($dueSoon as $loan) {
            // Proveri da li je notifikacija već poslata za ovaj loan danas
            $stmt = $db->query(
                "SELECT COUNT(*) as cnt FROM notifications
                 WHERE user_id = ? AND type = 'due_reminder' AND message LIKE ? AND DATE(created_at) = CURDATE()",
                [$loan->user_id, "%{$loan->book_title}%"]
            );
            if ($stmt->fetch()->cnt > 0) {
                continue;
            }

            $dueDate = date('d.m.Y', strtotime($loan->due_date));
            $daysLeft = (int)ceil((strtotime($loan->due_date) - time()) / 86400);

            if ($daysLeft <= 0) {
                $msg = "Rok za vraćanje knjige \"{$loan->book_title}\" je istekao ({$dueDate})! Molimo vratite knjigu što pre.";
                $title = 'Prekoračen rok za vraćanje';
            } elseif ($daysLeft == 1) {
                $msg = "Rok za vraćanje knjige \"{$loan->book_title}\" ističe sutra ({$dueDate}).";
                $title = 'Rok ističe sutra';
            } else {
                $msg = "Rok za vraćanje knjige \"{$loan->book_title}\" ističe za {$daysLeft} dana ({$dueDate}).";
                $title = 'Podsetnik za vraćanje';
            }

            // In-app notifikacija
            Notification::create($loan->user_id, $title, $msg, 'due_reminder');

            // Email podsetnik
            Mailer::sendReturnReminder($loan->email, $loan->first_name, $loan->book_title, $dueDate);
        }

        // Takođe obavesti za već prekoračene koji nisu pokriveni getDueSoon
        $stmt = $db->query(
            "SELECT l.*, b.title as book_title, u.email, u.first_name, u.id as user_id
             FROM loans l
             JOIN books b ON l.book_id = b.id
             JOIN users u ON l.user_id = u.id
             WHERE l.status = 'overdue'"
        );
        $overdue = $stmt->fetchAll();

        foreach ($overdue as $loan) {
            $check = $db->query(
                "SELECT COUNT(*) as cnt FROM notifications
                 WHERE user_id = ? AND type = 'due_reminder' AND message LIKE ? AND DATE(created_at) = CURDATE()",
                [$loan->user_id, "%{$loan->book_title}%"]
            );
            if ($check->fetch()->cnt > 0) {
                continue;
            }

            $dueDate = date('d.m.Y', strtotime($loan->due_date));
            $daysLate = (int)ceil((time() - strtotime($loan->due_date)) / 86400);

            Notification::create(
                $loan->user_id,
                'Knjiga nije vraćena na vreme',
                "Knjiga \"{$loan->book_title}\" kasni {$daysLate} dana (rok je bio {$dueDate}). Molimo vratite knjigu što pre kako biste izbegli dodatnu kaznu.",
                'due_reminder'
            );

            Mailer::sendReturnReminder($loan->email, $loan->first_name, $loan->book_title, $dueDate);
        }
    }
}
