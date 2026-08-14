<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CancelacionCita extends Mailable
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
        $this->fecha = $fecha;
        $this->hora = $hora;
        $this->id = $id;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Cancelación de tu cita | DOS KRANEOS STUDIO',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.cancelacion-cita',
            with: [
                'cliente' => $this->cliente,
                'barbero' => $this->barbero,
                'fecha' => $this->fecha,
                'hora' => $this->hora,
                'id' => $this->id,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}