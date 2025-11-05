// Esperar a que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {
    // Referencias a elementos del DOM
    const actionBtn = document.getElementById('actionBtn');
    const message = document.getElementById('message');
    const incrementBtn = document.getElementById('incrementBtn');
    const decrementBtn = document.getElementById('decrementBtn');
    const counterDisplay = document.getElementById('counter');

    // Variable para el contador
    let counter = 0;

    // Array de mensajes aleatorios
    const messages = [
        '¡Excelente elección!',
        '¡Eso es increíble!',
        '¡Buen trabajo!',
        '¡Fantástico!',
        '¡Sigue así!',
        '¡Genial!',
        '¡Maravilloso!',
        '¡Perfecto!'
    ];

    // Función para obtener un mensaje aleatorio
    function getRandomMessage() {
        const randomIndex = Math.floor(Math.random() * messages.length);
        return messages[randomIndex];
    }

    // Función para actualizar el contador
    function updateCounter() {
        counterDisplay.textContent = counter;

        // Añadir animación al actualizar
        counterDisplay.style.transform = 'scale(1.2)';
        setTimeout(() => {
            counterDisplay.style.transform = 'scale(1)';
        }, 200);
    }

    // Función para mostrar mensaje
    function showMessage(text) {
        message.textContent = text;
        message.style.opacity = '0';

        // Forzar reflow para reiniciar la animación
        void message.offsetWidth;

        message.style.transition = 'opacity 0.5s ease';
        message.style.opacity = '1';
    }

    // Event listener para el botón de acción
    actionBtn.addEventListener('click', function() {
        const randomMessage = getRandomMessage();
        showMessage(randomMessage);

        // Efecto visual en el botón
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = 'scale(1)';
        }, 100);
    });

    // Event listener para incrementar el contador
    incrementBtn.addEventListener('click', function() {
        counter++;
        updateCounter();
    });

    // Event listener para decrementar el contador
    decrementBtn.addEventListener('click', function() {
        counter--;
        updateCounter();
    });

    // Añadir efecto de transición al contador
    counterDisplay.style.transition = 'transform 0.2s ease';

    // Efecto parallax suave en las cards (opcional)
    const cards = document.querySelectorAll('.card');

    document.addEventListener('mousemove', function(e) {
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;

        cards.forEach((card, index) => {
            const speed = (index + 1) * 2;
            const x = (mouseX - 0.5) * speed;
            const y = (mouseY - 0.5) * speed;

            card.style.transform = `translate(${x}px, ${y}px)`;
        });
    });

    // Resetear el efecto parallax cuando el mouse sale de la ventana
    document.addEventListener('mouseleave', function() {
        cards.forEach(card => {
            card.style.transform = 'translate(0, 0)';
        });
    });

    // Log de bienvenida en la consola
    console.log('%c¡Bienvenido a la página minimalista!', 'color: #3498db; font-size: 20px; font-weight: bold;');
    console.log('%cEsta página fue creada con HTML, CSS y JavaScript', 'color: #2c3e50; font-size: 14px;');
});
