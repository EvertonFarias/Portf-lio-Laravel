<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Projeto - Dashboard</title>
    <link rel="stylesheet" href="/css/form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <h1><i class="fas fa-project-diagram"></i> Novo Projeto</h1>
        <a href="{{ route('dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Voltar ao Dashboard
        </a>
    </header>

    <div class="container">
        <div class="form-card">
            <h2 class="form-title">
                <i class="fas fa-plus-circle"></i>
                Adicionar Projeto
            </h2>

            @if ($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <strong>Ops! Algo deu errado:</strong>
                        <ul class="error-list">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('projects.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="name">Nome do Projeto *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name') }}" 
                        placeholder="Ex: Sistema de Vendas, Portfolio Pessoal..."
                        required
                    >
                    <small>Digite o nome do seu projeto</small>
                </div>

                <div class="form-group">
                    <label for="icon">Ícone (Font Awesome) *</label>
                    <input 
                        type="text" 
                        id="icon" 
                        name="icon" 
                        value="{{ old('icon') }}" 
                        placeholder="Ex: fas fa-laptop-code, fas fa-mobile-alt..."
                        required
                        oninput="updateIconPreview()"
                    >
                    <small>Use classes do Font Awesome. Exemplos: fas fa-laptop-code, fas fa-mobile-alt, fas fa-database</small>
                    
                    <div class="icon-preview" id="iconPreview">
                        <i class="fas fa-question" id="previewIcon"></i>
                        <span>Preview do ícone aparecerá aqui</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Descrição *</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        placeholder="Descreva seu projeto, tecnologias utilizadas, funcionalidades principais..."
                        required
                    >{{ old('description') }}</textarea>
                    <small>Descreva as principais características e tecnologias do projeto</small>
                </div>

                <div class="form-group">
                    <label for="url">URL do Projeto (Demo/Live)</label>
                    <input 
                        type="url" 
                        id="url" 
                        name="url" 
                        value="{{ old('url') }}" 
                        placeholder="https://meusite.com.br"
                    >
                    <small>Link para a versão online do projeto (opcional)</small>
                </div>

                <div class="form-group">
                    <label for="github_url">URL do GitHub</label>
                    <input 
                        type="url" 
                        id="github_url" 
                        name="github_url" 
                        value="{{ old('github_url') }}" 
                        placeholder="https://github.com/usuario/projeto"
                    >
                    <small>Link para o repositório no GitHub (opcional)</small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Salvar Projeto
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateIconPreview() {
            const iconInput = document.getElementById('icon');
            const previewIcon = document.getElementById('previewIcon');
            const iconValue = iconInput.value.trim();
            
            if (iconValue) {
                previewIcon.className = iconValue;
            } else {
                previewIcon.className = 'fas fa-question';
            }
        }

        // Exemplos de ícones populares para projetos
        const iconExamples = [
            { keywords: ['web', 'site', 'website'], icon: 'fas fa-globe' },
            { keywords: ['mobile', 'app', 'aplicativo'], icon: 'fas fa-mobile-alt' },
            { keywords: ['api', 'backend'], icon: 'fas fa-server' },
            { keywords: ['dashboard', 'admin', 'painel'], icon: 'fas fa-tachometer-alt' },
            { keywords: ['ecommerce', 'loja', 'vendas'], icon: 'fas fa-shopping-cart' },
            { keywords: ['blog', 'cms'], icon: 'fas fa-blog' },
            { keywords: ['game', 'jogo'], icon: 'fas fa-gamepad' },
            { keywords: ['portfolio', 'portfólio'], icon: 'fas fa-user' },
            { keywords: ['chat', 'messenger'], icon: 'fas fa-comments' },
            { keywords: ['sistema', 'system'], icon: 'fas fa-laptop-code' }
        ];

        // Sugerir ícone baseado no nome do projeto
        document.addEventListener('DOMContentLoaded', function() {
            const iconInput = document.getElementById('icon');
            const nameInput = document.getElementById('name');
            
            nameInput.addEventListener('input', function() {
                const name = this.value.toLowerCase();
                const suggestion = iconExamples.find(item => 
                    item.keywords.some(keyword => name.includes(keyword))
                );
                
                if (suggestion && !iconInput.value) {
                    iconInput.value = suggestion.icon;
                    updateIconPreview();
                }
            });
        });
    </script>
</body>
</html>