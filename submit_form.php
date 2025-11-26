<?php
// Arquivo: submit_form.php (Versão PHPMailer - Mais confiável)

// 1. Inclui os arquivos da biblioteca PHPMailer (ASSUMIMOS QUE VOCÊ SUBIU ESTES ARQUIVOS)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';


// 2. Configurações do E-mail (SUBSTITUA PELOS SEUS DADOS REAIS DE E-MAIL)
$destinatario_recebe = "seu-email-aqui@fazendadocemel.com.br"; // Para onde o email será enviado
$remetente_smtp = "contato@fazendadocemel.com.br"; // Seu email que será usado para autenticar
$senha_smtp = "SUA_SENHA_DO_EMAIL"; // A senha do seu e-mail de autenticação
$host_smtp = "mail.fazendadocemel.com.br"; // O Host SMTP do seu provedor (ex: mail.dominio.com)
$porta_smtp = 587; // Ou 465, dependendo do seu provedor (587 é comum)


// 3. URLs
$url_sucesso = "obrigado.html";
$url_erro = "contato.html";


// 4. Início do Processamento do Formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Coleta e limpa os dados
    $nome = htmlspecialchars(trim($_POST['name']));
    $email_resposta = htmlspecialchars(trim($_POST['email']));
    $assunto_form = htmlspecialchars(trim($_POST['subject']));
    $mensagem = htmlspecialchars(trim($_POST['message']));

    if (empty($nome) || empty($email_resposta) || empty($assunto_form) || empty($mensagem)) {
        header("Location: $url_erro?status=vazio");
        exit;
    }
    
    // Conteúdo HTML da mensagem (para melhor formatação)
    $corpo_html = "
    <html>
    <body style='font-family: Arial, sans-serif;'>
        <h2 style='color: #4A2D04;'>Nova Mensagem da Fazenda Doce Mel</h2>
        <p>Você recebeu uma nova mensagem de contato do seu site:</p>
        <table style='border: 1px solid #FFC107; padding: 10px; width: 100%;'>
            <tr><td style='font-weight: bold;'>Nome:</td><td>{$nome}</td></tr>
            <tr><td style='font-weight: bold;'>E-mail:</td><td>{$email_resposta}</td></tr>
            <tr><td style='font-weight: bold;'>Assunto:</td><td>{$assunto_form}</td></tr>
            <tr><td style='font-weight: bold; vertical-align: top;'>Mensagem:</td><td>{$mensagem}</td></tr>
        </table>
        <br><p>Por favor, responda diretamente para: {$email_resposta}</p>
    </body>
    </html>";


    // 5. Instanciação e Configuração do PHPMailer
    $mail = new PHPMailer(true); // 'true' habilita exceções

    try {
        // Configurações do Servidor SMTP
        $mail->isSMTP();
        $mail->Host       = $host_smtp;
        $mail->SMTPAuth   = true;
        $mail->Username   = $remetente_smtp; // Seu e-mail de autenticação
        $mail->Password   = $senha_smtp; // Sua senha
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Usar TLS (porta 587) ou PHPMailer::ENCRYPTION_SMTPS (porta 465)
        $mail->Port       = $porta_smtp;

        // Configurações do Remetente e Destinatário
        $mail->setFrom($remetente_smtp, 'Formulário Fazenda Doce Mel');
        $mail->addAddress($destinatario_recebe);
        $mail->addReplyTo($email_resposta, $nome); // O e-mail de quem enviou

        // Conteúdo do E-mail
        $mail->isHTML(true);
        $mail->Subject = "CONTATO: " . $assunto_form;
        $mail->Body    = $corpo_html;
        $mail->AltBody = "Nova Mensagem de Contato:\nNome: {$nome}\nE-mail: {$email_resposta}\nAssunto: {$assunto_form}\n\nMensagem:\n{$mensagem}"; // Corpo simples para clientes que não suportam HTML
        
        // Envia a mensagem
        $mail->send();
        
        // Sucesso
        header("Location: $url_sucesso");
        exit;

    } catch (Exception $e) {
        // Falha (Grave o erro, mas redirecione o usuário)
        error_log("Erro ao enviar e-mail: {$mail->ErrorInfo}");
        header("Location: $url_erro?status=erro_smtp");
        exit;
    }

} else {
    // Acesso direto ao submit_form.php
    header("Location: $url_erro");
    exit;
}
?>