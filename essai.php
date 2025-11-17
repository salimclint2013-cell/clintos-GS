<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/izimodal/1.5.1/js/iziModal.min.js"></script>


<!-- Exemple de bouton déclencheur -->
<button id="openModal1">Ouvrir la modal</button>

<!-- Exemple de modal -->
<div id="myModal1">
    <!-- Contenu de la modal -->
    <p>Contenu de la modal ici</p>
</div>

<script>
    // Initialisation de la modal
    $(document).ready(function(){
        $("openModal").on("click", function(){
            $("maModal").iziModal('open');
        });

        $("maModal").iziModal();
    });
</script>
<script>
  // Fonction pour ouvrir la fenêtre modale
  function openModal1() {
        document.getElementById('myModal1').style.display = 'block';
    }

    // Fonction pour fermer la fenêtre modale
    function closeModal1() {
        document.getElementById('myModal1').style.display = 'none';
        window.location.reload();
    }  
 </script>  
