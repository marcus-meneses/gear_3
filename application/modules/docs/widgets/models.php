<section id="models-section" class="doc-section">
    <h2 class="section-title">Models &amp; PDO</h2>
    <div class="section-block">
        <p>Models estendem <code>Model</code> e mapeiam propriedades públicas diretamente para colunas da tabela correspondente via <code>DataAccess</code> com <strong>PDO prepared statements</strong>.</p>
        <div class="code-block">
            <h6>Exemplo de Model</h6>
            <pre><code class="language-php">&lt;?php
class ExampleModel extends Model
{
    public $id;
    public $name;
    public $birthdate;
    public $height;
}</code></pre>
        </div>
    </div>
</section>
