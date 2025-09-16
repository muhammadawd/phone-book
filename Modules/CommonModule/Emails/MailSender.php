<?php

namespace Modules\CommonModule\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class MailSender extends Mailable
{
    use Queueable, SerializesModels;

    private $data,$template,$subject_title;

    /**
     * Create a new message instance.
     *
     * @param $data
     * @param $template
     * @param $subject
     */
    public function __construct($data,$template,$subject)
    {
        $this->data = $data;
        $this->template = $template;
        $this->subject_title = $subject;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view($this->template)
        ->with('content',$this->data)
            ->subject($this->subject_title);
    }
}
