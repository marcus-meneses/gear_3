<section id="widgets-section" class="doc-section">
    <h2 class="section-title">Widgets</h2>
    <div class="section-block">
        <p>Widgets são componentes reutilizáveis de HTML/PHP salvos com extensão <code>.php</code> em <code>application/modules/&lt;modulo&gt;/widgets/</code> (ou em <code>application/templates/widgets/</code> para widgets compartilhados entre módulos).</p>
        <div class="code-block">
            <h6>Exemplo de uso com props e escape XSS</h6>
            <pre><code class="language-php">// Widget de módulo com props isoladas:
$this-&gt;loadWidget('blog.card', [
    'title' =&gt; 'Olá Gear',
    'summary' =&gt; 'Widgets agora suportam props isoladas.'
]);

// Widget compartilhado (application/templates/widgets/navbar.php):
$this-&gt;loadWidget('navbar');

// Capturar HTML do widget como string:
$html = $this-&gt;renderWidget('blog.card', ['title' =&gt; 'Preview']);

// Dentro do widget, use $this-&gt;e() para escapar saída HTML:
// &lt;h3&gt;&lt;?php echo $this-&gt;e($title); ?&gt;&lt;/h3&gt;</code></pre>
        </div>
    </div>
</section>
