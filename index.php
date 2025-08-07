<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/x-icon" href="favicon.ico">
        <title>Noti Tech</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <?php include("components/navbar.php"); ?>

        <main>
        <section id="inicio" class="hero">
            <h1>Explora noticias sobre el mundo de la tecnologia</h1>
            <p>Noticias tech para que siempre estes informado de lo que sucede en el mundo de la tecnologia</p>
        </section>
    
        <section id="sobre" class="section">
            <h2>¿Qué es Noti Tech?</h2>
            <p>Noti tech es un blog en donde podras ver las ultimas noticias tech. Proyecto educativo para aprender PHP y arquitectura web.</p>
        </section>
        
        <section id="noticias" class="section">
            <h2>Noticias Tecnológicas</h2>
            <?php include("blog.php"); ?>
        </section>
        
        <section id="contacto" class="section">
            <h2>Contacto</h2>
            <form>
                <input type="text" placeholder="Tu nombre" required>
                <input type="email" placeholder="Tu correo" required>
                <textarea placeholder="Tu mensaje"></textarea>
                <button type="submit">Enviar</button>
            </form>
        </section>
        </main>
        <a href="#navbar" class="scroll-top">↑</a>
        <?php include("components/footer.php"); ?>
    </body>
    <script src="javascript/script.js"></script>
</html>
