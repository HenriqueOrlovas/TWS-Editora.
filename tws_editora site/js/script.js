document.addEventListener('DOMContentLoaded', function(){
  // Menu mobile toggle
  const menuToggle = document.getElementById('menuToggle');
  const nav = document.querySelector('.nav');

  if(menuToggle && nav){
    menuToggle.addEventListener('click', ()=>{
      nav.classList.toggle('ativa'); // adiciona ou remove a classe ativa
    });
  }

  // FAQ toggle
  document.querySelectorAll('.pergunta').forEach(item=>{
    item.addEventListener('click', ()=> item.classList.toggle('ativa'));
  });

  
});
