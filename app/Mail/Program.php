<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Program extends Mailable
{
    use Queueable, SerializesModels;
    public $fullname;
    public $messages;
    public $email;
    public $coaching_program_id;
    public $phone;

    /**
     * Create a new message instance.
     */
    public function __construct($fullname, $messages, $email, $phone, $coaching_program_id)
    {
        $this->fullname = $fullname;
        $this->email = $email;
        $this->messages = $messages;
        $this->coaching_program_id = $coaching_program_id;
        $this->phone = $phone;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Program',
            replyTo: [
                new Address($this->email, $this->fullname),
            ],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.program',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
