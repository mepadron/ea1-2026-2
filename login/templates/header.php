<?php




class TemplatesPrincipal{


   public function __construct($nombrePagina="index"){

    ?>
    <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Plantilla</title>
            <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">

        </head>
        <body>
            <p><?php echo $nombrePagina?></p>
    <?php
    
    
   }


   public function __destruct(){
    
    ?>
        <footer>
            pie de pagina
        </footer>
        </body>
        </html>

    <?php
   }


}
    


