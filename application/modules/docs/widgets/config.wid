<section id="config-section" class="doc-section">
    <h2 class="section-title">Configuração (.env)</h2>
    <div class="section-block">
        <p>O serviço <code>core/services/config.php</code> (<code>$App-&gt;configService</code>) carrega automaticamente o arquivo <code>.env</code> na raiz do projeto, além de <code>application/autoload.json</code> e <code>application/routes.json</code>. Serviços de banco de dados (como <code>mysql</code>) leem suas credenciais diretamente via <code>$this-&gt;App-&gt;configService-&gt;env(...)</code>.</p>
        <div class="code-block">
            <h6>Exemplo de .env</h6>
            <pre><code class="language-bash">APP_NAME="Minha Aplicação"
APP_TEMPLATE=pretty
APP_DEFAULT_ROUTE=home/index
APP_AUTHORIZATION=true
DB_HOST=127.0.0.1
DB_PORT=3306
DB_USERNAME=gear_user
DB_PASSWORD=secret
DB_DATABASE=gear_dev</code></pre>
        </div>
    </div>
</section>
