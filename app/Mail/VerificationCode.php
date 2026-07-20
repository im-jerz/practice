<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerificationCode extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $code,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your TaskKo Verification Code',
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: $this->buildHtml(),
        );
    }

    private function buildHtml(): string
    {
        $username = htmlspecialchars($this->user->username);
        $code = htmlspecialchars($this->code);

        return <<<HTML
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
        </head>
        <body style="margin: 0; padding: 0; background-color: #fef6ee; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;">
            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #fef6ee; padding: 40px 20px;">
                <tr>
                    <td align="center">
                        <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 480px; background: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08);">

                            <!-- Header -->
                            <tr>
                                <td style="background: linear-gradient(135deg, #d9735a, #e8836a); padding: 36px 32px 28px; text-align: center; position: relative;">
                                    <div style="font-size: 42px; margin-bottom: 12px;">
                                        <img src="https://ui-avatars.com/api/?name=TK&background=ffffff&color=d9735a&bold=true&size=64&rounded=true&font-size=0.4" alt="TaskKo" width="56" height="56" style="border-radius: 14px; margin-bottom: 10px;">
                                    </div>
                                    <h1 style="margin: 0; font-size: 26px; font-weight: 800; color: #ffffff; letter-spacing: -0.5px;">
                                        TaskKo
                                    </h1>
                                    <p style="margin: 6px 0 0; font-size: 14px; color: rgba(255,255,255,0.85); font-weight: 600;">
                                        Email Verification
                                    </p>
                                </td>
                            </tr>

                            <!-- Body -->
                            <tr>
                                <td style="padding: 36px 32px 12px;">
                                    <p style="margin: 0 0 8px; font-size: 16px; font-weight: 700; color: #2d2a26;">
                                        Hi {$username},
                                    </p>
                                    <p style="margin: 0 0 28px; font-size: 14px; color: #6b6560; line-height: 1.6; font-weight: 500;">
                                        Thanks for signing up! Here's your verification code:
                                    </p>

                                    <!-- Code Box -->
                                    <div style="background: #fef6ee; border: 2.5px dashed #f5c08a; border-radius: 16px; padding: 24px; text-align: center; margin-bottom: 28px;">
                                        <span style="font-size: 38px; font-weight: 900; letter-spacing: 12px; color: #d9735a; font-family: 'Courier New', monospace;">
                                            {$code}
                                        </span>
                                    </div>

                                    <p style="margin: 0 0 8px; font-size: 13px; color: #6b6560; font-weight: 600;">
                                        This code will expire in <strong style="color: #d9735a;">15 minutes</strong>.
                                    </p>
                                </td>
                            </tr>

                            <!-- Footer -->
                            <tr>
                                <td style="padding: 16px 32px 32px; text-align: center;">
                                    <div style="border-top: 2px solid #f5f0eb; padding-top: 20px;">
                                        <p style="margin: 0 0 6px; font-size: 12px; color: #b8b0a8; font-weight: 600;">
                                            If you didn't create an account, just ignore this email.
                                        </p>
                                        <p style="margin: 0; font-size: 12px; color: #d9735a; font-weight: 800;">
                                            Made with care by TaskKo
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        </table>
                    </td>
                </tr>
            </table>
        </body>
        </html>
        HTML;
    }
}
