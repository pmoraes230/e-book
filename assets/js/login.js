// FUNÇÕES DO LOGIN
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const btn = document.getElementById('btnEntrar');
    const btnText = document.querySelector('.btn-text');
    const btnLoading = document.querySelector('.btn-loading');
    
    // Mostrar loading
    btn.disabled = true;
    btnText.style.display = 'none';
    btnLoading.style.display = 'inline';
    
    // Simular delay da requisição
    setTimeout(() => {
        // Enviar formulário (PHP já processa)
        this.submit();
    }, 1000);
});

// MOSTRAR/OCULTAR SENHA
function toggleSenha() {
    const senhaInput = document.getElementById('senha');
    const toggleIcon = document.getElementById('toggleSenha');
    
    if (senhaInput.type === 'password') {
        senhaInput.type = 'text';
        toggleIcon.src = 'https://img.icons8.com/emoji/48/locked.png';
    } else {
        senhaInput.type = 'password';
        toggleIcon.src = 'https://img.icons8.com/emoji/48/unlocked.png';
    }
}

// MODAL ESQUECI SENHA
function mostrarEsqueciSenha() {
    document.getElementById('modalEsqueci').style.display = 'block';
}

function fecharModal() {
    document.getElementById('modalEsqueci').style.display = 'none';
}

// FECHAR ALERTAS
function fecharAlerta(id) {
    const alerta = document.getElementById(id);
    alerta.style.animation = 'slideDown 0.3s ease reverse';
    setTimeout(() => {
        alerta.remove();
    }, 300);
}

// FECHAR MODAL CLICANDO FORA
window.onclick = function(event) {
    const modal = document.getElementById('modalEsqueci');
    if (event.target === modal) {
        fecharModal();
    }
}

// FORM ESQUECI SENHA
document.getElementById('formEsqueci').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('✅ Link de recuperação enviado para seu email!');
    fecharModal();
});

// EFEITO DE ANIMACAO NOS INPUTS
document.querySelectorAll('input').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
    });
    
    input.addEventListener('blur', function() {
        if (!this.value) {
            this.parentElement.classList.remove('focused');
        }
    });
});