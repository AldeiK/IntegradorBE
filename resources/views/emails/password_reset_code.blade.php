<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Código de recuperación</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f7fb; font-family:Arial, Helvetica, sans-serif; color:#17324d;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f4f7fb; padding:30px 0;">
        <tr>
            <td align="center" style="padding:0 16px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px; background:#ffffff; border-radius:20px; overflow:hidden; box-shadow:0 12px 30px rgba(0,0,0,0.08);">
                    
                    <tr>
                        <td style="background:linear-gradient(135deg, #8c2bff, #53b6ff); padding:30px; text-align:center;">
                            <h1 style="margin:0; color:#ffffff; font-size:28px; font-weight:700;">
                                Manubu
                            </h1>
                            <p style="margin:10px 0 0; color:#f4ecff; font-size:15px;">
                                Recuperación de contraseña
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:35px 30px;">
                            <h2 style="margin:0 0 16px; font-size:24px; color:#17324d;">
                                Hola, {{ $name }}
                            </h2>

                            <p style="margin:0 0 18px; font-size:16px; line-height:1.6; color:#4e6782;">
                                Recibimos una solicitud para restablecer tu contraseña.
                                Usa el siguiente código de verificación de 6 dígitos:
                            </p>

                            <div style="text-align:center; margin:30px 0;">
                                <div style="display:inline-block; background:#f3ebff; border:2px dashed #8c2bff; border-radius:18px; padding:18px 28px;">
                                    <span style="font-size:34px; letter-spacing:8px; font-weight:800; color:#6f19dd;">
                                        {{ $code }}
                                    </span>
                                </div>
                            </div>

                            <p style="margin:0 0 14px; font-size:15px; line-height:1.6; color:#4e6782;">
                                Este código vence en <strong>10 minutos</strong>.
                            </p>

                            <p style="margin:0 0 14px; font-size:15px; line-height:1.6; color:#4e6782;">
                                Si tú no solicitaste este cambio, puedes ignorar este correo.
                            </p>

                            <div style="margin-top:28px; padding:16px 18px; background:#eef7ff; border-radius:14px;">
                                <p style="margin:0; font-size:14px; color:#35506c; line-height:1.5;">
                                    Por seguridad, no compartas este código con nadie.
                                </p>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 30px; background:#f9fbff; border-top:1px solid #e8eef7; text-align:center;">
                            <p style="margin:0; font-size:13px; color:#7a8ea8;">
                                © {{ date('Y') }} Manubu. Este es un correo automático.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>