document.addEventListener('DOMContentLoaded', function() {
    
    const backToTopButton = document.createElement('button');
    backToTopButton.innerHTML = '&#8593;';
    backToTopButton.className = 'back-to-top';
    backToTopButton.title = 'Voltar ao topo';
    document.body.appendChild(backToTopButton);

    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTopButton.classList.add('visible');
        } else {
            backToTopButton.classList.remove('visible');
        }
    });

    backToTopButton.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    const expandableItems = document.querySelectorAll('.expansivel');
    expandableItems.forEach(item => {
        const link = item.querySelector('a');
        link.addEventListener('click', (e) => {
            e.preventDefault();
            item.classList.toggle('active');
            
            const subaba = item.querySelector('.subaba');
            if (item.classList.contains('active')) {
                subaba.style.maxHeight = subaba.scrollHeight + 'px';
                subaba.style.opacity = '1';
            } else {
                subaba.style.maxHeight = '0';
                subaba.style.opacity = '0';
            }
        });
    });

    const cards = document.querySelectorAll('.card');
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('visible');
                }, index * 100);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    cards.forEach(card => observer.observe(card));

    const contactForm = document.querySelector('form[action="processa_contato.php"]');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const nome = document.getElementById('nome');
            const email = document.getElementById('email');
            const mensagem = document.getElementById('mensagem');
            let isValid = true;

            [nome, email, mensagem].forEach(field => {
                field.style.borderColor = '';
            });

            if (nome.value.trim().length < 2) {
                nome.style.borderColor = '#e50914';
                isValid = false;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email.value)) {
                email.style.borderColor = '#e50914';
                isValid = false;
            }

            if (mensagem.value.trim().length < 10) {
                mensagem.style.borderColor = '#e50914';
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                showToast('Por favor, preencha todos os campos corretamente!', 'error');
            }
        });
    }

    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <span class="toast-icon">${type === 'success' ? '&#10004;' : '&#10008;'}</span>
            <span class="toast-message">${message}</span>
        `;
        
        toast.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: ${type === 'success' ? 'linear-gradient(135deg, #10b981, #059669)' : 'linear-gradient(135deg, #e50914, #b91c1c)'};
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            animation: slideIn 0.4s ease, fadeOut 0.4s ease 2.6s forwards;
            transform: translateX(120%);
        `;
        
        document.body.appendChild(toast);
        
        requestAnimationFrame(() => {
            toast.style.transform = 'translateX(0)';
        });

        setTimeout(() => {
            toast.remove();
        }, 3000);
    }

    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-15px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0) scale(1)';
        });
    });

    const header = document.querySelector('header');
    if (header && window.innerWidth <= 768) {
        const nav = document.querySelector('nav');
        const menuToggle = document.createElement('button');
        menuToggle.className = 'menu-toggle';
        menuToggle.innerHTML = '&#9776;';
        menuToggle.style.cssText = `
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            display: none;
        `;
        
        if (window.innerWidth <= 768) {
            menuToggle.style.display = 'block';
            nav.style.display = 'none';
        }
        
        header.querySelector('.cabecalhoindex').insertBefore(menuToggle, nav);
        
        menuToggle.addEventListener('click', () => {
            nav.style.display = nav.style.display === 'none' ? 'block' : 'none';
        });
    }

    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY;
        const body = document.body;
        
        if (body.classList.contains('imagemsecond')) {
            body.style.backgroundPosition = `center ${scrolled * 0.5}px`;
        }
    });
});

const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(120%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes fadeOut {
        from {
            opacity: 1;
        }
        to {
            opacity: 0;
        }
    }
    
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e50914, #b91c1c);
        color: white;
        border: none;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 5px 20px rgba(229, 9, 20, 0.4);
        transition: all 0.3s ease;
        opacity: 0;
        visibility: hidden;
        z-index: 9999;
    }
    
    .back-to-top.visible {
        opacity: 1;
        visibility: visible;
    }
    
    .back-to-top:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 30px rgba(229, 9, 20, 0.6);
    }
    
    .card {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .card.visible {
        opacity: 1;
        transform: translateY(0);
    }
    
    .subaba {
        max-height: 0;
        overflow: hidden;
        transition: all 0.4s ease;
        opacity: 0;
    }
    
    .subaba {
        max-height: 500px;
        opacity: 1;
    }
    
    @media (max-width: 768px) {
        .menu-toggle {
            display: block !important;
        }
        
        nav {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: rgba(34, 31, 31, 0.98);
            padding: 20px;
        }
        
        nav ul {
            flex-direction: column;
        }
    }
`;
document.head.appendChild(style);

