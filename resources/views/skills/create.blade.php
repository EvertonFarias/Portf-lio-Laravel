<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Habilidade - Dashboard</title>
    <link rel="stylesheet" href="/css/form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <h1><i class="fas fa-code"></i> Nova Habilidade</h1>
        <a href="{{ route('dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Voltar ao Dashboard
        </a>
    </header>

    <div class="container">
        <div class="form-card">
            <h2 class="form-title">
                <i class="fas fa-plus-circle"></i>
                Adicionar Habilidade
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

            <form action="{{ route('skills.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="name">Nome da Habilidade *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name') }}" 
                        placeholder="Ex: JavaScript, PHP, React..."
                        required
                    >
                    <small>Digite o nome da tecnologia ou habilidade</small>
                </div>

                <div class="form-group">
                    <label for="icon">Ícone (Font Awesome) *</label>
                    <input 
                        type="text" 
                        id="icon" 
                        name="icon" 
                        value="{{ old('icon') }}" 
                        placeholder="Ex: fab fa-js-square, fas fa-code..."
                        required
                        oninput="updateIconPreview()"
                    >
                    <small>Use classes do Font Awesome. Exemplos: fab fa-html5, fab fa-css3-alt, fab fa-js-square</small>
                    
                    <div class="icon-preview" id="iconPreview">
                        <i class="fas fa-question" id="previewIcon"></i>
                        <span>Preview do ícone aparecerá aqui</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Descrição</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        placeholder="Descreva seu nível de conhecimento ou experiência com esta habilidade..."
                    >{{ old('description') }}</textarea>
                    <small>Campo opcional. Adicione detalhes sobre sua experiência com esta habilidade.</small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Salvar Habilidade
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

        // Exemplos de ícones populares
        const iconExamples = [
            { name: 'HTML', icon: 'fab fa-html5' },
            { name: 'CSS', icon: 'fab fa-css3-alt' },
            { name: 'JavaScript', icon: 'fab fa-js-square' },
            { name: 'PHP', icon: 'fab fa-php' },
            { name: 'Python', icon: 'fab fa-python' },
            { name: 'React', icon: 'fab fa-react' },
            { name: 'Vue', icon: 'fab fa-vuejs' },
            { name: 'Node.js', icon: 'fab fa-node-js' },
            { name: 'Laravel', icon: 'fab fa-laravel' },
            { name: 'Git', icon: 'fab fa-git-alt' }
        ];

        // Adicionar sugestões de ícones
        document.addEventListener('DOMContentLoaded', function() {
            const iconInput = document.getElementById('icon');
            const nameInput = document.getElementById('name');
            
            nameInput.addEventListener('input', function() {
                const name = this.value.toLowerCase();
                const suggestion = iconExamples.find(item => 
                    item.name.toLowerCase().includes(name) || 
                    name.includes(item.name.toLowerCase())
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