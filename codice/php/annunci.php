<?php
include('../template/header_riservato.php');
include('../conf/db_config.php');

// ID dell'utente loggato (presumendo che venga salvato in sessione al login)
$id_utente = $_SESSION['id_utente'] ?? null;
?>

<section style="max-width: 900px; margin: 30px auto; padding: 0 20px;">

    <h1>I tuoi annunci</h1>

    <?php
    // TODO: prendere solo gli annunci dell'utente loggato
    $sql = "SELECT * FROM prodotti WHERE id_utente_owner = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_utente);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "<p>Non hai ancora pubblicato annunci.</p>";
    } else {
        while ($annuncio = $result->fetch_assoc()) {
    ?>
            <div style="display: flex; justify-content: space-between; align-items: center;
                        border: 1px solid #ccc; border-radius: 10px; padding: 15px; margin-bottom: 10px;">

                <div>
                    <h3><?php echo $annuncio['nome_prodotto']; ?></h3>
                    <p><?php echo $annuncio['descrizione']; ?></p>
                    <p><strong><?php echo $annuncio['prezzo']; ?> €</strong></p>
                </div>

                <div>
                    <!-- TODO: pagina modifica_annuncio.php -->
                    <a href="./modifica_annuncio.php?id=<?php echo $annuncio['id_prodotto']; ?>">
                        <button>Modifica</button>
                    </a>

                    <!-- TODO: pagina elimina_annuncio.php -->
                    <a href="./elimina_annuncio.php?id=<?php echo $annuncio['id_prodotto']; ?>"
                       onclick="return confirm('Sei sicuro di voler eliminare questo annuncio?');">
                        <button>Elimina</button>
                    </a>
                </div>

            </div>
    <?php
        }
    }
    ?>

    <!-- Pulsante CREA in basso a sinistra -->
    <div style="position: fixed; bottom: 30px; left: 30px;">
        <!-- TODO: pagina crea_annuncio.php -->
        <a href="./crea_annuncio.php">
            <button style="padding: 15px 25px; font-size: 16px;">+ Crea annuncio</button>
        </a>
    </div>

</section>

<?php
include('../template/footer.php');
?>
