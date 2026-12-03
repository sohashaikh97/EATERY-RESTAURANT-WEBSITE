/* cancel form resubmission */
  if(window.history.replaceState){
   window.history.replaceState(null, null, window.location.href);
 }



  /* main navbar animation */
  const header = document.querySelector('.main-navbar');
  window.addEventListener('scroll', () => {

   if(window.scrollY >= 2){
    header.classList.add('scrolled');

   }
   else if(window.scrollY <= 50){
   header.classList.remove('scrolled');
   }

 } );
 




 

  
  

