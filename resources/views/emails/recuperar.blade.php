<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #FFF5FA; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(225,0,126,0.1); border-top: 6px solid #E1007E; }
        .header { text-align: center; padding: 30px 20px; border-bottom: 1px solid #FDE2EF; }
        .header h1 { color: #E1007E; margin: 0; font-size: 28px; }
        .content { padding: 40px 30px; color: #4A4A4A; line-height: 1.6; font-size: 16px; }
        .btn-container { text-align: center; margin: 35px 0; }
        .btn { background-color: #E1007E; color: #ffffff; text-decoration: none; padding: 14px 30px; border-radius: 50px; font-weight: bold; display: inline-block; }
        .footer { background-color: #f8fafc; text-align: center; padding: 20px; font-size: 12px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Pastelería Tulipanes</h1>
        </div>
        <div class="content">
            <p>Hola, <strong>{{ $cuenta->persona->nombre ?? $cuenta->username }}</strong>,</p>
            <p>Hemos recibido una solicitud para restablecer la contraseña de tu cuenta en Tulipanes. Sabemos lo importante que es mantener tus datos seguros.</p>
            <p>Haz clic en el siguiente botón para elegir una nueva contraseña y recuperar tu acceso:</p>
            
            <div class="btn-container">
                <a href="{{ $url }}" class="btn" style="color: #ffffff;">Restablecer mi contraseña</a>
            </div>

            <p>Si no fuiste tú quien solicitó este cambio, puedes ignorar este correo tranquilamente; tu cuenta está segura.</p>
            <p>Con cariño,<br><strong>El equipo de Tulipanes</strong></p>
        </div>
        <div class="footer">
            Este es un correo automático, por favor no respondas a esta dirección.<br>
            &copy; {{ date('Y') }} Tulipanes Pastelerías. Todos los derechos reservados.
        </div>
    </div>
</body>
</html>