<section id="auth-section" class="doc-section">
    <h2 class="section-title">Autenticação, Sessões &amp; CSRF</h2>
    <div class="section-block">
        <p>O serviço <code>authentication</code> espera uma tabela <code>users</code> com as colunas <code>id</code>, <code>login</code>, <code>password</code> (hash gerado via <code>password_hash()</code>) e <code>class</code> (perfil correspondente às chaves de <code>application/routes.json</code>).</p>
        <div class="code-block">
            <h6>Login, Logout e Proteção CSRF</h6>
            <pre><code class="language-php">// Em um controller:
$this-&gt;loadService('authentication');
$this-&gt;loadService('sessions');

// Gerar hash ao cadastrar usuário:
$hash = $this-&gt;authenticationService-&gt;hashPassword($senha);

// Validar token CSRF em POST:
if (!$this-&gt;sessionsService-&gt;verifyCsrfToken($this-&gt;Data['POST']['_csrf'] ?? null)) {
    http_response_code(403);
    exit;
}

// Autenticar (regenera o ID da sessão automaticamente):
if ($this-&gt;authenticationService-&gt;authenticate($login, $senha)) {
    $this-&gt;App-&gt;redirect($this-&gt;App-&gt;base_url('home/authorized_only'));
}

// No formulário HTML (widget):
// &lt;input type="hidden" name="_csrf" value="&lt;?php echo $this-&gt;e($this-&gt;App-&gt;sessionsService-&gt;csrfToken()); ?&gt;"&gt;</code></pre>
        </div>
        <p>Quando uma rota é negada, o comportamento é controlado por <code>APP_AUTHORIZATION_HANDLE</code> no <code>.env</code>: <code>exception</code> (lança <code>accessUnauthorized</code>) ou <code>redirect</code> (redireciona para <code>APP_DEFAULT_ROUTE</code>).</p>
    </div>
</section>
