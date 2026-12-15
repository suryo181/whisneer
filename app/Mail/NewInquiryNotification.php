<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\ContactMessage;

class NewInquiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $contactMessage;

    // Terima data pesan saat class dipanggil
    public function __construct(ContactMessage $contactMessage)
    {
        $this->contactMessage = $contactMessage;
    }

    // Subjek email yang masuk ke inbox admin
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🔔 Permintaan Penawaran Baru dari ' . $this->contactMessage->company,
        );
    }

    // Tampilan isi email (view)
    public function content(): Content
    {
        return new Content(
            view: 'emails.new_inquiry',
        );
    }
}
