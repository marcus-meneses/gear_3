<section id="lifecycle-section" class="doc-section">
    <h2 class="section-title">Ciclo de Vida &amp; <code>$this-&gt;Data</code></h2>
    <div class="section-block">
        <p>Toda requisição HTTP passa pelo <code>index.php</code> &rarr; <code>gear.php</code> &rarr; <code>App::create()-&gt;run()</code> na seguinte ordem:</p>
        <ol class="list">
            <li><code>configService</code> carrega <code>.env</code>, <code>application/autoload.json</code> e <code>application/routes.json</code>.</li>
            <li><code>exceptionsService</code>, <code>hooksService</code>, plugins, <code>authorizationService</code> e <code>logService</code> são inicializados exclusivamente de <code>core/services/</code>.</li>
            <li>Dispara o hook <code>app.boot</code>.</li>
            <li>A URL <code>/&lt;modulo&gt;/&lt;acao&gt;/&lt;params...&gt;</code> é analisada, <code>$this-&gt;Data</code> é preenchido e a autorização é validada.</li>
            <li>Dispara <code>app.before_dispatch</code>, executa <code>$controller-&gt;$action($this-&gt;Data)</code> e dispara <code>app.after_dispatch</code>.</li>
            <li>No encerramento, dispara <code>app.shutdown</code> e libera o buffer de saída.</li>
        </ol>
        <div class="code-block">
            <h6>Estrutura de <code>$this-&gt;Data</code> em Controllers e Views</h6>
            <pre><code class="language-php">$this-&gt;Data = [
    'URI'     =&gt; ['123', 'editar'], // segmentos após /&lt;modulo&gt;/&lt;acao&gt;/
    'GET'     =&gt; $_GET,
    'POST'    =&gt; $_POST,
    'REQUEST' =&gt; $_REQUEST,
    'COOKIE'  =&gt; $_COOKIE,
    'FILES'   =&gt; $_FILES,
    'METHOD'  =&gt; 'GET', // GET, POST, PUT, DELETE...
];</code></pre>
        </div>
    </div>
</section>
