<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">

    <!-- Fonts -->
    <!--
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">
    -->

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <!--
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    -->

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">

</head>

<body class="about-page">

<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

        <a href="index.html" class="logo d-flex align-items-center">
            <!-- Uncomment the line below if you also wish to use an image logo -->
            <!-- <img src="assets/img/logo.png" alt=""> -->
            <h1 class="sitename">Estasia Fest</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="index.html" class="active">Il Festival</a></li>
                <li><a href="visione.html">La visione</a></li>
                <li><a href="facilitatori.html">Facilitatori</a></li>
                <li><a href="team.html">Artisti</a></li>
                <li><a href="location.html">Location</a></li>
                <li><a href="faq.html">FAQ</a></li>
                <li><a href="contatti.html">Contatti</a></li>
                <li><a href="termini.html">Termini e condizioni</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

    </div>
</header>

<main class="main">


    <section id="faq">

        <div class="container section-title">
            <h2>Registrazione all'Evento</h2>
        </div>
    <?php

    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "my_avid4008692";

    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) die("Connessione fallita: " . $conn->connect_error);

    $success = false;
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = trim($_POST["nome"]);
        $cognome = trim($_POST["cognome"]);
        $residenza = trim($_POST["residenza"]);
        $data_nascita = $_POST["data_nascita"];
        $luogo = trim($_POST["luogo"]);
        $email = trim($_POST["email"]);
        $telefono = trim($_POST["telefono"]);
        $regolamento = isset($_POST["regolamento"]) ? 1 : 0;
        /*
        if (empty($nome)) {
            $errors[] = "Il nome è obbligatorio";
        }
        if (empty($cognome)) {
            $errors[] = "Il cognome è obbligatorio";
        }
        if (empty($residenza)) {
            $errors[] = "La residenza è obbligatoria";
        }
        if (empty($data_nascita)) {
            $errors[] = "La data di nascita è obbligatoria";
        }
        if (empty($luogo)) {
            $errors[] = "Il luogo di nascita è obbligatorio";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email non valida";
        }
        if (!preg_match("/^[0-9+\s]{6,20}$/", $telefono)) {
            $errors[] = "Numero di telefono non valido";
        }
        if (!$regolamento) {
            $errors[] = "Devi accettare il regolamento";
        }
    */

       if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM partecipanti WHERE email = ? OR telefono = ?");
        $check->bind_param("ss", $email, $telefono);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errors[] = "Risulta già una registrazione con questa email o questo numero di telefono.";
        }
        $check->close();
       }
        if (empty($errors)) {
            $stmt = $conn->prepare("INSERT INTO partecipanti
                    (nome, cognome, residenza, data_nascita, luogo_nascita, email, telefono, regolamento)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param(
                "sssssssi",
                $nome,
                $cognome,
                $residenza,
                $data_nascita,
                $luogo,
                $email,
                $telefono,
                $regolamento
            );
            if ($stmt->execute()) {
                $success = true;
            } else {
                $errors[] = "Errore nel salvataggio: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    ?>

    <?php if ($success): ?>
        <p class="success">
            Grazie! Per confermare la partecipazione invia un bonifico
            di € 105 entro 5 giorni a queste coordinate:
        </p>
        <div class="iban-box">
            <p><strong>Intestatario:</strong> AGAPE ETS</p>
            <p><strong>IBAN:</strong> IE89SUMU99036510971858</p>
            <p><strong>Causale:</strong> Iscrizione Evento – <?php echo htmlspecialchars(
                $nome . " " . $cognome
            ); ?></p>
            <p><em>Riceverai il biglietto SUPER EARLY BIRD una volta ricevuta la conferma del bonifico.</em></p>
            <p><em>Per qualsiasi informazione scrivi a: estasiafest@gmail.com</em></p>
        </div>
    <?php else: ?>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <ul>
                    <?php foreach ($errors as $e) {
                        echo "<li>$e</li>";
                    } ?>
                </ul>
            </div>
        <?php endif; ?>
<?php endif; ?>
        <div class="container">
            <p style="text-align: center;">
                Compila il form, tutti i dati sono obbligatori.
            <form method="post" action="">
                <div>
                    <label>Nome</label>
                    <input type="text" name="nome" maxlength="50" required>
                </div>
                <div>
                    <label>Cognome</label>
                    <input type="text" name="cognome" maxlength="50" required>
                </div>
                <div>
                    <label>Residenza (indirizzo, cap, città)</label>
                    <input type="text" name="residenza" minlength="15" required>
                </div>
                <div>
                    <label>Data di nascita</label>
                    <input type="date" name="data_nascita" required>
                </div>
                <div>
                    <label>Luogo di nascita </label>
                    <input type="text" name="luogo" maxlength="50" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" maxlength="50" required>
                </div>
                <div>
                    <label>Numero di telefono</label>
                    <input type="text" name="telefono" maxlength="15" required>
                </div>

                <div>
                    <label>Termini e condizioni</label>
                    <div class="regolamento-box">
                        <p>
                            L'accesso all'evento è soggetto ai seguenti Termini e condizioni:
                        </p>
                        <p>
                            Evento con posti limitati e solo per associati.<br/>
                            Tutte le informazioni disponibili su questo sito web sono puramente informative e non
                            possono essere utilizzate per scopi commerciali o distribuite a terzi.
                        </p>
                        <p>
                            Le informazioni pubblicate su questa presentazione internet da Agape ETS sono considerate
                            corrette e affidabili al momento del loro inserimento. Agape ETS può in qualsiasi momento,
                            senza preavviso, aggiornare le informazioni esistenti o aggiungerne di nuove su questa
                            presentazione internet.
                        </p>
                        <p>
                            Le informazioni fornite in questo sito web non devono essere interpretate come consigli per
                            prendere decisioni di qualsiasi tipo. Se durante l'utilizzo di questo sito web si
                            riscontrano problemi di comprensione, si prega di contattarci tramite la pagina Contatti.
                        </p>
                        <p>
                            L'intero contenuto, vale a dire: testi, loghi, grafici, immagini, contenuti audio e altri
                            contenuti del sito web sono stati pubblicati sul sito web con l'autorizzazione del
                            proprietario o del titolare autorizzato dei diritti. È severamente vietato l'uso dei
                            contenuti, se non nelle modalità descritte nei presenti Termini e condizioni, senza
                            l'autorizzazione scritta del proprietario dei contenuti. Agape ETS proteggerà i propri
                            diritti d'autore, i diritti di proprietà intellettuale e altri diritti correlati, nella
                            misura massima consentita dalla legge, compresa l'azione penale.
                        </p>
                        <p>
                            L'utente utilizza questo sito web a proprio rischio e pericolo. Agape ETS, o qualsiasi
                            persona giuridica o filiale collegata o dipendente, dipendente o dirigente, o qualsiasi
                            terza persona assunta da Agape ETS per la creazione, il lancio e la manutenzione del sito
                            web, non è responsabile per eventuali danni, fisici o di altro tipo, diretti, indiretti o
                            accidentali, nonché per qualsiasi altro danno derivante dall'utilizzo del sito web e dei
                            suoi contenuti, sia di natura contrattuale che extracontrattuale o per fatto illecito, anche
                            dopo essere stati avvisati dei potenziali danni. Si tenga presente che alcune circostanze,
                            così come le giurisdizioni di alcuni organi statali, non consentono di escludere la
                            responsabilità per determinati danni, il che significa che alcune esclusioni di
                            responsabilità elencate potrebbero non essere applicabili all'utente.
                        </p>
                        <p>
                            Tutte le informazioni personali (ad es. nome, indirizzo, numero di telefono o indirizzo
                            e-mail) lasciate sul sito web, via e-mail o in altro modo saranno utilizzate da Agape ETS in
                            base alla politica sulla privacy del sito web.
                        </p>
                        <p>
                            Qualsiasi altro annuncio o materiale trasmesso al Sito Web, come domande, commenti,
                            suggerimenti e simili, non sarà trattato come informazione riservata, né sarà protetto.
                        </p>
                        <p>
                            Per ogni contatto stabilito tramite il modulo di contatto, l'e-mail di contatto, la chiamata
                            diretta o i social network, possiamo chiedere i vostri dati personali, ovvero nome,
                            indirizzo e-mail, numero di telefono e indirizzo. In questo modo, stabiliamo una
                            comunicazione efficace con voi per rispondere a tutte le possibili richieste.
                        </p>
                        <p>
                            Agape ETS si riserva il diritto di limitare l'accesso dell'utente al sito web o a qualsiasi
                            sua parte senza preavviso.
                        </p>
                        <p>
                            Agape ETS si riserva il diritto di modificare i Termini e le Condizioni senza preavviso.
                            Qualsiasi modifica dei Termini e delle Condizioni sarà annunciata all'inizio di questa
                            pagina. L'utente sarà automaticamente vincolato dai nuovi Termini e condizioni e pertanto
                            dovrebbe visitare questa pagina per conoscere i Termini e condizioni attuali. I presenti
                            Termini e Condizioni non possono essere modificati dall'utente a meno che Agape ETS non dia
                            il proprio consenso.
                        </p>
                    </div>
                    <label style="margin-top:10px;">
                        <input type="checkbox" name="regolamento" required>
                        Dichiaro di aver letto e accettato il regolamento
                    </label>
                </div>
                <div>
                    <label>Policy sul Consenso alla Pubblicazione di Immagini e Video</label>
                    <div class="regolamento-box">
                        <p>
                        In occasione di Estasia Fest, verranno scattate fotografie e realizzati video che potrebbero
                        ritrarre i partecipanti. La presente policy ha lo scopo di informare i partecipanti sulle
                        modalità di trattamento delle immagini e dei video raccolti durante l'evento, nonché sui loro
                        diritti in materia di privacy.
                        <br/>
                        Finalità del Trattamento<br/><br/>
                        Le immagini e i video raccolti durante il festival saranno utilizzati esclusivamente per:
                        <br/>
                        Documentazione dell'evento: Creazione di un archivio fotografico e video dell'evento a scopo
                        informativo e promozionale.Pubblicazione sui canali ufficiali del festival: Condivisione sui
                        siti web, social media e altri canali di comunicazione del festival.Materiale promozionale:
                        Utilizzo in materiale promozionale per future edizioni del festival.
                        Ambito di Applicazione
                        La presente policy si applica a tutte le persone che partecipano al festival, compresi artisti,
                        espositori, volontari e pubblico.
                        <br/><br/>
                        Consenso<br/><br/>
                        Partecipando al festival, si acconsente implicitamente alla ripresa della propria immagine e
                        voce e alla loro successiva pubblicazione e diffusione nei modi e per le finalità sopra
                        indicate.
                        <br/><br/>
                        Diritti degli Interessati<br/><br/>
                        In qualsiasi momento, è possibile esercitare i propri diritti previsti dal Regolamento UE
                        2016/679 (GDPR), tra cui:
                        <br/>
                        Diritto di accesso: Richiedere informazioni sul trattamento dei propri dati.
                        <br/>
                        Diritto di rettifica: Chiedere la correzione di dati errati o incompleti.
                        <br/>
                        Diritto alla cancellazione: Richiedere la cancellazione dei dati, nei casi previsti dalla legge.
                        <br/>
                        Diritto di opposizione: Opporsi al trattamento dei dati per motivi legittimi.
                        <br/><br/>
                        Limitazione del Trattamento<br/>
                        Il festival si impegna a trattare le immagini e i video in modo rispettoso della dignità delle
                        persone ritratte. Non saranno pubblicate immagini che possano ledere la reputazione o la privacy
                        degli interessati.
                        <br/><br/>
                        Minori<br/>
                        Per i minori di anni 16, il consenso alla pubblicazione delle immagini deve essere prestato o
                        autorizzato da chi esercita la responsabilità genitoriale.
                        <br/><br/>
                        Contatti<br/>
                        Per esercitare i propri diritti o per qualsiasi altra informazione, è possibile contattare il
                        responsabile del trattamento all'indirizzo runay.chaka@gmail.com.
                        <br/><br/>
                        Diffusione da parte di terzi<br/>
                        Nonostante le misure adottate dal festival, non è possibile garantire che le immagini e i video
                        pubblicati non vengano ripresi e diffusi da terzi.
                        <br/><br/>
                        Modifiche alla policy<br/>
                        La presente policy può essere soggetta a modifiche. Si invita a consultare periodicamente la
                        versione aggiornata sul sito web del festival.
                        </p>
                    </div>
                    <label style="margin-top:10px;">
                        <input type="checkbox" name="policy" required>
                        Dichiaro di aver letto e accettato la policy
                    </label>
                </div>
            <div>
                <label>Restrizioni</label>
                <div class="regolamento-box">
                    <p>
                        Prima di proseguire con la prenotazione, ti ricordiamo le restrizioni che utilizziamo durante il festival:
                        <br/>
                        1 - durante il festival è vietato l'uso di alcolici o di altre sostanze che modificano lo stato psicofisico
                        <br/>
                        2 - al festival non sono ammessi animali domestici
                    </p>
                </div>
                <label style="margin-top:10px;">
                    <input type="checkbox" name="restrizioni" required>
                    Dichiaro di aver letto e accettato le restrizioni
                </label>
            </div>
            <div>
                <label style="margin-top:10px;">
                    <input type="checkbox" name="restrizioni" required>
                    Confermo la volontà di registrarti all'Associazione Agape ETS.
                </label>
            </div>
                <input class="bottone-partecipa-menu" type="submit" value="Conferma Registrazione">
            </form>
            </p>

        </div>

    </section>
</main>

<footer id="footer" class="footer light-background">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-6 mb-3 mb-md-0">
                <div class="widget">
                    <h2 class="widget-heading">About Us</h2>
                    <p class="mb-3">
                        Estasia è un Progetto sulle Relazioni Autentiche, l'Intimità e la Sessualità Cosciente.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-36 pl-lg-5">
                <div class="widget">
                    <h3 class="widget-heading">Social</h3>
                    <ul class="list-unstyled social-icons light mb-3">
                        <!--
          <li>
            <a href="#"><span class="bi bi-facebook"></span></a>
          </li>
          -->
                        <li>
                            <a href="https://www.instagram.com/estasialab/" target="_blank"><span
                                    class="bi bi-instagram"></span></a>
                        </li>
                    </ul>
                </div>


            </div>
        </div>

        <div class="copyright d-flex flex-column flex-md-row align-items-center justify-content-md-between">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">Estasia</strong> <span>All Rights
                        Reserved</span></p>
            <!--
            <div class="credits">
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> Distributed By <a
                    href="https://themewagon.com">ThemeWagon</a>
            </div>
            -->
        </div>
    </div>
</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
        class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<!--
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
-->
<!-- Main JS File -->
<script src="assets/js/main.js"></script>

<script type="text/javascript">
    var load = 0;

    document.getElementById('gForm').onload = function () {
        /*Execute on every reload on iFrame*/
        load++;
        if (load > 1) {
            /*Second reload is a submit*/
            document.location = "https://www.estasiafest.org/contocorrente.html";
        }
    }
</script>

</body>

</html>