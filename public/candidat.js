clickButton = function(e){
    e.preventDefault()
     const target = e.target.getAttribute('href')
    const suppTarget = e.target.getAttribute('hrefSupp')
    $.post( "ajaxRequest/tab.php", { matricule: target })
    .done(function( data ) {
      $("#candidates").html(data)
    });
     document.getElementById("matrCand").setAttribute('value',target)
    
}
   document.querySelectorAll('#btnC').forEach(a =>{
      a.addEventListener('click',clickButton)
   })