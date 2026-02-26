<?php

namespace App\Core;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    public static function send(string $to, string $subject, string $body): bool
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = MAIL_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = MAIL_USERNAME;
            $mail->Password = MAIL_PASSWORD;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = MAIL_PORT;
            $mail->CharSet = 'UTF-8';

            $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
            $mail->addAddress($to);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->AltBody = strip_tags($body);

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mail error: " . $mail->ErrorInfo);
            return false;
        }
    }

    public static function sendActivation(string $to, string $name, string $token): bool
    {
        $link = APP_URL . '/activate?token=' . $token;
        $subject = 'Aktivacija naloga - ' . APP_NAME;
        $body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <h2 style='color: #2c5f2d;'>Dobrodošli u " . APP_NAME . "!</h2>
            <p>Poštovani/a {$name},</p>
            <p>Hvala vam što ste se registrovali. Da biste aktivirali svoj nalog, kliknite na dugme ispod:</p>
            <p style='text-align: center; margin: 30px 0;'>
                <a href='{$link}' style='background-color: #2c5f2d; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-size: 16px;'>Aktiviraj nalog</a>
            </p>
            <p>Ili kopirajte i nalepite ovaj link u pretraživač:</p>
            <p style='word-break: break-all; color: #666;'>{$link}</p>
            <p>Link je važeći 24 sata.</p>
            <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
            <p style='color: #999; font-size: 12px;'>Ako niste kreirali ovaj nalog, ignorišite ovu poruku.</p>
        </div>";

        return self::send($to, $subject, $body);
    }

    public static function sendPasswordReset(string $to, string $name, string $token): bool
    {
        $link = APP_URL . '/reset-password?token=' . $token;
        $subject = 'Promena lozinke - ' . APP_NAME;
        $body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <h2 style='color: #2c5f2d;'>Zahtev za promenu lozinke</h2>
            <p>Poštovani/a {$name},</p>
            <p>Primili smo zahtev za promenu vaše lozinke. Kliknite na dugme ispod da biste postavili novu lozinku:</p>
            <p style='text-align: center; margin: 30px 0;'>
                <a href='{$link}' style='background-color: #2c5f2d; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-size: 16px;'>Promeni lozinku</a>
            </p>
            <p>Link je važeći 1 sat.</p>
            <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
            <p style='color: #999; font-size: 12px;'>Ako niste zatražili promenu lozinke, ignorišite ovu poruku.</p>
        </div>";

        return self::send($to, $subject, $body);
    }

    public static function sendPasswordChangeCode(string $to, string $name, string $code): bool
    {
        $subject = 'Verifikacioni kod za promenu lozinke - ' . APP_NAME;
        $body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <h2 style='color: #2c5f2d;'>Verifikacija promene lozinke</h2>
            <p>Poštovani/a {$name},</p>
            <p>Primili smo zahtev za promenu lozinke sa vašeg naloga. Unesite sledeći verifikacioni kod da biste potvrdili promenu:</p>
            <p style='text-align: center; margin: 30px 0;'>
                <span style='background-color: #f0f0f0; padding: 15px 30px; font-size: 32px; font-weight: bold; letter-spacing: 8px; border-radius: 8px; display: inline-block; color: #2c5f2d;'>{$code}</span>
            </p>
            <p>Kod je važeći <strong>10 minuta</strong>.</p>
            <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
            <p style='color: #999; font-size: 12px;'>Ako niste zatražili promenu lozinke, ignorišite ovu poruku i vaša lozinka neće biti promenjena.</p>
        </div>";

        return self::send($to, $subject, $body);
    }

    public static function sendReturnReminder(string $to, string $name, string $bookTitle, string $dueDate): bool
    {
        $subject = 'Podsetnik za vraćanje knjige - ' . APP_NAME;
        $body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <h2 style='color: #2c5f2d;'>Podsetnik za vraćanje knjige</h2>
            <p>Poštovani/a {$name},</p>
            <p>Podsetnik da je rok za vraćanje knjige <strong>\"{$bookTitle}\"</strong> datum <strong>{$dueDate}</strong>.</p>
            <p>Molimo vas da vratite knjigu na vreme kako biste izbegli kaznu za kašnjenje.</p>
            <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
            <p style='color: #999; font-size: 12px;'>" . APP_NAME . "</p>
        </div>";

        return self::send($to, $subject, $body);
    }
}
