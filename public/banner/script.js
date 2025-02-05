// Função para exibir o banner com animação após 3 segundos
window.onload = function() {
    var banner = document.getElementById('banner');
    banner.style.transition = 'top 0.6s ease-in-out, opacity 0.6s ease'; // Definir transição no carregamento
    setTimeout(function() {
        banner.style.top = '0'; // Faz o banner deslizar para o topo com animação
        banner.style.opacity = '1'; // Torna o banner visível
    }, 3000); // Atraso de 3 segundos
};

// Função para fechar o banner com animação
function closeBanner() {
    var banner = document.getElementById('banner');
    banner.style.top = '-80px'; // Faz o banner deslizar para fora da tela
    banner.style.opacity = '0'; // Torna o banner invisível
}

setTimeout(function() {
    var banner = document.getElementById('banner');
    closeBanner();
    if (banner) {
        setTimeout(function(){
            banner.remove()
        }, 5000);
    }

}, 20000); // Atraso de 10 segundos para fechar o banner automaticamente
