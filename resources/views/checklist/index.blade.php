@extends('layouts.app')

@section('content')
<div class="container">
    <header>
        <h1>🍼 Checklist do Enxoval do Bebê</h1>
        <p class="subtitle">Organize suas compras por prioridade • Nascimento previsto para Março 2025</p>
    </header>

    <div class="stats">
        <div class="stat-card total">
            <span class="stat-number" id="total-items">0</span>
            <span class="stat-label">Total de Itens</span>
        </div>
        <div class="stat-card checked">
            <span class="stat-number" id="checked-items">0</span>
            <span class="stat-label">Já Comprados</span>
        </div>
        <div class="stat-card pending">
            <span class="stat-number" id="pending-items">0</span>
            <span class="stat-label">Faltam Comprar</span>
        </div>
    </div>

    @foreach(['urgent', 'essential', 'complementary'] as $priority)
        <div class="priority-section">
            <div class="priority-header {{ $checklist[$priority]['color'] }}">
                <span class="priority-icon">{{ $checklist[$priority]['icon'] }}</span>
                <div>
                    <h2>{{ $checklist[$priority]['title'] }}</h2>
                    <small>{{ $checklist[$priority]['subtitle'] }}</small>
                </div>
            </div>

            @foreach($checklist[$priority]['categories'] as $category)
                <div class="category">
                    <div class="category-title">{{ $category['name'] }}</div>
                    @foreach($category['items'] as $index => $item)
                        <div class="item">
                            <input
                                type="checkbox"
                                id="item-{{ $priority }}-{{ $loop->parent->index }}-{{ $index }}"
                                class="checklist-item"
                                {{ $item['in_cart'] ? 'checked' : '' }}
                            >
                            <label for="item-{{ $priority }}-{{ $loop->parent->index }}-{{ $index }}">
                                {{ $item['name'] }}
                                @if($item['in_cart'])
                                    <span class="in-cart">✓ NO CARRINHO</span>
                                @endif
                            </label>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    @endforeach

    <div class="tip">
        <strong>💡 Dica importante:</strong>
        Comece pelos itens URGENTES (principalmente roupinhas, itens de higiene e o bebê conforto).
        Os complementares podem esperar - muitas vezes você ganha de presente ou descobre que não precisa de tudo.
        Priorize qualidade sobre quantidade!
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Salvar estado no localStorage
    function saveCheckboxState() {
        const checkboxes = document.querySelectorAll('.checklist-item');
        const states = {};
        checkboxes.forEach((checkbox, index) => {
            states[checkbox.id] = checkbox.checked;
        });
        localStorage.setItem('checklistStates', JSON.stringify(states));
        updateStats();
    }

    // Carregar estado do localStorage
    function loadCheckboxState() {
        const savedStates = localStorage.getItem('checklistStates');
        if (savedStates) {
            const states = JSON.parse(savedStates);
            Object.keys(states).forEach(id => {
                const checkbox = document.getElementById(id);
                if (checkbox) {
                    checkbox.checked = states[id];
                }
            });
        }
        updateStats();
    }

    // Atualizar estatísticas
    function updateStats() {
        const checkboxes = document.querySelectorAll('.checklist-item');
        const total = checkboxes.length;
        const checked = document.querySelectorAll('.checklist-item:checked').length;
        const pending = total - checked;

        document.getElementById('total-items').textContent = total;
        document.getElementById('checked-items').textContent = checked;
        document.getElementById('pending-items').textContent = pending;
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        loadCheckboxState();

        const checkboxes = document.querySelectorAll('.checklist-item');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', saveCheckboxState);
        });
    });
</script>
@endpush
