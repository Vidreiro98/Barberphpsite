<?php
session_start();
include 'db_connect.php';
?>

<!doctype html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cssgrid.css">
    <title>Barber Shop test</title>
</head>

<body>
<header>
<?php  include 'header.php' ?>
</header>
<div class="video-container">
<video src="style/9737935-uhd_3840_2160_24fps.mp4" autoplay loop muted style="width: 100%; height: 500px; object-fit: cover;"></video>
<button class="video-button" onclick="window.location.href='calendario.php'">Agendar!</button>

</div>

<section id="quem-somos" class="bloco-estilizado">
  <video src="style/3998517-uhd_2160_4096_25fps.mp4" autoplay loop muted alt="Equipa da barbearia" class="bloco-imagem" style="width: 50% ; border: radius 30px; " controls></video>

  <div  style="width: 50%;">
    <h2>Quem Somos</h2>
    <p>
      Somos uma equipa apaixonada por estilo, identidade e expressão pessoal. 
      Combinamos criatividade, experiência e dedicação para oferecer serviços de qualidade 
      que realçam o melhor de cada pessoa.
    </p>
    <p>
      A nossa missão é proporcionar uma experiência personalizada, onde cada cliente 
      se sinta único, confiante e inspirado. Valorizamos a autenticidade, o profissionalismo 
      e a atenção aos detalhes.
    </p>
    <p>
      Ao longo dos anos, temos vindo a crescer com base na confiança dos nossos clientes 
      e no compromisso contínuo com a excelência. Seja qual for o seu estilo — clássico, moderno, alternativo ou arrojado — temos soluções pensadas para si.
    </p>
  </div>
</section>


<section id="quem-somos" class="bloco-estilizado" style="display: flex; align-items: center; gap: 20px;">
  <div  style="width: 50%;">
    <h2>Nossa Filosofia</h2>
  <p>
    Na nossa barbearia, acreditamos que um bom corte de cabelo e barba vai além da estética - 
    é um ritual de confiança, tradição e cuidado masculino. Preservamos a arte clássica da 
    barbearia com técnicas ancestrais, enquanto incorporamos as tendências modernas.
  </p>
  <p>
    Nosso espaço foi pensado para ser um refúgio onde os homens podem relaxar, conversar 
    e sair não apenas com um visual impecável, mas com a autoestima renovada. Cada cliente 
    é atendido com tempo dedicado, porque valorizamos a qualidade do serviço acima da pressa.
  </p>
  <p>
    Trabalhamos com produtos de alta qualidade e ferramentas profissionais, mantendo 
    o compromisso com a higiene e o respeito pelos nossos clientes. Aqui, você não é 
    apenas mais um cliente - é parte da nossa família de barba e cabelo.
  </p>
  <p>
    Seja para o seu visual diário ou para uma ocasião especial, estamos aqui para 
    superar expectativas e manter viva a verdadeira essência da barbearia tradicional.
  </p>
  </div>
  <video src="style/4631358-hd_1066_1920_25fps.mp4" autoplay loop muted alt="A Nossa Filosofia" class="bloco-imagem" style="width: 50%; " controls></video>


</section>


<section id="Contactos" class="Bloco-contacto" style="display: flex; align-items: center;">
    

    <img src="style/mapa.png" alt="mapa" >
    <div class="bloco-estilizado-contacto" >
    <h2>Onde estamos!</h2>
    <p>Localização, Conselho, Morada detalhada com numero de porta</p>
    <p>Contacto: 999 999 999 </p>
    <p>Localização, Conselho, Morada detalhada com numero de porta</p>
    <p>Contacto: 999 999 999 </p>
    <p>Localização, Conselho, Morada detalhada com numero de porta</p>
    <p>Contacto: 999 999 999 </p>
    </div>
</section>


<footer>

</footer>

<script>
  const toggle = document.querySelector(".logo");
  const menu = document.getElementById("mobile-menu");

  toggle.addEventListener("click", () => {
    menu.classList.toggle("active");
  });
</script>

</body>





</html>



