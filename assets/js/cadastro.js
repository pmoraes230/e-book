// VALIDAÇÃO VISUAL (SEM BLOQUEAR FORM)
document.addEventListener('DOMContentLoaded', function() {
    
    // CONFIRMAR SENHA EM TEMPO REAL
    document.getElementById('confirmar_senha').addEventListener('input', function() {
        const senha = document.getElementById('senha').value;
        const confirmar = this.value;
        const status = document.getElementById('senhaStatus');
        
        if (confirmar === '') {
            status.textContent = '';
            status.className = 'senha-status';
            return;
        }
        
        if (senha === confirmar) {
            status.textContent = '✓ Senhas iguais';
            status.className = 'senha-status valid';
            this.classList.add('valid');
            this.classList.remove('invalid');
        } else {
            status.textContent = '✗ Senhas diferentes';
            status.className = 'senha-status invalid';
            this.classList.add('invalid');
            this.classList.remove('valid');
        }
    });

    // MOSTRAR/OCULTAR SENHA
    window.toggleSenha = function() {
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

    // EFEITO LOADING NO SUBMIT (SEM BLOQUEAR)
    document.getElementById('cadastroForm').addEventListener('submit', function(e) {
        // ✅ NÃO USA e.preventDefault() - DEIXA ENVIAR!
        
        const btn = document.getElementById('btnCadastrar');
        const btnText = document.querySelector('.btn-text');
        const btnLoading = document.querySelector('.btn-loading');
        
        // Mostrar loading
        btn.disabled = true;
        btnText.style.display = 'none';
        btnLoading.style.display = 'inline';
        
        // ✅ FORMULÁRIO ENVIA NORMALMENTE PARA PHP!
    });

    // FECHAR ALERTAS
    window.fecharAlerta = function(id) {
        const alerta = document.getElementById(id);
        if (alerta) {
            alerta.style.animation = 'slideDown 0.3s ease reverse';
            setTimeout(() => {
                alerta.remove();
            }, 300);
        }
    }

    // EFEITOS VISUAIS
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
});