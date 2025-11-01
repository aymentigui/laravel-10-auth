<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Vérification de votre compte</title>
  <style>
    body {
      font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
      background-color: #f5f7fa;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 560px;
      margin: 40px auto;
      background-color: #ffffff;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      overflow: hidden;
    }
    .header {
      background: linear-gradient(90deg, #2563eb, #3b82f6);
      color: #fff;
      text-align: center;
      padding: 25px;
      font-size: 22px;
      font-weight: bold;
    }
    .content {
      padding: 30px;
      color: #333;
      line-height: 1.6;
    }
    .code-box {
      background-color: #f3f4f6;
      border: 2px dashed #2563eb;
      border-radius: 10px;
      text-align: center;
      font-size: 32px;
      letter-spacing: 6px;
      color: #2563eb;
      font-weight: bold;
      padding: 20px 0;
      margin: 20px 0;
    }
    .button {
      display: inline-block;
      background-color: #2563eb;
      color: #ffffff !important;
      text-decoration: none;
      padding: 14px 25px;
      border-radius: 8px;
      font-weight: bold;
      margin-top: 20px;
    }
    .footer {
      text-align: center;
      color: #777;
      font-size: 12px;
      padding: 20px;
      background-color: #f9fafb;
      border-top: 1px solid #e5e7eb;
    }
    .footer a {
      color: #2563eb;
      text-decoration: none;
    }
    @media only screen and (max-width: 600px) {
      .container {
        width: 90%;
        margin: 20px auto;
      }
      .code-box {
        font-size: 26px;
        letter-spacing: 4px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      🔐 {{ config('app.name') }}
    </div>
    <div class="content">
      <p>Bonjour <strong>{{ $user->name }}</strong> 👋,</p>

      <p>Merci de vous être inscrit sur <strong>{{ config('app.name') }}</strong>.<br>
      Pour activer votre compte, veuillez saisir le code suivant :</p>

      <div class="code-box">{{ $code }}</div>

      <p>Ce code expirera dans <strong>15 minutes</strong>.</p>

      <p>Vous pouvez aussi cliquer sur le bouton ci-dessous pour aller à la page de vérification :</p>

      <p style="text-align: center;">
        <a href="{{ config('app.frontend_url', 'http://localhost:3000') }}/verify-email" class="button">
          Vérifier mon compte
        </a>
      </p>

      <p>Si vous n’avez pas demandé cette inscription, ignorez simplement cet email.</p>

      <p>Merci 🙏,<br>L’équipe <strong>{{ config('app.name') }}</strong></p>
    </div>

    <div class="footer">
      <p>© {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
      <p><a href="{{ config('app.url') }}">Visiter le site</a></p>
    </div>
  </div>
</body>
</html>
