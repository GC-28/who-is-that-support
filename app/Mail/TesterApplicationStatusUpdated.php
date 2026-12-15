<?php

namespace App\Mail;

use App\Models\TesterApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TesterApplicationStatusUpdated extends Mailable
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
            ->subject('【Who is that?】テスター応募結果のお知らせ')
            ->view('emails.tester-status-updated');
    }
}
