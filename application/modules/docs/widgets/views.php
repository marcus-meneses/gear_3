<section id="views-section" class="doc-section">
    <h2 class="section-title">Views &amp; Templates</h2>
    <div class="section-block">
        <p>Views ficam em <code>application/modules/&lt;modulo&gt;/views/</code>, estendem <code>View</code> e compõem componentes de template (<code>application/templates/</code>) e widgets.</p>
        <div class="code-block">
            <h6>Exemplo de View</h6>
            <pre><code class="language-php">&lt;?php
class Index extends View
{
    public function render()
    {
        $this-&gt;loadTemplateComponent('header');
        $this-&gt;loadWidget('home.index');
        $this-&gt;loadTemplateComponent('footer');
    }
}</code></pre>
        </div>
    </div>
</section>
