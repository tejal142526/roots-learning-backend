<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class ContactUsSubmit extends Mailable
{
    use Queueable, SerializesModels;

    public $response;
    public $subject;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($response)
    {
        $this->response = $response;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $this->subject($this->response->subject)->from($this->response->from_email, env('MAIL_FROM_NAME'))->view($this->response->view, ['response' => $this->response->request, 'date' => $this->response->date]);
    }
}
