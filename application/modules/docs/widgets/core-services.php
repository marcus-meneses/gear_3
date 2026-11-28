<section id="core-services-section" class="doc-section">
    <h2 class="section-title">Referência de Serviços Nativos</h2>
    <div class="section-block">
        <p>Os 13 serviços abaixo residem em <code>core/services/</code>. Primitivas do núcleo carregam apenas dessa pasta; módulos e serviços em <code>application/</code> podem sobrescrevê-los criando um arquivo homônimo em <code>application/services/</code>.</p>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Serviço</th>
                        <th>Responsabilidade Principal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><code>config</code></td><td>Carrega <code>.env</code>, <code>autoload.json</code> e <code>routes.json</code> (<code>env()</code>, <code>get()</code>, <code>getRoutes()</code>).</td></tr>
                    <tr><td><code>mysql</code></td><td>Conexão PDO (<code>utf8mb4</code>) com prepared statements via <code>execute($sql, $params)</code>.</td></tr>
                    <tr><td><code>dataAccess</code></td><td>Camada CRUD parametrizada (<code>find</code>, <code>between</code>, <code>contains</code>, <code>starts</code>, <code>ends</code>, <code>insert</code>, <code>update</code>, <code>remove</code>).</td></tr>
                    <tr><td><code>authentication</code></td><td>Login seguro com <code>password_verify()</code>, <code>hashPassword()</code> e regeneração de sessão.</td></tr>
                    <tr><td><code>authorization</code></td><td>Verifica permissões por classe de usuário em <code>routes.json</code> (<code>isUserAuthorized()</code>).</td></tr>
                    <tr><td><code>sessions</code></td><td>Sessão com cookies <code>httponly</code>/<code>SameSite=Lax</code>, <code>regenerate()</code> e tokens CSRF.</td></tr>
                    <tr><td><code>hooks</code></td><td>Eventos com prioridade (<code>addHook</code>, <code>removeHook</code>, <code>trigger</code>) e transformação de valores (<code>filter</code>).</td></tr>
                    <tr><td><code>exceptions</code></td><td>Dispara e trata exceções definidas em <code>core/exceptions/</code>.</td></tr>
                    <tr><td><code>log</code></td><td>Registro de eventos em <code>core/logs/</code> quando <code>APP_LOG_ACTIVE=true</code>.</td></tr>
                    <tr><td><code>files</code></td><td>Utilitários de leitura, escrita e log em sistema de arquivos.</td></tr>
                    <tr><td><code>forms</code></td><td>Sanitização de entrada e recebimento de uploads.</td></tr>
                    <tr><td><code>email</code></td><td>Envio de e-mails.</td></tr>
                    <tr><td><code>requests</code></td><td>Cliente HTTP (cURL) para integração com APIs externas.</td></tr>
                </tbody>
            </table>
        </div>
        <div class="code-block">
            <h6>Usando <code>Hooks::filter()</code> com prioridade</h6>
            <pre><code class="language-php">$this-&gt;App-&gt;hooksService-&gt;addHook(
    fn (string $title) =&gt; $title . ' | Gear',
    'page.title',
    10
);

$tituloFinal = $this-&gt;App-&gt;hooksService-&gt;filter('page.title', 'Início');</code></pre>
        </div>
    </div>
</section>
