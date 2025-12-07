<?php

namespace App\Notifications;

use App\Models\Producto;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductoEliminadoNotification extends Notification
{
    use Queueable;

    public $producto;
    public $usuarioQueElimino;
    public function __construct(Producto $producto, $usuarioQueElimino)
    {
        $this->producto = $producto;
        $this->usuarioQueElimino = $usuarioQueElimino;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $producto = $this->producto;
        $usuario = $this->usuarioQueElimino;

        $esOwner = $usuario->id === $notifiable->id;

        if ($esOwner) {
            // El owner eliminó SU propio producto
            $mensaje = "Has eliminado el producto **{$producto->descripcion}**.";
        } else {
            // Otro usuario eliminó el producto
            $mensaje = "El usuario **{$usuario->name}** ha eliminado el producto **{$producto->descripcion}** el día " .
                now()->format('d/m/Y H:i');
        }

        return (new MailMessage)
            ->subject('Producto Eliminado')
            ->line($mensaje)
            ->line('Si no reconoces esta acción, revisa el historial de cambios.')
            ->salutation('Saludos, VENDALO');
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
