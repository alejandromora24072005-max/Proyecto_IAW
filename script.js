document.addEventListener('DOMContentLoaded', function() {
      const dropdown = document.querySelector('.dropdown');
      const trigger = document.querySelector('.dropdown-trigger');
      const menu = document.querySelector('.dropdown-menu');
      
      console.log('Dropdown elements:', { dropdown, trigger, menu });
      
      if (trigger && menu) {
        // Abrir/cerrar al hacer clic en "Operaciones"
        trigger.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          
          dropdown.classList.toggle('active');
          
          // Cerrar otros dropdowns si los hubiera
          document.querySelectorAll('.dropdown.active').forEach(otherDropdown => {
            if (otherDropdown !== dropdown) {
              otherDropdown.classList.remove('active');
            }
          });
        });
        
        // Cerrar al hacer clic fuera
        document.addEventListener('click', function(e) {
          if (!dropdown.contains(e.target)) {
            dropdown.classList.remove('active');
          }
        });
        
        // Cerrar con Escape
        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape') {
            dropdown.classList.remove('active');
          }
        });
        
        // Cerrar al seleccionar una opción
        menu.addEventListener('click', function(e) {
          if (e.target.classList.contains('dropdown-item')) {
            setTimeout(() => {
              dropdown.classList.remove('active');
            }, 100);
          }
        });
      }
    });