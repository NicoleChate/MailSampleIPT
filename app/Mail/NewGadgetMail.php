<?php

namespace App\Mail;

use App\Models\Gadget;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewGadgetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $gadget;

    public function __construct(Gadget $gadget)
    {
        $this->gadget = $gadget;
    }

    public function build()
    {
        return $this->subject('New Gadget Added')
                    ->view('emails.new_gadget'); // make sure this matches the file name
    }
}
