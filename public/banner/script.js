 // Função para fechar o banner com animação
 function closeBanner() {
    var banner = document.getElementById('banner');
    if (banner) {
      banner.style.top = '-80px';
      banner.style.opacity = '0';
      // Remove o banner após a animação (600ms)
      setTimeout(function() {
        banner.remove();
      }, 600);
    }
  }

  // Verifica se o banner já foi exibido
  if (!localStorage.getItem('bannerShown')) {
    // Marca que o banner já foi exibido (para as próximas visitas)
    localStorage.setItem('bannerShown', 'true');

    // Exibe o banner após 3 segundos
    setTimeout(function() {
      var banner = document.getElementById('banner');
      if (banner) {
        banner.style.top = '0';
        banner.style.opacity = '1';
      }
    }, 3000);

    // Fecha automaticamente o banner após 20 segundos
    setTimeout(function() {
      closeBanner();
    }, 20000);
  } else {
    // Se já foi exibido, remove imediatamente (ou não renderiza)
    var banner = document.getElementById('banner');
    if (banner) {
      banner.style.display = 'none';
    }
  }
