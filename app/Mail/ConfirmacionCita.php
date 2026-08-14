<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConfirmacionCita extends Mailable
{
    use Queueable, SerializesModels;

    public $cliente;
    public $barbero;
    public $fecha;
    public $hora;
    public $id;

    /**
     * Create a new message instance.
     */
    public function __construct($cliente, $barbero, $fecha, $hora, $id)
    {
        $this->cliente = $cliente;
        $this->barbero = $barbero;
        $this->fecha = $fecha;
        $this->hora = $hora;
        $this->id = $id;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmación de tu cita | DOS KRANEOS STUDIO',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.confirmacion-cita',
            with: [
                'cliente' => $this->cliente,
                'barbero' => $this->barbero,
                'fecha' => $this->fecha,
                'hora' => $this->hora,
                'id' => $this->id,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}