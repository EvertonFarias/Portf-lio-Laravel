<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Portfólio - Everton Farias</title>
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="{{ asset('assets/icons/favicon.ico') }}" type="image/x-icon">
</head>
<body>
    <header>
        <abbr title="menu"><i class="fa-solid fa-bars"></i></abbr>
        <nav id="menu-overlay">
            <ul>
                <li><a href="#about">Sobre</a></li>
                <li><a href="#skills">Habilidades</a></li>
                <li><a href="#projects">Projetos</a></li>
                <li><a href="#contact">Contato</a></li>
            </ul>
        </nav>
        <h1>Meu Portfólio</h1>
    </header>
    
    <main>
        <section id="intro hidden" class="hidden">
            <div id="profile">
                <img src="{{ asset('assets/image/profile.png') }}" alt="Foto de perfil de Everton Farias">
            </div>
            <div id="info">
                <h2>Everton Farias</h2>
                <p>Desenvolvedor Fullstack</p>
                <div id="icons">
                    <a href="https://www.linkedin.com/in/everton-farias-452b84277?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank" rel="noopener">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="https://www.instagram.com/everton.f4rias/" target="_blank" rel="noopener">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://github.com/EvertonFarias/" target="_blank" rel="noopener">
                        <i class="fa-brands fa-github"></i>
                    </a>
                </div>
            </div>
            <div>
                <a href="https://wa.me/5582982104449" target="_blank" rel="noopener">
                    <button class="btn" id="zap">
                        <i class="fa-brands fa-whatsapp"></i> Vamos Conversar!
                    </button>
                </a>
            </div>
        </section>

        <section id="about" class="hidden">
            <h2>Sobre Mim</h2>
            <p>
                Olá, me chamo <span>Everton</span>, tenho 22 anos e estou no 8° período do curso de Ciência da Computação no Centro Universitário de Maceió (UNIMA). 
                Durante minha trajetória acadêmica e profissional, adquiri experiência prática em diversas tecnologias, como Java, JavaScript, PHP, Python, HTML, CSS, Quarkus, Laravel e SQL, 
                além de ferramentas como Git, GitHub, GitLab e Trello. 
                Sempre em busca de desafios, meu objetivo é aprimorar minhas habilidades e aplicar meus conhecimentos em projetos que tragam soluções eficientes e inovadoras.
            </p>
        </section>

        <section id="skills" class="hidden">
            <h2>Habilidades</h2>
            <div id="skills-content">
                @forelse($skills as $skill)
                    <div class="skills">
                        <i class="{{ $skill->icon }}"></i>
                        <span>{{ $skill->name }}</span>
                    </div>
                @empty
                    <p>Nenhuma habilidade cadastrada ainda.</p>
                @endforelse
            </div>
        </section>

        <section id="projects" class="hidden">
            <h2>Meus Projetos</h2>
            <div class="projects">
                @forelse($projects as $project)
                    <div class="project-card">
                        <div>
                            <i class="{{ $project->icon }}"></i>
                            <h3>{{ $project->name }}</h3>
                            <p>{{ $project->description }}</p>
                        </div>
                        
                        @if($project->url)
                            <a href="{{ $project->url }}" target="_blank" rel="noopener">Testar Projeto</a>
                        @endif
                        
                        @if($project->repository)
                            <a href="{{ $project->repository }}" target="_blank" rel="noopener">Ver no GitHub</a>
                        @endif
                    </div>
                @empty
                    <p>Nenhum projeto cadastrado ainda.</p>
                @endforelse
            </div>
        </section>

        <section id="contact" class="hidden">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        <section id="contact" class="hidden">
            <button class="btn" id="btn-email"><i class="fa-solid fa-envelope"></i> Me envie um email </button>
            <div id="form-hidden">
                <form action="https://formspree.io/f/xzzbqdlg" method="POST">
                    <label for="name">Nome:</label>
                    <input type="text" id="name" name="name" placeholder="Seu Nome" required>
                    <label for="email">Seu Email:</label>
                    <input type="email" id="email" name="email" placeholder="Seu Email" required>
                    <label for="message">Mensagem:</label>
                    <textarea id="message" name="message" placeholder="Sua Mensagem" rows="5" required></textarea>
                    <button type="submit">Enviar</button>
                </form>
                <p>* Seu e-mail será enviado diretamente para mim através do Formspree.</p>
            </div>
        </section>
        
    </main>

    <script src="script.js"></script>
</body>
</html>
