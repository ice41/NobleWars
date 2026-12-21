<?php

namespace App\Updater;

/**
 * ============================================================
 *  ClientReleaseUpdater — atualização do lado CLIENTE via GitHub
 * ============================================================
 *
 * Atualiza apenas as PÁGINAS DO LADO CLIENTE (o pacote `new_engine_crip`:
 * app/Views, app/Config, public/..., CoreFetcher, etc.). O CORE do motor
 * (Controllers, Models, Core, Helpers, Services, Libraries) NÃO é atualizado
 * aqui — esse é servido encriptado pelo endpoint licenciado (fetch_core.php).
 *
 * MODELO DE ATUALIZAÇÃO:
 *   1. A versão disponível é a tag da release mais recente do GitHub.
 *   2. O updater descarrega o arquivo .tar.gz dessa tag:
 *        https://github.com/<repo>/archive/refs/tags/<tag>.tar.gz
 *      (ex.: Alpha-1.8.8.tar.gz). Não são exigidos manifest.json nem .sig.
 *   3. Extrai em streaming e calcula localmente o sha256 de cada ficheiro
 *      do cliente (app/ e public/, sem as pastas do core).
 *   4. Faz backup dos ficheiros atuais e só então aplica.
 *   5. Preserva sempre os ficheiros de configuração/dados do utilizador
 *      (lista configurável — ver $preserve).
 */
class ClientReleaseUpdater
{
    /** Versão deste ficheiro — aparece nas mensagens de erro para confirmar o upload. */
    public const BUILD = '4';

    /** @var array Configuração efetiva */
    private $cfg;

    /** @var callable|null Injeção para testes (fn(string $url, array $headers): ?string) */
    private $fetcher;

    /**
     * @param array $config Chaves:
     *   github_repo    'dono/repo' (obrigatório para check/latest)
     *   github_token   token opcional (aumenta o rate-limit da API)
     *   asset_prefix   prefixo dos assets (default 'new_engine_crip')
     *   root_path      raiz do motor (default: a pasta que contém app/ e public/)
     *   public_key_pem chave pública RSA (PEM) que assina os manifests
     *   state_file     ficheiro de estado (versão instalada)
     *   backup_dir     pasta de backups
     *   temp_root      pasta base para staging
     *   preserve       lista de caminhos/carpetas que NUNCA são sobrescritos
     *   fetcher        callable opcional para testes
     */
    public function __construct(array $config = [], ?callable $fetcher = null)
    {
        $root = $config['root_path'] ?? dirname(__DIR__, 2);

        $this->cfg = [
            'github_repo'    => $config['github_repo'] ?? (getenv('NOBLEWARS_GITHUB_REPO') ?: 'ice41/NobleWars'),
            'github_token'   => $config['github_token'] ?? (getenv('NOBLEWARS_GITHUB_TOKEN') ?: ''),
            'asset_prefix'   => $config['asset_prefix'] ?? 'new_engine_crip',
            'root_path'      => rtrim(str_replace('\\', '/', $root), '/'),
            'public_key_pem' => $config['public_key_pem'] ?? '',
            'state_file'     => $config['state_file'] ?? ($root . '/app/storage/client_update.json'),
            'backup_dir'     => $config['backup_dir'] ?? ($root . '/app/storage/client_backups'),
            'temp_root'      => $config['temp_root'] ?? ($root . '/app/storage/client_update_tmp'),
            'preserve'       => $config['preserve'] ?? [
                '.env',
                'public/configs/config.php',
                'app/Config/database.php',
                'app/Config/env.php',
                // Configuração/dados por instalação: a licença, as credenciais de
                // email/PayPal e os mundos (ligações a BD) NUNCA podem ser
                // substituídos por um update — senão a instalação do cliente
                // perde a sua licença, credenciais e bases de dados.
                'app/Config/license.php',
                'app/Config/mail.php',
                'app/Config/paypal.php',
                'app/Config/Worlds',
                'app/storage',
                'public/cache',
            ],
            'max_bytes'      => $config['max_bytes'] ?? 200 * 1024 * 1024, // 200 MB
            // Fallback quando a release não tem os 3 assets assinados: usar o
            // arquivo .tar.gz da tag do GitHub (ex.:
            // https://github.com/ice41/NobleWars/archive/refs/tags/Alpha-1.8.8.tar.gz).
            // Sem assinatura — apenas HTTPS + hashes calculados após extrair.
            'allow_unsigned_archive' => $config['allow_unsigned_archive'] ?? true,
            'archive_max_bytes'      => $config['archive_max_bytes'] ?? 600 * 1024 * 1024, // 600 MB
            'archive_prefixes'       => $config['archive_prefixes'] ?? ['app/', 'public/'],
            'archive_excluded'       => $config['archive_excluded'] ?? [
                'app/Controllers/',
                'app/Core/',
                'app/Helpers/',
                'app/Libraries/',
                'app/Models/',
                'app/Services/',
                // O próprio updater não se substitui pelo arquivo (a versão da
                // tag pode ser mais antiga e remover este fallback).
                'app/Updater/',
            ],
        ];

        $this->fetcher = $fetcher;
    }

    // ========================================================
    // ESTADO / VERSÃO
    // ========================================================

    /**
     * Versão atualmente instalada do cliente.
     *
     * Fontes consideradas (vence a numericamente mais recente; em empate,
     * prefere-se o rótulo do ficheiro de versão):
     *   1. app/Config/version.php  — carimbada no build que está no disco
     *   2. state_file              — versão gravada após uma atualização aplicada
     *   3. public/configs/config.php ($conf['version']) — config do cliente
     *
     * Sem este fallback, uma instalação feita "à mão" (sem client_update.json)
     * mostrava sempre 0.0.0, apesar de o motor ter uma versão bem definida.
     */
    public function installedVersion(): string
    {
        $candidates = [];

        // 1. Ficheiro de versão do pacote (fonte de verdade do que está instalado).
        $verFile = $this->cfg['root_path'] . '/app/Config/version.php';
        if (is_file($verFile)) {
            $v = @include $verFile;
            if (is_string($v) && trim($v) !== '') {
                $candidates['version_file'] = trim($v);
            }
        }

        // 2. Estado gravado pelo updater após aplicar uma atualização.
        $f = $this->cfg['state_file'];
        if (is_file($f)) {
            $data = json_decode((string) file_get_contents($f), true);
            if (is_array($data) && !empty($data['version'])) {
                $candidates['state'] = trim((string) $data['version']);
            }
        }

        // 3. Configuração do cliente ($conf['version']) — lida por regex, para
        //    não executar config.php (que faz require de database.php/mail.php).
        $cfgFile = $this->cfg['root_path'] . '/public/configs/config.php';
        if (is_file($cfgFile)) {
            $src = (string) file_get_contents($cfgFile);
            if (preg_match('/\$conf\s*\[\s*[\'"]version[\'"]\s*\]\s*=\s*[\'"]([^\'"]+)[\'"]/i', $src, $m)
                && trim($m[1]) !== '') {
                $candidates['config'] = trim($m[1]);
            }
        }

        if (empty($candidates)) {
            return '0.0.0';
        }

        // Escolher a mais recente; a ordem define o desempate (version_file > state > config).
        $best = null;
        foreach (['version_file', 'state', 'config'] as $key) {
            if (!isset($candidates[$key])) {
                continue;
            }
            if ($best === null || $this->isNewer($candidates[$key], $best)) {
                $best = $candidates[$key];
            }
        }

        return $best ?? '0.0.0';
    }

    /** Compara duas versões (semver-like, tolerante a sufixos). */
    public function isNewer(string $candidate, string $current): bool
    {
        return version_compare($this->normalizeVersion($candidate), $this->normalizeVersion($current), '>');
    }

    /**
     * Extrai a parte numérica de uma versão/tag para comparação.
     * Ex.: 'v1.2.0' -> '1.2.0'; 'Alpha-1.8.6.5' -> '1.8.6.5'; 'release-2.3' -> '2.3'.
     * Sem dígitos, devolve '0.0.0'.
     */
    private function normalizeVersion(string $v): string
    {
        if (preg_match('/(\d+(?:\.\d+)*)/', trim($v), $m)) {
            return $m[1];
        }
        return '0.0.0';
    }

    // ========================================================
    // GITHUB
    // ========================================================

    /**
     * Consulta a última release no GitHub. Devolve null se indisponível.
     *
     * Usa a lista de releases (e não /releases/latest) porque o projeto marca
     * as versões Alpha como *pre-release* — o endpoint "latest" ignora-as e
     * devolvia uma versão antiga.
     */
    public function latestRelease(): ?array
    {
        if ($this->cfg['github_repo'] === '') {
            return null;
        }

        $listUrl = 'https://api.github.com/repos/' . $this->cfg['github_repo'] . '/releases?per_page=10';
        $raw = $this->httpGet($listUrl, $this->githubHeaders());
        if ($raw !== null) {
            $list = json_decode($raw, true);
            if (is_array($list)) {
                foreach ($list as $rel) {
                    if (is_array($rel) && empty($rel['draft']) && !empty($rel['tag_name'])) {
                        return $rel;
                    }
                }
            }
        }

        // Fallback: endpoint "latest" (só releases finais).
        $url = 'https://api.github.com/repos/' . $this->cfg['github_repo'] . '/releases/latest';
        $raw = $this->httpGet($url, $this->githubHeaders());
        if ($raw === null) {
            return null;
        }
        $data = json_decode($raw, true);
        return is_array($data) ? $data : null;
    }

    /**
     * Verifica se há atualização. Devolve:
     *   ['installed','available','has_update','release','assets','asset_problem']
     *
     * 'asset_problem' é null quando os 3 assets estão presentes; caso contrário
     * traz uma mensagem pronta a mostrar ao administrador a explicar o que
     * falta na release (ex.: "a release existe mas não tem assets anexados").
     */
    public function check(): array
    {
        $installed = $this->installedVersion();
        $release = $this->latestRelease();
        $available = $release['tag_name'] ?? null;
        $assets = $this->resolveAssets($release);
        return [
            'installed'     => $installed,
            'available'     => $available,
            'has_update'    => $available !== null && $this->isNewer((string) $available, $installed),
            'release'       => $release,
            'assets'        => $assets,
            'archive'       => $this->archiveInfo($release),
            'asset_problem' => $this->assetProblem($release),
        ];
    }

    /** Encontra os 3 assets (tar.gz, manifest, signature) de uma release. */
    public function resolveAssets(?array $release): ?array
    {
        $out = $this->scanAssets($release);
        return ($out['tarball'] && $out['manifest'] && $out['signature']) ? $out : null;
    }

    /**
     * Varre os assets da release devolvendo sempre os 3 lugares (com null nos
     * que faltam), para se poder dizer exatamente o que está em falta.
     */
    private function scanAssets(?array $release): array
    {
        $out = ['tarball' => null, 'manifest' => null, 'signature' => null];
        if (!$release || empty($release['assets']) || !is_array($release['assets'])) {
            return $out;
        }
        $prefix = preg_quote($this->cfg['asset_prefix'], '/');
        foreach ($release['assets'] as $a) {
            $name = $a['name'] ?? '';
            $dl   = $a['browser_download_url'] ?? '';
            if ($name === '' || $dl === '') {
                continue;
            }
            if (preg_match('/^' . $prefix . '-.*\.tar\.gz$/', $name)) {
                $out['tarball'] = ['name' => $name, 'url' => $dl];
            } elseif (preg_match('/^' . $prefix . '-.*\.manifest\.json$/', $name)) {
                $out['manifest'] = ['name' => $name, 'url' => $dl];
            } elseif (preg_match('/^' . $prefix . '-.*\.manifest\.sig$/', $name)) {
                $out['signature'] = ['name' => $name, 'url' => $dl];
            }
        }
        return $out;
    }

    /**
     * Explica o que falta nos assets da release. Devolve null se estiver tudo OK.
     *
     * Distingue os casos que o administrador precisa de ver no ecrã:
     *   - não há release nenhuma;
     *   - a release existe mas não tem QUALQUER asset (o caso mais comum:
     *     a Release foi publicada sem anexar os ficheiros do build);
     *   - faltam apenas alguns assets.
     */
    public function assetProblem(?array $release): ?string
    {
        $tag = is_array($release) ? ($release['tag_name'] ?? null) : null;
        if ($tag === null) {
            return 'Não existe nenhuma release publicada no repositório ' . $this->cfg['github_repo'] . '.';
        }

        $assets = $this->scanAssets($release);
        if ($assets['tarball'] && $assets['manifest'] && $assets['signature']) {
            return null;
        }

        if (!$release || empty($release['assets']) || !is_array($release['assets'])) {
            return 'A release "' . $tag . '" existe mas não tem assets anexados. '
                . 'Anexa os 3 ficheiros gerados por scratch/build_client_release.php '
                . '(tar.gz + manifest.json + manifest.sig) à Release no GitHub.';
        }

        $missing = [];
        if (!$assets['tarball'])   { $missing[] = '.tar.gz'; }
        if (!$assets['manifest'])  { $missing[] = '.manifest.json'; }
        if (!$assets['signature']) { $missing[] = '.manifest.sig'; }

        return 'A release "' . $tag . '" tem assets incompletos — falta: ' . implode(', ', $missing) . '.';
    }

    // ========================================================
    // VERIFICAÇÃO
    // ========================================================

    /** Chave pública que assina as releases (embutida no cliente). */
    public function publicKey(): string
    {
        if ($this->cfg['public_key_pem'] !== '') {
            return $this->cfg['public_key_pem'];
        }
        $candidates = [
            $this->cfg['root_path'] . '/app/Config/release_public.pem',
            $this->cfg['root_path'] . '/app/Config/license_public.pem',
        ];
        foreach ($candidates as $f) {
            if (is_file($f)) {
                return (string) file_get_contents($f);
            }
        }
        return '';
    }

    /** Verifica a assinatura RSA (base64) de um manifest JSON. */
    public function verifyManifestSignature(string $manifestJson, string $signatureB64): bool
    {
        $publicKey = $this->publicKey();
        if ($publicKey === '' || !function_exists('openssl_verify')) {
            return false;
        }
        $sig = base64_decode(trim($signatureB64), true);
        if ($sig === false) {
            return false;
        }
        return openssl_verify($manifestJson, $sig, $publicKey, OPENSSL_ALGO_SHA256) === 1;
    }

    /**
     * Confirma que cada ficheiro extraído corresponde ao sha256 do manifest.
     * @return array Lista de caminhos com hash errado ou ausentes.
     */
    public function findChecksumMismatches(string $dir, array $manifestFiles): array
    {
        $bad = [];
        foreach ($manifestFiles as $rel => $hash) {
            $rel = $this->safeRelative((string) $rel);
            if ($rel === null) {
                $bad[] = (string) $rel;
                continue;
            }
            $file = $dir . '/' . $rel;
            if (!is_file($file) || !hash_equals((string) $hash, hash_file('sha256', $file))) {
                $bad[] = $rel;
            }
        }
        return $bad;
    }

    // ========================================================
    // STAGING
    // ========================================================

    /**
     * Descarrega, verifica e extrai a release mais recente para staging.
     * NÃO altera a instalação.
     *
     * @return array ['ok'=>bool,'error'=>?string,'dir'=>?string,'manifest'=>?array,'version'=>?string]
     */
    public function downloadAndStage(): array
    {
        // A ação é explícita (admin carregou no botão) e o pacote pode ter
        // centenas de MB: sem isto, o max_execution_time do PHP mata o pedido a
        // meio do download e o admin vê um erro sem explicação.
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $check = $this->check();
        if (empty($check['archive'])) {
            return $this->fail($check['asset_problem']
                ?? ('Não existe nenhuma release publicada no repositório ' . $this->cfg['github_repo'] . '.'));
        }

        // Fonte única: o arquivo .tar.gz da tag (ex.: Alpha-1.8.8.tar.gz).
        return $this->stageFromArchive($check['archive']);
    }

    /**
     * URL do arquivo .tar.gz de uma tag do GitHub (fonte sem assinatura).
     */
    public function archiveUrl(string $tag): string
    {
        return 'https://github.com/' . $this->cfg['github_repo']
            . '/archive/refs/tags/' . rawurlencode($tag) . '.tar.gz';
    }

    /**
     * Alternativa sem assinatura: a tag mais recente, se o fallback estiver ligado.
     */
    private function archiveInfo(?array $release): ?array
    {
        $tag = is_array($release) ? ($release['tag_name'] ?? null) : null;
        if (!is_string($tag) || $tag === '' || empty($this->cfg['allow_unsigned_archive'])) {
            return null;
        }
        return ['tag' => $tag, 'url' => $this->archiveUrl($tag)];
    }

    /**
     * Descarrega e extrai o arquivo da tag do GitHub (release sem assets).
     * O manifesto é calculado localmente (sha256) e só entram ficheiros do
     * cliente (app/ e public/, sem as pastas do core servido pelo servidor).
     */
    private function stageFromArchive(array $archive): array
    {
        $dir = $this->makeTempDir();
        if ($dir === null) {
            return $this->fail('Não foi possível criar pasta temporária.');
        }

        $tarPath = $dir . '/archive.tar.gz';
        if (!$this->downloadToFile($archive['url'], $tarPath, (int) $this->cfg['archive_max_bytes'], 1800)) {
            return $this->fail('Falha ao descarregar o arquivo da tag ' . $archive['tag'] . '.');
        }

        $extractDir = $dir . '/extract';
        @mkdir($extractDir, 0755, true);
        if (!class_exists('PharData') || !$this->extractTarGz($tarPath, $extractDir)) {
            return $this->fail('Não foi possível extrair o arquivo da tag ' . $archive['tag'] . '.');
        }

        // O GitHub embrulha tudo numa pasta <repo>-<tag>/
        $packageRoot = $this->findArchiveRoot($extractDir);
        $files = $this->buildArchiveManifest($packageRoot);
        if (empty($files)) {
            return $this->fail('O arquivo da tag ' . $archive['tag'] . ' não contém ficheiros do cliente (app/ ou public/).');
        }

        return [
            'ok' => true,
            'error' => null,
            'dir' => $packageRoot,
            'manifest' => [
                'version' => $archive['tag'],
                'source' => 'archive',
                'unsigned' => true,
                'count' => count($files),
                'files' => $files,
            ],
            'version' => $archive['tag'],
            'unsigned' => true,
            'source' => 'archive',
        ];
    }

    /** Raiz do pacote dentro da pasta extraída (pasta única do GitHub). */
    private function findArchiveRoot(string $extractDir): string
    {
        $entries = @scandir($extractDir) ?: [];
        $dirs = [];
        $hasFiles = false;
        foreach ($entries as $e) {
            if ($e === '.' || $e === '..') {
                continue;
            }
            $path = $extractDir . '/' . $e;
            if (is_dir($path)) {
                $dirs[] = $path;
            } else {
                $hasFiles = true;
            }
        }
        if (!$hasFiles && count($dirs) === 1) {
            return $dirs[0];
        }
        return $extractDir;
    }

    /** Manifesto (sha256) dos ficheiros do cliente dentro do arquivo. */
    private function buildArchiveManifest(string $root): array
    {
        $files = [];
        $root = rtrim(str_replace('\\', '/', $root), '/');
        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($it as $f) {
            if (!$f->isFile()) {
                continue;
            }
            $rel = ltrim(substr(str_replace('\\', '/', $f->getPathname()), strlen($root)), '/');
            $rel = $this->safeRelative($rel);
            if ($rel === null || !$this->isArchiveClientPath($rel)) {
                continue;
            }
            $files[$rel] = hash_file('sha256', $f->getPathname());
        }
        ksort($files);
        return $files;
    }

    /** Só entram app/ e public/, excluindo as pastas do core. */
    private function isArchiveClientPath(string $rel): bool
    {
        $keep = false;
        foreach ($this->cfg['archive_prefixes'] as $prefix) {
            if (strpos($rel, $prefix) === 0) {
                $keep = true;
                break;
            }
        }
        if (!$keep) {
            return false;
        }
        foreach ($this->cfg['archive_excluded'] as $excluded) {
            if (strpos($rel, $excluded) === 0) {
                return false;
            }
        }
        return true;
    }

    /**
     * Descarrega um ficheiro grande para disco (streaming, sem o carregar
     * todo para memória — o arquivo do repositório tem centenas de MB).
     */
    private function downloadToFile(string $url, string $dest, int $maxBytes, int $timeout): bool
    {
        if (strpos($url, 'https://') !== 0) {
            return false;
        }

        if ($this->fetcher !== null) {
            $body = ($this->fetcher)($url, $this->assetHeaders());
            if (!is_string($body) || $body === '' || ($maxBytes > 0 && strlen($body) > $maxBytes)) {
                return false;
            }
            return @file_put_contents($dest, $body) !== false;
        }

        if (function_exists('curl_init')) {
            $fp = @fopen($dest, 'wb');
            if ($fp === false) {
                return false;
            }
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_FILE => $fp,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS => 3,
                CURLOPT_TIMEOUT => $timeout,
                CURLOPT_CONNECTTIMEOUT => 20,
                CURLOPT_LOW_SPEED_LIMIT => 1024,
                CURLOPT_LOW_SPEED_TIME => 60,
                CURLOPT_HTTPHEADER => $this->assetHeaders(),
            ]);
            $ok = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            fclose($fp);

            if ($ok !== false && $code >= 200 && $code < 300) {
                clearstatcache(true, $dest);
                $size = @filesize($dest);
                if ($size === false || $size <= 0 || ($maxBytes > 0 && $size > $maxBytes)) {
                    @unlink($dest);
                    return false;
                }
                return true;
            }

            @unlink($dest);
            // Código > 0 = resposta HTTP real (404/403/...): não repetir.
            // Código 0 = erro de transporte (curl sem CA bundle, comum em
            // Windows/WAMP) — tentar o mesmo download por stream abaixo.
            if ($code > 0) {
                return false;
            }
        }

        $ctx = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", $this->assetHeaders()),
                'timeout' => $timeout,
            ],
        ]);
        if (!@copy($url, $dest, $ctx)) {
            @unlink($dest);
            return false;
        }
        $size = @filesize($dest);
        if ($size === false || $size <= 0 || ($maxBytes > 0 && $size > $maxBytes)) {
            @unlink($dest);
            return false;
        }
        return true;
    }

    /**
     * Calcula o que mudaria, sem aplicar nada.
     * @return array ['new'=>[],'changed'=>[],'unchanged'=>[],'skipped'=>[]]
     */
    public function plan(string $stagedDir, array $manifestFiles): array
    {
        $result = ['new' => [], 'changed' => [], 'unchanged' => [], 'skipped' => []];
        foreach ($manifestFiles as $rel => $hash) {
            $rel = $this->safeRelative((string) $rel);
            if ($rel === null || $this->isPreserved($rel)) {
                $result['skipped'][] = (string) $rel;
                continue;
            }
            $target = $this->cfg['root_path'] . '/' . $rel;
            if (!is_file($target)) {
                $result['new'][] = $rel;
            } elseif ($this->fileHash($stagedDir . '/' . $rel) === $this->fileHash($target)) {
                $result['unchanged'][] = $rel;
            } else {
                $result['changed'][] = $rel;
            }
        }
        return $result;
    }

    // ========================================================
    // APLICAR / REVERTER
    // ========================================================

    /**
     * Aplica a release em staging: backup dos ficheiros atuais e substituição.
     *
     * @return array ['ok'=>bool,'error'=>?string,'backup_dir'=>?string,'applied'=>int,'version'=>?string]
     */
    public function apply(string $stagedDir, array $manifestFiles, string $version): array
    {
        $plan = $this->plan($stagedDir, $manifestFiles);
        $toApply = array_merge($plan['new'], $plan['changed']);
        if (empty($toApply)) {
            $this->writeState($version, []);
            return ['ok' => true, 'error' => null, 'backup_dir' => null, 'applied' => 0, 'version' => $version];
        }

        $backup = $this->cfg['backup_dir'] . '/' . date('Ymd_His') . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $version);
        if (!is_dir($backup) && !@mkdir($backup, 0755, true) && !is_dir($backup)) {
            return ['ok' => false, 'error' => 'Não foi possível criar a pasta de backup.', 'backup_dir' => null, 'applied' => 0, 'version' => null];
        }

        $applied = 0;
        $failed = [];
        foreach ($toApply as $rel) {
            $src = $stagedDir . '/' . $rel;
            $dst = $this->cfg['root_path'] . '/' . $rel;

            // Backup do ficheiro atual (se existir)
            if (is_file($dst)) {
                $bpath = $backup . '/' . $rel;
                if (!is_dir(dirname($bpath))) {
                    @mkdir(dirname($bpath), 0755, true);
                }
                @copy($dst, $bpath);
            }

            // Não abortar no primeiro ficheiro bloqueado: continua e reporta no fim.
            if ($this->copyIntoPlace($src, $dst)) {
                $applied++;
            } else {
                $failed[] = $rel;
            }
        }

        if (!empty($failed)) {
            @file_put_contents($backup . '/failed.txt', implode("\n", $failed) . "\n");
            $detail = implode(', ', array_slice($failed, 0, 5));
            if (count($failed) > 5) {
                $detail .= ' (+' . (count($failed) - 5) . ')';
            }
            return [
                'ok' => false,
                'error' => 'Falha ao aplicar ' . count($failed) . ' ficheiro(s): ' . $detail . '. '
                    . $this->permissionHint(dirname($failed[0]))
                    . ' Lista completa: ' . $backup . '/failed.txt'
                    . ' [updater build ' . self::BUILD . ']',
                'backup_dir' => $backup,
                'applied' => $applied,
                'version' => null,
            ];
        }

        $this->writeState($version, [
            'applied_files' => $applied,
            'backup_dir' => $backup,
        ]);

        return ['ok' => true, 'error' => null, 'backup_dir' => $backup, 'applied' => $applied, 'version' => $version];
    }

    /**
     * Diagnóstico curto de permissões para a mensagem de erro.
     */
    private function permissionHint(string $dir): string
    {
        $abs = $this->cfg['root_path'] . '/' . $dir;
        $bits = [$dir . ' escrevível=' . (is_writable($abs) ? 'sim' : 'não')];

        if (function_exists('posix_geteuid') && function_exists('posix_getpwuid')) {
            $php = @posix_getpwuid(posix_geteuid());
            if (is_array($php) && isset($php['name'])) {
                $bits[] = 'PHP corre como ' . $php['name'];
            }
            $owner = @fileowner($abs);
            if ($owner !== false) {
                $o = @posix_getpwuid($owner);
                if (is_array($o) && isset($o['name'])) {
                    $bits[] = 'dono ' . $o['name'];
                }
            }
        }

        return 'Diagnóstico: ' . implode(', ', $bits)
            . '. Se o dono for outro utilizador, aplica por linha de comandos como esse utilizador: '
            . 'php scratch/apply_client_update.php';
    }

    /**
     * Copia um ficheiro do staging para o destino, tolerando ficheiros
     * existentes sem permissão de escrita (chmod + cópia por stream).
     */
    private function copyIntoPlace(string $src, string $dst): bool
    {
        if (!is_file($src)) {
            return false;
        }
        $dir = dirname($dst);
        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            return false;
        }

        // Pastas/ficheiros enviados por FTP podem estar sem escrita para o PHP.
        if (!is_writable($dir)) {
            @chmod($dir, 0755);
        }
        if (is_file($dst) && !is_writable($dst)) {
            @chmod($dst, 0644);
        }
        if (@copy($src, $dst)) {
            @chmod($dst, 0644);
            return true;
        }

        // Pasta escrevível mas ficheiro de outro dono: apagar e recriar
        // (o backup já foi feito antes de chegar aqui).
        if (is_file($dst) && !is_writable($dst)) {
            @unlink($dst);
            clearstatcache(true, $dst);
        }

        // Fallback: cópia manual (ACLs, filtros de antivírus, OneDrive a meio).
        $in = @fopen($src, 'rb');
        if ($in === false) {
            return false;
        }
        $out = @fopen($dst, 'wb');
        if ($out === false) {
            fclose($in);
            return false;
        }
        $ok = true;
        while (!feof($in)) {
            $buf = fread($in, 1048576);
            if ($buf === false) {
                $ok = false;
                break;
            }
            if ($buf !== '' && fwrite($out, $buf) === false) {
                $ok = false;
                break;
            }
        }
        fclose($in);
        fclose($out);
        if ($ok) {
            @chmod($dst, 0644);
        }
        return $ok && is_file($dst);
    }

    /** Repõe os ficheiros a partir de uma pasta de backup. */
    public function rollback(string $backupDir): array
    {
        $backupDir = rtrim(str_replace('\\', '/', $backupDir), '/');
        $base = rtrim(str_replace('\\', '/', $this->cfg['backup_dir']), '/');
        if (strpos($backupDir, $base . '/') !== 0 || !is_dir($backupDir)) {
            return ['ok' => false, 'error' => 'Backup inválido.', 'restored' => 0];
        }

        $restored = 0;
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($backupDir, \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) {
            if (!$f->isFile()) {
                continue;
            }
            $rel = ltrim(substr(str_replace('\\', '/', $f->getPathname()), strlen($backupDir)), '/');
            $rel = $this->safeRelative($rel);
            if ($rel === null || $this->isPreserved($rel)) {
                continue;
            }
            $dst = $this->cfg['root_path'] . '/' . $rel;
            if (!is_dir(dirname($dst))) {
                @mkdir(dirname($dst), 0755, true);
            }
            if (@copy($f->getPathname(), $dst)) {
                $restored++;
            }
        }
        return ['ok' => true, 'error' => null, 'restored' => $restored];
    }

    private function writeState(string $version, array $extra): void
    {
        $state = array_merge([
            'version' => $version,
            'updated_at' => date('Y-m-d H:i:s'),
        ], $extra);
        @mkdir(dirname($this->cfg['state_file']), 0755, true);
        @file_put_contents($this->cfg['state_file'], json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    // ========================================================
    // AUXILIARES
    // ========================================================

    private function fail(string $error): array
    {
        return ['ok' => false, 'error' => $error . ' [updater build ' . self::BUILD . ']', 'dir' => null, 'manifest' => null, 'version' => null];
    }

    /** Caminho relativo seguro, ou null se contiver traversal/absoluto. */
    private function safeRelative(string $rel): ?string
    {
        $rel = str_replace('\\', '/', trim($rel));
        if ($rel === '' || $rel[0] === '/' || preg_match('#(^|/)\.\.(/|$)#', $rel)) {
            return null;
        }
        return $rel;
    }

    private function isPreserved(string $rel): bool
    {
        foreach ($this->cfg['preserve'] as $p) {
            $p = str_replace('\\', '/', $p);
            if ($rel === $p || strpos($rel, rtrim($p, '/') . '/') === 0) {
                return true;
            }
        }
        return false;
    }

    private function fileHash(string $path): ?string
    {
        return is_file($path) ? hash_file('sha256', $path) : null;
    }

    private function makeTempDir(): ?string
    {
        $base = $this->cfg['temp_root'];
        if (!is_dir($base) && !@mkdir($base, 0755, true) && !is_dir($base)) {
            return null;
        }
        $dir = $base . '/' . date('Ymd_His') . '_' . bin2hex(random_bytes(4));
        return @mkdir($dir, 0755, true) ? $dir : null;
    }

    /**
     * Extrai um .tar.gz para $dest EM STREAMING.
     *
     * PharData carrega o arquivo inteiro para memória e estoura o
     * memory_limit do PHP com os pacotes reais (centenas de MB). Este leitor
     * processa cabeçalho a cabeçalho e escreve os ficheiros à medida que lê.
     * Suporta ustar (prefix), PAX (path=) e GNU longname.
     */
    private function extractTarGz(string $tarGz, string $dest): bool
    {
        if (!function_exists('gzopen')) {
            return false;
        }
        $gz = @gzopen($tarGz, 'rb');
        if ($gz === false) {
            return false;
        }
        $dest = rtrim(str_replace('\\', '/', $dest), '/');

        $readExact = function (int $bytes) use ($gz): string {
            $out = '';
            while (strlen($out) < $bytes) {
                $chunk = gzread($gz, $bytes - strlen($out));
                if ($chunk === false || $chunk === '') {
                    break;
                }
                $out .= $chunk;
            }
            return $out;
        };

        $longName = null;
        $paxPath = null;

        while (true) {
            $header = $readExact(512);
            if (strlen($header) < 512 || trim($header, "\0") === '') {
                break;
            }

            $rawSize = trim(substr($header, 124, 12), " \0");
            $size = $rawSize === '' ? 0 : (int) octdec($rawSize);
            $type = substr($header, 156, 1);
            $name = rtrim(substr($header, 0, 100), "\0");
            $prefix = rtrim(substr($header, 345, 155), "\0");
            $pad = (512 - ($size % 512)) % 512;

            if ($type === 'L' || $type === 'K') { // GNU longname / longlink
                $data = $readExact($size);
                if ($pad > 0) {
                    $readExact($pad);
                }
                if ($type === 'L') {
                    $longName = rtrim($data, "\0");
                }
                continue;
            }

            if ($type === 'x' || $type === 'g') { // PAX
                $data = $readExact($size);
                if ($pad > 0) {
                    $readExact($pad);
                }
                if ($type === 'x') {
                    foreach (preg_split("/\r?\n/", $data) as $line) {
                        $pos = strpos($line, '=');
                        if ($pos !== false && substr($line, 0, $pos) === 'path') {
                            $paxPath = substr($line, $pos + 1);
                        }
                    }
                }
                continue;
            }

            $path = $longName !== null
                ? $longName
                : ($paxPath !== null ? $paxPath : ($prefix !== '' ? $prefix . '/' . $name : $name));
            $longName = null;
            $paxPath = null;

            $rel = $this->safeTarPath($path);
            $isFile = ($type === '0' || $type === "\0" || $type === '7');

            if ($rel === null) {
                if ($isFile) {
                    $readExact($size + $pad);
                }
                continue;
            }

            $target = $dest . '/' . $rel;

            if ($type === '5') { // directoria
                @mkdir($target, 0755, true);
                continue;
            }

            if (!$isFile) { // links/dispositivos: ignorar
                $readExact($size + $pad);
                continue;
            }

            if (!is_dir(dirname($target))) {
                @mkdir(dirname($target), 0755, true);
            }
            $out = @fopen($target, 'wb');
            if ($out === false) {
                $readExact($size + $pad);
                continue;
            }

            $remaining = $size;
            while ($remaining > 0) {
                $chunk = $readExact(min(1048576, $remaining));
                if ($chunk === '') {
                    break;
                }
                fwrite($out, $chunk);
                $remaining -= strlen($chunk);
            }
            fclose($out);
            if ($pad > 0) {
                $readExact($pad);
            }
        }

        gzclose($gz);
        return true;
    }

    /** Caminho relativo seguro dentro do tar (null para traversal/absoluto). */
    private function safeTarPath(string $path): ?string
    {
        $path = str_replace('\\', '/', trim($path));
        $parts = [];
        foreach (explode('/', $path) as $part) {
            if ($part === '' || $part === '.') {
                continue;
            }
            if ($part === '..') {
                return null;
            }
            $parts[] = $part;
        }
        return $parts ? implode('/', $parts) : null;
    }

    private function githubHeaders(): array
    {
        $h = [
            'User-Agent: NobleWars-ClientUpdater',
            'Accept: application/vnd.github+json',
        ];
        if ($this->cfg['github_token'] !== '') {
            $h[] = 'Authorization: Bearer ' . $this->cfg['github_token'];
        }
        return $h;
    }

    private function assetHeaders(): array
    {
        return ['User-Agent: NobleWars-ClientUpdater'];
    }

    /**
     * GET HTTPS simples (curl se existir, senão stream).
     * @param int $timeout Segundos para a transferência completa.
     * @return string|null Corpo, ou null em erro.
     */
    private function httpGet(string $url, array $headers = [], int $maxBytes = 0, int $timeout = 60)
    {
        if ($this->fetcher !== null) {
            $body = ($this->fetcher)($url, $headers);
            if (is_string($body) && $maxBytes > 0 && strlen($body) > $maxBytes) {
                return null;
            }
            return is_string($body) ? $body : null;
        }
        if (strpos($url, 'https://') !== 0) {
            return null; // só HTTPS
        }

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS => 3,
                CURLOPT_TIMEOUT => $timeout,
                CURLOPT_CONNECTTIMEOUT => 20,
                // Aborta só se a transferência estagnar de verdade (evita ficar
                // pendurado 15 min num servidor morto, mas tolera links lentos).
                CURLOPT_LOW_SPEED_LIMIT => 1024,
                CURLOPT_LOW_SPEED_TIME => 60,
                CURLOPT_HTTPHEADER => $headers,
            ]);
            $body = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($body !== false && $code >= 200 && $code < 300) {
                return $body;
            }
            // Código 0 = erro de TRANSPORTE, não resposta do servidor. O caso
            // mais comum é o curl não ter CA bundle configurado
            // (curl.cainfo/openssl.cafile em falta) — sobretudo em Windows/WAMP.
            // Sem este fallback o updater devolvia null e o admin dizia
            // "Não existe nenhuma release" mesmo havendo release. Uma resposta
            // HTTP real (404/403/...) devolve-se como null, sem repetir o pedido.
            if ($code > 0) {
                return null;
            }
        }

        $ctx = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", $headers),
                'timeout' => $timeout,
                'ignore_errors' => false,
            ],
        ]);
        $body = @file_get_contents($url, false, $ctx);
        return $body === false ? null : $body;
    }
}
