<section id="deploy-section" class="doc-section">
    <h2 class="section-title">Execução Local &amp; Deploy</h2>
    <div class="section-block">
        <h6>Desenvolvimento Local (PHP 8.1+)</h6>
        <div class="code-block">
            <pre><code class="language-bash">cp .env.example .env
php -S localhost:8000 router.php</code></pre>
        </div>
        <p>O arquivo <code>router.php</code> serve arquivos estáticos de <code>/public/</code> e encaminha todas as demais rotas para <code>index.php</code>.</p>

        <h6>Produção (Apache &amp; Nginx)</h6>
        <ul class="list">
            <li><strong>Apache</strong>: habilite <code>mod_rewrite</code> e <code>AllowOverride All</code>. O <code>.htaccess</code> na raiz já bloqueia acesso direto a arquivos ocultos (<code>.env</code>), <code>application/</code> e <code>core/</code>.</li>
            <li><strong>Nginx</strong>: adicione regras equivalentes para negar acesso a <code>/.</code>, <code>/application</code> e <code>/core</code>, e redirecione o restante via <code>try_files $uri /index.php?$query_string;</code>.</li>
            <li><strong>Checklist de segurança</strong>: defina <code>APP_EXCEPTION_NOTIFY_METHOD=silent</code>, configure um <code>APP_CRYPTO_KEY</code> aleatório forte no <code>.env</code> e garanta HTTPS para ativar cookies <code>Secure</code> nas sessões.</li>
        </ul>
    </div>
</section>
