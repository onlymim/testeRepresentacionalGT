<?php

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

//classes do phpmailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

//classe generalista
class Mensagem{
    private $nome; 
    private $num; 
    private $email; 
    private $corpo;
    public $status = ["codigo"=> "", "alerta" => ""];
    
   

    public function __get($att){
        return $this->$att;
    }

     public function __set($att, $val){
         $this->$att = $val;
    }

    public function mensagemValida(){
      
      if(empty($this->nome) || empty($this->num) || empty($this->email)){
        return false;
      }
      return true;
    }
}

 //objeto criado 
$mensagem = new Mensagem();
$mensagem->__set("nome", $_POST["nome"]);
$mensagem->__set("num", $_POST["cel"]);
$mensagem->__set("email", $_POST["email"]);
$mensagem->mensagemValida();

 $corpoEmail = "<h3>Resultados do Teste Representacional</h3>";
 $corpoEmail .= "<b>Nome:</b> " . $_POST["nome"] . "<br>";
 $corpoEmail .= "<b>Visual:</b> " . $_POST["Visual"] . "<br>";
 $corpoEmail .= "<b>Auditivo:</b> " . $_POST["Auditory"] . "<br>";
 $corpoEmail .= "<b>Cinestésico:</b> " . $_POST["Kinesthetic"] . "<br>";
 $corpoEmail .= "<b>Digital:</b> " . $_POST["Digital"] . "<br>";
 $corpoEmail .= $mensagem->__get('nome'). "<br>";
 $corpoEmail .= $mensagem->__get('num'). "<br>";
 $corpoEmail .= $mensagem->__get('email')."<br>";

$mensagem->__set("corpo",$corpoEmail);
 

if(!$mensagem->mensagemValida()){
        header("Location: testeRepresentacional?erro=1");
    }


$mail = new PHPMailer(true);

try {
    // Configurações do Servidor
    $mail->CharSet = 'UTF-8';
    $mail->SMTPDebug = false;                      // Debug mais detalhado para vermos o erro real
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = ''; 
    $mail->Password   = ''; // Mantenha sua senha de app
    
    // MUDANÇA AQUI: Porta 587 é mais estável para testes
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
    $mail->Port       = 587;

    // CORREÇÃO PARA LOCALHOST (Ignorar erro de certificado)
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    // Destinatários
    $mail->setFrom('', 'Mailer');
    $mail->addAddress(''); // Use o dado que veio do formulário!

    // Conteúdo
    $mail->isHTML(true);
    $mail->Subject = 'Resultado teste representacional do(a) '. $mensagem->__get('nome');
    $mail->Body    = $mensagem->__get('corpo');
    $mail->AltBody = strip_tags($mensagem->__get('corpo'));

    $mail->send();
    $mensagem->status["codigo"] = 1; 
    $mensagem->status["alerta"] = "Email enviado com sucesso!";
    
} catch (Exception $e) {
    $mensagem->status["codigo"] = 2; 
    $mensagem->status["alerta"] = "Falha ao envar o email";
}
?>

<html>
	<head>
		<meta charset="utf-8" />
    	<title>App Mail Send</title>

    	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

	</head>

    <body> 
        <div class="container">  

			<div class="py-3 text-center">
				<img class="d-block mx-auto mb-2" src="https://genialteachers.com/wp-content/uploads/2025/09/9eee201a-7366-4571-ae3f-ed5bae2060be.png" alt="" width="72" height="72">
				<h2>Send Mail</h2>
				<p class="lead">Seu app de envio de e-mails particular!</p>
			</div>
            <div class="row">
                <div class="col-md-12">
                    
                 <?php if($mensagem->status["codigo"] == 1){ ?>
                        <h1 class="display-4 text-success"> Sucesso!</h1>
                        <p> <?= $mensagem->status["alerta"]?></p>
                        <a href="https://genialteachers.com/teste-representacional/" class="btn btn-success btn-lg mt-5 text-white">voltar</a>
                 <?php } ?>  
                 
                 <?php if($mensagem->status["codigo"] == 2){ ?>
                        <h1 class="display-4 text-danger"> Ops!</h1>
                        <p> <?= $mensagem->status["alerta"]?></p>
                        <a href="https://genialteachers.com/teste-representacional/" class="btn btn-success btn-lg mt-5 text-white">voltar</a>
                 <?php } ?> 
                    
                </div>
            </div>
        </div>
    </body>