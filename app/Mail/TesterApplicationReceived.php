<?php

namespace App\Mail;

use App\Models\TesterApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TesterApplicationReceived extends Mailable
{
    use Queueable, SerializesModels;

    public TesterApplication $application;

    public function __construct(TesterApplication $application)
    {
        $this->application = $application;
    }

    public function build()
    {
        return $this
            ->subject('【Who is that?】新しいテスター応募が届きました')
            ->view('emails.tester-application');
    }
}
