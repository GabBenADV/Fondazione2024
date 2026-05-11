
<?php defined('_VALID_PHP') or exit('Oops! You’re not supposed to be here.'); ?>
<?php
    // if(!isset($_GET['userData']))
    //     die("Missing parameter!");
    $_GET['userData'] = base64_encode(json_encode(['name' => 'Matteo Pallanza', 'email' => 'matteo.pallanza@adverteaser.com']));
    $userData = json_decode(base64_decode($_GET['userData']), true);
?>

<style>
    #confirmParticipation {
        font-family: 'Poppins', sans-serif;
        background-color: #fff;
        color: #1D71B8;
        text-transform: uppercase;
        font-size: 1.75rem;
        font-weight: 800;
        padding: 5px 10px;
        border: none;
    }
</style>

<div class="container wrap-content mt-5 p-5 pe-lg-4">
    <div class="row row-content ms-lg-5" id="formContainer">
        <div class="col-12 mb-4 mb-lg-0">
            <h1>Buongiorno <strong><?= $userData['name'] ?></strong>!</h1>
        </div>
        <div class="col-12 mb-4 mb-lg-0">
            <button id="confirmParticipation">Conferma partecipazione</button>
        </div>
        <div class="border-white mt-4"></div>
    </div>
</div>

<script>
$(document).ready(function() {

    $('html, body').animate({
        scrollTop: $("#formContainer").offset().top
    }, 800);

    $("#confirmParticipation").on("click", function(e) {
        e.preventDefault(); // evita eventuali comportamenti predefiniti (es. submit)

        $.ajax({
            url: "dispatcher.ajax.php",
            type: "POST",
            data: {
                name: "<?= $userData['name'] ?>",
                email: "<?= $userData['email'] ?>",
                req: "evento2025"
                action: "confirmParticipation"
            },
            success: function(response) {
                console.log("Risposta dal server:", response);
                alert("Partecipazione confermata!");
            },
            error: function(xhr, status, error) {
                console.error("Errore:", error);
                alert("Si è verificato un errore durante la conferma.");
            }
        });
    });
});
</script>