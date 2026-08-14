<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
</head>
<body style="margin:0;padding:0;background:#111827;font-family:Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<table width="650" cellpadding="0" cellspacing="0" style="background:#18181b;margin-top:40px;border-radius:20px;overflow:hidden;">

<tr>
<td style="background:#f59e0b;padding:25px;text-align:center;">
    <h1 style="margin:0;color:#111;font-size:30px;">
        DOS KRANEOS STUDIO
    </h1>
    <p style="margin-top:10px;color:#111;">
        Reagendación de cita
    </p>
</td>
</tr>

<tr>
<td style="padding:40px;color:white;">

    <h2 style="margin-top:0;">
        Hola {{ $cliente }}
    </h2>

    <p>
        Tu cita ha sido reagendada correctamente. Aquí están los nuevos detalles:
    </p>

    <table width="100%" cellpadding="12" cellspacing="0" style="margin-top:25px;border-collapse:collapse;">
        <tr style="background:#27272a;">
            <td><strong>Número de cita</strong></td>
            <td>{{ $id }}</td>
        </tr>
        <tr>
            <td><strong>Barbero</strong></td>
            <td>{{ $barbero }}</td>
        </tr>
        <tr style="background:#27272a;">
            <td><strong>Nueva fecha</strong></td>
            <td>{{ $fecha }}</td>
        </tr>
        <tr>
            <td><strong>Nueva hora</strong></td>
            <td>{{ $hora }}</td>
        </tr>
    </table>

    <p style="margin-top:35px;line-height:28px;">
        Te recomendamos llegar aproximadamente 10 minutos antes de tu cita.
    </p>

    <p>
        Si deseas volver a reagendar o cancelar tu cita, puedes hacerlo desde nuestro sistema.
    </p>

    <hr style="border:none;border-top:1px solid #3f3f46;margin:35px 0;">

    <p style="color:#a1a1aa;font-size:13px;text-align:center;">
        Este correo fue generado automáticamente por DOS KRANEOS STUDIO.
    </p>

</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>