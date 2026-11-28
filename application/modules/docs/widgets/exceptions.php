<section id="exceptions-section" class="doc-section">
    <h2 class="section-title">Exceções &amp; Depuração</h2>
    <div class="section-block">
        <p>As exceções do framework ficam em <code>core/exceptions/</code> (estendendo <code>PrimitiveException</code>) e são disparadas com <code>$this-&gt;App-&gt;exceptionsService-&gt;raise('nomeDaExcecao')</code>.</p>
        <p>A exibição é controlada por <code>APP_EXCEPTION_NOTIFY</code> e <code>APP_EXCEPTION_NOTIFY_METHOD</code> no <code>.env</code>:</p>
        <ul class="list">
            <li><code>silent</code> — imprime a mensagem apenas em comentário HTML (<code>&lt;!-- ... --&gt;</code>). <strong>Recomendado em produção.</strong></li>
            <li><code>echo</code> — exibe a mensagem diretamente na resposta.</li>
            <li><code>alert</code> — exibe via <code>alert()</code> em JavaScript.</li>
            <li><code>trace</code> — imprime a mensagem junto com <code>debug_print_backtrace()</code>. Use apenas em desenvolvimento local.</li>
        </ul>
    </div>
</section>
