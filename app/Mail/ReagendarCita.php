<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReagendarCita extends Mailable
{
    use Queueable, SerializesModels;

    public $cliente;
    public $barbero;
    public $fecha;
    public $hora;
    public $id;

    public function __construct($cliente, $barbero, $fecha, $hora, $id)
    {
        $this->cliente = $cliente;
        $this->barbero = $barbero;
        $this->fecha   = $fecha;
        $this->hora    = $hora;
        $this->id      = $id;
    }

    public function build()
    {
        return $this->subject('Tu cita fue reagendada')
                    ->view('emails.reagendar-cita');
    }
}