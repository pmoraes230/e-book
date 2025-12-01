// CARRINHO COMPLETO
let carrinho = [];

function abrirCarrinho() {
    document.getElementById('carrinhoModal').classList.add('active');
    document.getElementById('carrinhoOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
    carregarCarrinho();
}

function fecharCarrinho() {
    document.getElementById('carrinhoModal').classList.remove('active');
    document.getElementById('carrinhoOverlay').classList.remove('active');
    document.body.style.overflow = '';
}

async function adicionarCarrinho(id, button) {
    console.log(' Adicionando livro ID:', id);
    
    try {
        const response = await fetch('carrinho.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ acao: 'adicionar', id_livro: id, quantidade: 1 })
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Animação do botão
            button.innerHTML = '✅ Adicionado!';
            button.style.background = '#10b981';
            button.style.color = 'white';
            button.disabled = true;
            
            setTimeout(() => {
                button.innerHTML = '➕ Adicionar';
                button.style.background = '';
                button.style.color = '';
                button.disabled = false;
            }, 2000);
            
            atualizarBadge(data.total_itens);
            mostrarToast('Livro adicionado ao carrinho!');
        } else {
            alert('❌ ' + (data.message || 'Erro ao adicionar'));
        }
    } catch (error) {
        console.error('💥 Erro:', error);
        alert('Erro de conexão: ' + error.message);
    }
}

async function carregarCarrinho() {
    try {
        const response = await fetch('carrinho.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ acao: 'listar' })
        });
        
        const data = await response.json();
        renderizarCarrinho(data);
    } catch (error) {
        console.error('Erro ao carregar carrinho:', error);
    }
}

function renderizarCarrinho(data) {
    const lista = document.getElementById('carrinhoLista');
    const total = document.getElementById('carrinhoTotal');
    const vazio = document.getElementById('carrinhoVazio');
    
    if (!data.itens || data.itens.length === 0) {
        lista.style.display = 'none';
        vazio.style.display = 'block';
        total.innerHTML = '';
        return;
    }
    
    lista.style.display = 'block';
    vazio.style.display = 'none';
    
    let html = '';
    data.itens.forEach(item => {
        const valor = (parseFloat(item.preco) * item.quantidade).toFixed(2);
        html += `
            <div class="carrinho-item" data-id="${item.id_item}">
                <div class="item-info">
                    <img src="${item.imagem || 'https://via.placeholder.com/60x80/4a148c/fff?text=Livro'}" alt="${item.titulo}">
                    <div>
                        <h4>${item.titulo}</h4>
                        <p class="autor">${item.autor}</p>
                        <p>R$ ${parseFloat(item.preco).toFixed(2).replace('.', ',')}</p>
                    </div>
                </div>
                <div class="item-controles">
                    <button onclick="alterarQuantidade(${item.id_item}, '-')">-</button>
                    <span>${item.quantidade}</span>
                    <button onclick="alterarQuantidade(${item.id_item}, '+')">+</button>
                </div>
                <div class="item-preco">R$ ${valor.replace('.', ',')}</div>
                <button class="remover" onclick="removerItem(${item.id_item})">×</button>
            </div>
        `;
    });
    
    lista.innerHTML = html;
    total.innerHTML = `
        <div class="total-linha">
            <span>Subtotal (${data.total_itens || 0} itens)</span>
            <span>R$ ${data.total ? data.total.toFixed(2).replace('.', ',') : '0,00'}</span>
        </div>
        <button class="btn-finalizar" onclick="irParaPagamento()">💳 Finalizar Compra</button>
    `;
}

async function removerItem(id_item) {
    if (!confirm('Remover este item do carrinho?')) return;
    
    try {
        const response = await fetch('carrinho.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ acao: 'remover', id_item })
        });
        const data = await response.json();
        if (data.success) {
            carregarCarrinho();
            atualizarBadge(data.total_itens);
            mostrarToast('🗑️ Item removido!');
        }
    } catch (error) {
        alert('Erro ao remover item');
    }
}

async function alterarQuantidade(id_item, operacao) {
    try {
        const response = await fetch('carrinho.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ acao: 'alterar', id_item, operacao })
        });
        const data = await response.json();
        if (data.success) {
            carregarCarrinho();
            atualizarBadge(data.total_itens);
        }
    } catch (error) {
        console.error('Erro ao alterar quantidade');
    }
}

function atualizarBadge(qtd) {
    const badge = document.getElementById('carrinhoBadge');
    if (badge) {
        badge.textContent = qtd || '';
        badge.style.display = qtd > 0 ? 'inline' : 'none';
    }
}

function irParaPagamento() {
    fecharCarrinho();
    window.location.href = 'pagamento.php';
}

function mostrarToast(mensagem) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = mensagem;
    document.getElementById('toastContainer').appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// ESC
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') fecharCarrinho();
});

// INICIALIZAÇÃO
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('btnAbrirCarrinho')) {
        fetch('carrinho.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ acao: 'listar' })
        })
        .then(r => r.json())
        .then(data => atualizarBadge(data.total_itens || 0))
        .catch(() => {});
    }
});