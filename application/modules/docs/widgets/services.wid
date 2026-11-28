<section id="services-section" class="doc-section">
    <h2 class="section-title">Serviços &amp; Hooks</h2>
    <div class="section-block">
        <p>Serviços nativos do framework residem em <code>core/services/</code> e serviços específicos da aplicação em <code>application/services/</code>. Ao chamar <code>$this-&gt;loadService('nome')</code> em um módulo ou serviço da aplicação, o Gear busca primeiro em <code>application/services/</code> e depois em <code>core/services/</code> (já as primitivas do núcleo carregam exclusivamente de <code>core/services/</code>). O serviço <code>hooks</code> é inicializado automaticamente no <code>App</code> e dispara eventos do ciclo de vida (<code>app.boot</code>, <code>app.before_dispatch</code>, <code>app.after_dispatch</code>, <code>app.shutdown</code>).</p>
        <div class="code-block">
            <h6>Exemplo de Hook</h6>
            <pre><code class="language-php">$this-&gt;App-&gt;hooksService-&gt;addHook(
    function ($controller, $action, $data) {
        // lógica executada antes do controller
    },
    'app.before_dispatch',
    10
);</code></pre>
        </div>
    </div>
</section>
