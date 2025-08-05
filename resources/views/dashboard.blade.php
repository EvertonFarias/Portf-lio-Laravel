<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gerenciar Portfólio</title>
    <link rel="stylesheet" href="/css/dashboard.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <h1>Dashboard</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <i class="fas fa-sign-out-alt"></i> Sair
            </button>
        </form>
    </header>

    <main>
        <!-- Mensagens de sucesso -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Skills Section -->
        <section class="fade-in">
            <h2><i class="fas fa-code"></i> Habilidades</h2>
            <a href="{{ route('skills.create') }}">
                <i class="fas fa-plus"></i> Adicionar Habilidade
            </a>
            
            @if($skills->count() > 0)
                <ul>
                    @foreach ($skills as $skill)
                        <li>
                            <div class="item-header">
                                <i class="{{ $skill->icon }}"></i>
                                <strong>{{ $skill->name }}</strong>
                            </div>
                            
                            @if($skill->description)
                                <p>{{ $skill->description }}</p>
                            @endif
                            
                            <div class="actions">
                                <a href="{{ route('skills.edit', $skill->id) }}">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <form method="POST" action="{{ route('skills.destroy', $skill->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Tem certeza que deseja deletar esta habilidade?')">
                                        <i class="fas fa-trash"></i> Excluir
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="empty-state">
                    <i class="fas fa-code"></i>
                    <p>Nenhuma habilidade cadastrada ainda.</p>
                    <small>Adicione suas primeiras habilidades para começar!</small>
                </div>
            @endif
        </section>

        <!-- Projects Section -->
        <section class="fade-in">
            <h2><i class="fas fa-project-diagram"></i> Projetos</h2>
            <a href="{{ route('projects.create') }}">
                <i class="fas fa-plus"></i> Adicionar Projeto
            </a>
            
            @if($projects->count() > 0)
                <ul>
                    @foreach ($projects as $project)
                        <li>
                            <div class="item-header">
                                <i class="{{ $project->icon }}"></i>
                                <strong>{{ $project->name }}</strong>
                            </div>
                            
                            @if($project->description)
                                <p>{{ $project->description }}</p>
                            @endif
                            
                            @if($project->url || $project->github_url)
                                <div class="project-info">
                                    @if($project->url)
                                        <small><i class="fas fa-external-link-alt"></i> <a href="{{ $project->url }}" target="_blank">{{ $project->url }}</a></small>
                                    @endif
                                    @if($project->github_url)
                                        <small><i class="fab fa-github"></i> <a href="{{ $project->github_url }}" target="_blank">GitHub</a></small>
                                    @endif
                                </div>
                            @endif
                            
                            <div class="actions">
                                <a href="{{ route('projects.edit', $project->id) }}">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <form method="POST" action="{{ route('projects.destroy', $project->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Tem certeza que deseja deletar este projeto?')">
                                        <i class="fas fa-trash"></i> Excluir
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="empty-state">
                    <i class="fas fa-project-diagram"></i>
                    <p>Nenhum projeto cadastrado ainda.</p>
                    <small>Adicione seus primeiros projetos para começar!</small>
                </div>
            @endif
        </section>

        <!-- Stats Section (opcional) -->
        <section class="fade-in stats-section">
            <h2><i class="fas fa-chart-bar"></i> Estatísticas</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-code"></i>
                    <div class="stat-info">
                        <span class="stat-number">{{ $skills->count() }}</span>
                        <span class="stat-label">Habilidades</span>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-project-diagram"></i>
                    <div class="stat-info">
                        <span class="stat-number">{{ $projects->count() }}</span>
                        <span class="stat-label">Projetos</span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        // Adiciona animação de fade-in aos elementos
        document.addEventListener('DOMContentLoaded', function() {
            const fadeElements = document.querySelectorAll('.fade-in');
            fadeElements.forEach((element, index) => {
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });

        // Confirmação mais amigável para exclusão
        function confirmDelete(type, name) {
            return confirm(`Tem certeza que deseja deletar ${type} "${name}"?\n\nEsta ação não pode ser desfeita.`);
        }
    </script>
</body>
</html>