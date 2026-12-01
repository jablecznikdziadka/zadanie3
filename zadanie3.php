<?php
$katalogDocelowy = "dokumenty";
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Moje pliki</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>MOJE PLIKI</h1>
        
        <div class="katalog-info">
            <p><strong>Aktualny katalog:</strong></p>
            <p><code><?php echo getcwd(); ?></code></p>
        </div>

        <h2>ZAWARTOŚĆ KATALOGU</h2>

        <?php
        if (file_exists($katalogDocelowy) && is_dir($katalogDocelowy)) {
            $elementy = scandir($katalogDocelowy);
            ?>
            <table>
                <thead>
                    <tr>
                        <th>Nazwa</th>
                        <th>Typ</th>
                        <th>Rozmiar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($elementy as $element) {
                        // Pomijamy katalogi systemowe "." oraz ".."
                        if ($element === '.' || $element === '..') {
                            continue;
                        }

                        $sciezkaElementu = $katalogDocelowy . "/" . $element;
                        $typ = "-";
                        $rozmiar = "-";

                        if (is_file($sciezkaElementu)) {
                            $typ = "PLIK";
                            $rozmiar = filesize($sciezkaElementu) . " B";
                        } 
                        elseif (is_dir($sciezkaElementu)) {
                            $typ = "KATALOG";
                            $rozmiar = "-";
                        }

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($element) . "</td>";
                        echo "<td>" . $typ . "</td>";
                        echo "<td>" . $rozmiar . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
            <?php
        } else {
            echo "<p>Katalog 'dokumenty' nie istnieje!</p>";
        }
        ?>

        <!-- Przykładowy formularz (wymagany w treści zadania) -->
        <div class="form-container">
            <h3>Dodaj nowy wpis</h3>
            <form action="#" method="POST">
                <input type="text" name="nazwa_pliku" placeholder="Nazwa nowego pliku" required>
                <button type="submit">Utwórz</button>
            </form>
        </div>
    </div>

</body>
</html>
