<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Réinitialisation du mot de passe</title>
  <style>
    body {
      font-family: 'Helvetica Neue', Arial, sans-serif;
      background-color: #f5f7fa;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 560px;
      margin: 40px auto;
      background: #fff;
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
    .footer {
      text-align: center;
      color: #777;
      font-size: 12px;
      padding: 20px;
      background-color: #f9fafb;
      border-top: 1px solid #e5e7eb;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">🔐 {{ config('app.name') }}</div>
    <div class="content">
      <p>Bonjour <strong>{{ $user->name }}</strong> 👋,</p>
      <p>Vous avez demandé la réinitialisation de votre mot de passe.</p>
      <p>Voici votre code de réinitialisation :</p>

      <div class="code-box">{{ $code }}</div>

      <p>Ce code expire dans <strong>15 minutes</strong>.</p>
      <p>Si vous n’avez pas demandé de changement de mot de passe, ignorez cet email.</p>

      <p>Merci,<br>L’équipe <strong>{{ config('app.name') }}</strong></p>
    </div>
    <div class="footer">
      © {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.
    </div>
  </div>
</body>
</html>
