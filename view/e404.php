<?php if(isset($_GET['error'])):?>
<h1> <?= $_GET['error'] ?> </h1>
<?php else:?>
   <h1>page introuvable sur ce serveur</h1> 
<?php endif ?>