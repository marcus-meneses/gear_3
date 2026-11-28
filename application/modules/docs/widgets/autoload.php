<section id="autoload-section" class="doc-section">
    <h2 class="section-title">Autoload</h2>
    <div class="section-block">
        <p>O arquivo <code>application/autoload.json</code> define os serviços, modelos e plugins carregados automaticamente em toda requisição.</p>
        <div class="code-block">
            <h6>Exemplo de application/autoload.json</h6>
            <pre><code class="language-json">{
    "services": ["mysql", "email", "requests"],
    "models": ["home.example"],
    "plugins": []
}</code></pre>
        </div>
        <p>Serviços e modelos são instanciados no nível do <code>Controller</code>; plugins são instanciados no nível do <code>App</code> durante a inicialização.</p>
    </div>
</section>
