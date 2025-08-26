<?php
$arr=array( "nome"=>"Isadora","cargo"=>"Trainee", "linkedin"=>"www.linkedin.com/in/isadora-gomes-8b2087313", "instagram"=>"https://www.instagram.com/isadgs/");

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./img/HW-icon.png" type="image/x-icon">
    <link rel="stylesheet" href="./css/perfil.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Perfil</title>
</head>
<body>
<main class="main-content">
    <div class="pagina-perfil">
        <div id="fundo">
            <img id="banner-histweb" src="img/HistWebWhite.svg" alt="">
            <p>Cartão de visita</p>
        </div>
        <form class="informacoes" action="perfil.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
            <img id='user-perfil' src='https://media.licdn.com/dms/image/v2/D4E03AQEaVWPMsgETQQ/profile-displayphoto-shrink_800_800/B4EZTs4bK8GYAc-/0/1739141002514?e=1759363200&v=beta&t=QldLLoSDJQvpyKIzDuDQvbDmVjfDQ1VcKyshCHMH9Lg' alt=''>
            
            <div class='info'>
                <div class='nome-email'>
                    <label class='nome-acima'>NOME</label>
                    <p id='campo-email'><?php echo $arr["nome"] ?></p>
                    <label class='nome-acima'>CARGO</label>
                    <p id='campo-email'><?php echo $arr["cargo"]; ?></p>
                    <label class='nome-acima'>Linkedin</label>
                    <a id="campo-email" href="https://www.linkedin.com/in/isadora-gomes-8b2087313/"><?php echo $arr["linkedin"]; ?></a>
                    <label class='nome-acima'>Instagram</label>
                    <a id="campo-email" href="https://www.instagram.com/isadgs/"><?php echo $arr["instagram"]; ?></a>
                </div>
            </div>
        </form>

   
    </div>
</main>
</body>
</html>