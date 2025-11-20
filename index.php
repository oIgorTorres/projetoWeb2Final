<?php
session_start();
include_once './config/config.php';
include_once './classes/Usuario.php';


function saudacao()
{
    $hora = date('H');
    if ($hora >= 6 && $hora < 12) {
        return "Bom dia";
    } elseif ($hora >= 12 && $hora < 18) {
        return "Boa tarde";
    } else {
        return "Boa noite";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Portal</title>

<style>

    /* Reset básico e fontes (sem alteração) */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
    color: #333;
    line-height: 1.6;
}

    .noticias-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
        max-width: 900px;
        margin: 20px auto;
        padding: 10px;
    }

    .card {
        display: flex !important;
        flex-direction: row !important;
        align-items: flex-start;
        gap: 20px;

        background: #fff;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        
    }

    .card img.imagem-noticia {
        width: 350px !important;
        height: 250px !important;
        object-fit: cover;
        border-radius: 8px;
        flex-shrink: 0;
        display: block;
    }

    .card-conteudo {
        flex: 1;
    }

    .card h3 {
        margin: 0 0 10px 0;
        font-size: 20px;
    }

    .card p {
        margin: 0 0 8px 0;
        line-height: 1.4;
    }

    .card small {
        color: #777;
        font-size: 13px;
    }

    /* MOBILE */
    @media (max-width: 700px) {
        .card {
            flex-direction: column !important;
            text-align: left;
        }

        .card img.imagem-noticia {
            width: 100% !important;
            height: auto !important;
        }

    }

     #ti {
            color: #004a91;
            border-bottom: 2px solid #f4f4f4;
            padding-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        #cont{
            display: flex;
            align-items: center;
            justify-content: center;
        }


</style>

</head>




<body>


   <?php
    include 'templates/cabecalho.php';
    ?>

    <!-- INÍCIO do container geral das notícias -->
    <div class="noticias-container">

        <h1 id="ti">Últimas Notícias</h1>
        <h3 id="cont"><?php echo saudacao()?>! Veja o que há de novo em nossa plataforma e no mundo da Saúde e Bem-Estar.</h3>

        <?php
        $sql = "SELECT n.titulo, n.imagem, n.conteudo, n.data_publicacao,
                u.nome AS autor
                FROM noticias n
                LEFT JOIN usuarios u ON n.usuario_id = u.id
                ORDER BY n.data_publicacao DESC
                LIMIT 6";

        $stmt = $db->query($sql);
        $noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($noticias) {

            foreach ($noticias as $noticia) {
                $data = new DateTime($noticia['data_publicacao']);
                $data_formatada = $data->format('d/m/Y H:i');

                $conteudo_curto = mb_substr($noticia['conteudo'], 0, 350);
                if (mb_strlen($noticia['conteudo']) > 350) {
                    $conteudo_curto .= "...";
                }

                echo '<article class="card">';   //INÍCIO da div card (flex container)

                // imagem
                if (!empty($noticia['imagem'])) {
                    echo '<img src="imagens/' . htmlspecialchars($noticia['imagem']) . '" class="imagem-noticia" alt="' . htmlspecialchars($noticia['titulo']) . '">';
                }

                echo '<div class="card-conteudo">'; //INÍCIO da div card-conteudo

                echo '<div class="topo">';         //INÍCIO da div topo (título + texto)
                echo '<h3>' . htmlspecialchars($noticia['titulo']) . '</h3>';
                echo '<p>' . htmlspecialchars($conteudo_curto) . '</p>';
                echo '</div>';                     //FIM da div topo

                echo '<div class="card-meta">';    //INÍCIO da div card-meta (autor + data)
                echo 'Publicado em: ' . $data_formatada;

                if (!empty($noticia['autor'])) {
                    echo ' • Publicado por: ' . htmlspecialchars($noticia['autor']);
                } else {
                    echo ' • Publicado por: Desconhecido';
                }

                echo '</div>';                     //FIM da div card-meta

                echo '</div>';                     //FIM da div de card-conteudo

                echo '</article>';                 //FIM do article card

            }

        } else {
            echo "<p>Nenhuma notícia encontrada no banco de dados.</p>";
        }
        ?>

    </div> <!-- FIM do container geral das notícias -->

    <?php
    include 'templates/rodape.php';
    ?>

</body>
</html>