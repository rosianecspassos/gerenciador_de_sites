<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro | Cursos</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
    crossorigin="anonymous"></script>
  <link rel="stylesheet" href="/htdocs/site_pessoal/public/css/form.css">

  <style>
    .icon-picker-wrapper {
      position: relative;
    }

    .icon-picker-trigger {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 10px 14px;
      border: 1px solid #cfd8dc;
      border-radius: 8px;
      background-color: #ffffff;
      color: #232b2f;
      font-size: 0.88rem;
      font-family: inherit;
      cursor: pointer;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .icon-picker-trigger:hover,
    .icon-picker-trigger:focus {
      outline: none;
      border-color: #188ded;
      box-shadow: 0 0 0 3px rgba(24, 141, 237, 0.14);
    }

    .icon-picker-selected {
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }

    .icon-picker-badge {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background-color: rgba(24, 141, 237, 0.12);
      color: #188ded;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
      flex-shrink: 0;
    }

    .icon-picker-label {
      font-weight: 500;
      color: #232b2f;
    }

    .icon-picker-dropdown {
      display: none;
      position: absolute;
      top: calc(100% + 6px);
      left: 0;
      right: 0;
      z-index: 50;
      background-color: #ffffff;
      border: 1px solid #cfd8dc;
      border-radius: 10px;
      padding: 10px;
      box-shadow: 0 10px 25px rgba(35, 43, 47, 0.12);
      grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
      gap: 8px;
      max-height: 240px;
      overflow-y: auto;
    }

    .icon-picker-dropdown.is-open {
      display: grid;
    }

    .icon-option-btn {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 8px 10px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      background-color: #f8fafc;
      color: #232b2f;
      font-size: 0.8rem;
      font-family: inherit;
      text-align: left;
      cursor: pointer;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .icon-option-btn i {
      font-size: 1rem;
      color: #188ded;
      width: 18px;
      text-align: center;
      flex-shrink: 0;
    }

    .icon-option-btn:hover {
      background-color: #eef6ff;
      border-color: #188ded;
    }

    .icon-option-btn.is-active {
      background-color: #188ded;
      border-color: #188ded;
      color: #ffffff;
    }

    .icon-option-btn.is-active i {
      color: #ffffff;
    }
  </style>
</head>

<body>
  <?php
  $id = $id ?? ($curso?->getId() ?? '');
  $nome_curso = $nome_curso ?? ($curso?->getNomeCurso() ?? '');
  $nome_instituicao = $nome_instituicao ?? ($curso?->getNomeInstituicao() ?? '');
  $descricao_curso = $descricao_curso ?? ($curso?->getDescricaoCurso() ?? '');
  $certificacao = $certificacao ?? ($curso?->getCertificacao() ?? '');

  $opcoesIcones = [
      ['classe' => 'fa-solid fa-book-open',   'nome' => 'Estudo / Livro'],
      ['classe' => 'fa-brands fa-linux',     'nome' => 'Linux'],
      ['classe' => 'fa-solid fa-database',    'nome' => 'Banco de Dados'],
      ['classe' => 'fa-solid fa-desktop',     'nome' => 'Computador'],
      ['classe' => 'fa-solid fa-code',        'nome' => 'Programação'],
      ['classe' => 'fa-solid fa-mobile-alt',  'nome' => 'Mobile'],
      ['classe' => 'fa-brands fa-html5',     'nome' => 'HTML5'],
      ['classe' => 'fa-solid fa-chart-pie',   'nome' => 'Gráfico / Dados'],
      ['classe' => 'fa-solid fa-bullseye',    'nome' => 'Marketing'],
      ['classe' => 'fa-solid fa-graduation-cap', 'nome' => 'Certificado'],
  ];

  $iconeAtual = trim((string) ($icone ?? ($curso?->getIcone() ?? '')));
  if ($iconeAtual === '') {
      $iconeAtual = $opcoesIcones[0]['classe'];
  }

  $nomeIconeAtual = 'Ícone selecionado';
  foreach ($opcoesIcones as $op) {
      if ($op['classe'] === $iconeAtual) {
          $nomeIconeAtual = $op['nome'];
          break;
      }
  }
  ?>

  <main class="main-content form-page">
    <header class="form-intro">
      <span class="form-eyebrow">CURSOS E CERTIFICAÇÕES</span>
      <h1><?= !empty($id) ? 'Editar Curso' : 'Cadastrar Curso' ?></h1>
      <p>Informações de cursos e certificados</p>
      <span class="form-intro-line" aria-hidden="true"></span>
    </header>

    <form action="/htdocs/site_pessoal/index.php?resource=cursos&action=store" method="POST"
      class="curso-form-card">
      <?php if (!empty($id)): ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
      <?php endif; ?>

      <div class="form-grid">
        <div class="form-group">
          <label for="icone">Selecionar Ícone *</label>
          <input type="hidden" id="icone" name="icone"
            value="<?= htmlspecialchars($iconeAtual, ENT_QUOTES, 'UTF-8') ?>" required>

          <div class="icon-picker-wrapper" id="iconPicker">
            <button type="button" class="icon-picker-trigger" id="iconPickerTrigger" aria-expanded="false">
              <span class="icon-picker-selected">
                <span class="icon-picker-badge">
                  <i id="iconPreviewIcon" class="<?= htmlspecialchars($iconeAtual, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
                </span>
                <span class="icon-picker-label" id="iconPreviewLabel">
                  <?= htmlspecialchars($nomeIconeAtual, ENT_QUOTES, 'UTF-8') ?>
                </span>
              </span>
              <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
            </button>

            <div class="icon-picker-dropdown" id="iconPickerDropdown" role="listbox">
              <?php foreach ($opcoesIcones as $op): ?>
                <?php $ativo = ($op['classe'] === $iconeAtual); ?>
                <button type="button"
                  class="icon-option-btn <?= $ativo ? 'is-active' : '' ?>"
                  data-value="<?= htmlspecialchars($op['classe'], ENT_QUOTES, 'UTF-8') ?>"
                  data-label="<?= htmlspecialchars($op['nome'], ENT_QUOTES, 'UTF-8') ?>">
                  <i class="<?= htmlspecialchars($op['classe'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
                  <span><?= htmlspecialchars($op['nome'], ENT_QUOTES, 'UTF-8') ?></span>
                </button>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="nome_curso">Nome do Curso *</label>
          <input type="text" id="nome_curso" name="nome_curso"
            value="<?= htmlspecialchars((string) $nome_curso, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Ex: Pacote Office" required>
        </div>

        <div class="form-group">
          <label for="nome_instituicao">Instituição do Curso *</label>
          <input type="text" id="nome_instituicao" name="nome_instituicao"
            value="<?= htmlspecialchars((string) $nome_instituicao, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Ex: Atual Informática" required>
        </div>

        <div class="form-group">
          <label for="certificacao">Nome da Certificação</label>
          <input type="text" id="certificacao" name="certificacao"
            value="<?= htmlspecialchars((string) $certificacao, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Ex: ISO">
        </div>

        <div class="form-group form-group-full">
          <label for="descricao_curso">Descrição do Curso *</label>
          <textarea id="descricao_curso" name="descricao_curso"
            placeholder="Ex: Word, Excel e PowerPoint avançados" required><?= htmlspecialchars((string) $descricao_curso, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
      </div>

      <div class="form-actions">
        <a href="/htdocs/site_pessoal/index.php?resource=perfil" class="btn-form-secondary">
          <i class="fa-solid fa-arrow-left"></i> Voltar
        </a>
        <button type="submit" class="btn-form-primary">
          <i class="fa-solid fa-floppy-disk"></i> Salvar
        </button>
      </div>
    </form>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const picker = document.getElementById('iconPicker');
      const trigger = document.getElementById('iconPickerTrigger');
      const dropdown = document.getElementById('iconPickerDropdown');
      const hiddenInput = document.getElementById('icone');
      const previewIcon = document.getElementById('iconPreviewIcon');
      const previewLabel = document.getElementById('iconPreviewLabel');
      const options = dropdown.querySelectorAll('.icon-option-btn');

      trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = dropdown.classList.toggle('is-open');
        trigger.setAttribute('aria-expanded', String(isOpen));
      });

      options.forEach((btn) => {
        btn.addEventListener('click', () => {
          const val = btn.dataset.value || '';
          const label = btn.dataset.label || '';

          hiddenInput.value = val;
          previewIcon.className = val;
          previewLabel.textContent = label;

          options.forEach((item) => item.classList.remove('is-active'));
          btn.classList.add('is-active');

          dropdown.classList.remove('is-open');
          trigger.setAttribute('aria-expanded', 'false');
        });
      });

      document.addEventListener('click', (e) => {
        if (!picker.contains(e.target)) {
          dropdown.classList.remove('is-open');
          trigger.setAttribute('aria-expanded', 'false');
        }
      });
    });
  </script>
</body>

</html>