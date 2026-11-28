<section id="routes-section" class="doc-section">
    <h2 class="section-title">Rotas &amp; Autorização</h2>
    <div class="section-block">
        <p>As URLs seguem o padrão <code>/&lt;modulo&gt;/&lt;acao&gt;/&lt;parametros...&gt;</code>. Com <code>APP_AUTHORIZATION=true</code>, todas as rotas são bloqueadas por padrão até serem liberadas em <code>application/routes.json</code>.</p>
        <div class="code-block">
            <h6>Exemplo de application/routes.json</h6>
            <pre><code class="language-json">{
    "any": {
        "home": { "index": true },
        "docs": { "index": true }
    },
    "admin": {
        "home": { "authorized_only": true }
    }
}</code></pre>
        </div>
    </div>
</section>
