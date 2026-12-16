<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Projeto</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="/htdocs/site_pessoal/public/css/form.css">
</head>

<body>
    <?php
    $id = $id ?? ($projeto?->getId() ?? '');
    $nome_projeto = $nome_projeto ?? ($projeto?->getNomeProjeto() ?? '');
    $imagem = $imagem ?? ($projeto?->getImagem() ?? '');
    $urlProjeto = $urlProjeto ?? ($projeto?->getUrlProjeto() ?? '');
    $urlGitHub = $urlGitHub ?? ($projeto?->getUrlGitHub() ?? '');
    $descricao_projeto = $descricao_projeto ?? ($projeto?->getDescricaoProjeto() ?? '');
    ?>

    <main class="main-content form-page">
        <header class="form-intro">
            <span class="form-eyebrow">CADASTRO DE PROJETOS</span>
            <h1><?= !empty($id) ? 'Editar Projeto' : 'Cadastrar Projeto' ?></h1>
            <p>Informações principais exibidas na página inicial do portfólio</p>
            <span class="form-intro-line" aria-hidden="true"></span>
        </header>

        <form action="/htdocs/site_pessoal/index.php?resource=projetos&action=store" method="POST"
            enctype="multipart/form-data" class="projeto-form-card">
            <?php if (!empty($id)): ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>

            <div class="form-group form-group-full">
                <label for="imagem">Imagem</label>
                <input type="file" id="imagem" name="imagem" accept="image/jpeg,image/png,image/webp,image/gif">
                <?php if (!empty($imagem)): ?>
                    <div class="imagem-atual-preview">
                        <img src="<?= htmlspecialchars((string) $imagem, ENT_QUOTES, 'UTF-8') ?>" alt="Imagem do projeto">
                        <span>Imagem atual carregada. Envie um novo arquivo apenas se quiser substituir.</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-grid">
                <div class="form-group form-group-full">
                    <label for="nome_projeto">Nome do projeto *</label>
                    <input type="text" id="nome_projeto" name="nome_projeto"
                        value="<?= htmlspecialchars((string) $nome_projeto, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Ex: Calculadora" required>
                </div>

                <div class="form-group">
                    <label for="urlGitHub">URL do GitHub</label>
                    <div class="input-group">
                        <span class="input-group-text">https://</span>
                        <input type="text" class="form-control" id="urlGitHub" name="urlGitHub"
                            placeholder="Ex: github.com/usuario/projeto"
                            value="<?= htmlspecialchars((string) $urlGitHub, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="urlProjeto">URL do Projeto</label>
                    <div class="input-group">
                        <span class="input-group-text">https://</span>
                        <input type="text" class="form-control" id="urlProjeto" name="urlProjeto"
                            placeholder="Ex: projeto.com.br"
                            value="<?= htmlspecialchars((string) $urlProjeto, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-group form-group-full">
                    <label for="descricao_projeto">Descrição *</label>
                    <textarea id="descricao_projeto" name="descricao_projeto" rows="4"
                        placeholder="Descrição do projeto e tecnologias usadas..."
                        required><?= htmlspecialchars((string) $descricao_projeto, ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <a href="/htdocs/site_pessoal/index.php?resource=perfil" class="btn-form-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Voltar
                </a>
                <button type="submit" class="btn-form-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Salvar Projeto
                </button>
            </div>
        </form>
    </main>
</body>

</html>