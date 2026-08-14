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
<td style="background:#dc2626;padding:25px;text-align:center;">

<h1 style="margin:0;color:white;font-size:30px;">
DOS KRANEOS STUDIO
</h1>

<p style="margin-top:10px;color:white;">
Cancelación de cita
</p>

</td>
</tr>

<tr>
<td style="padding:40px;color:white;">

<h2>Hola {{ $cliente }}</h2>

<p>
Tu cita ha sido cancelada correctamente.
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
<td><strong>Fecha</strong></td>
<td>{{ $fecha }}</td>
</tr>

<tr>
<td><strong>Hora</strong></td>
<td>{{ $hora }}</td>
</tr>

</table>

<p style="margin-top:30px;">
Esperamos verte pronto nuevamente en <strong>DOS KRANEOS STUDIO</strong>.
</p>

<hr style="border:none;border-top:1px solid #3f3f46;margin:35px 0;">

<p style="text-align:center;color:#a1a1aa;font-size:13px;">
Este correo fue generado automáticamente.
</p>

</td>
</tr>

</table>

</td>
</tr>
</table>

</body>

</html>