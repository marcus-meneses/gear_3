<section id="modules-section" class="doc-section">
    <h2 class="section-title">Módulos &amp; Controllers</h2>
    <div class="section-block">
        <p>Cada módulo reside em <code>application/modules/&lt;nome&gt;/</code> contendo <code>controller.php</code>, <code>models/</code>, <code>views/</code> e <code>widgets/</code>.</p>
        <div class="code-block">
            <h6>Exemplo de controller.php</h6>
            <pre><code class="language-php">&lt;?php
class Blog extends Controller
{
    public function index(?array $data = null)
    {
        $this-&gt;loadModel('blog.post');
        $this-&gt;Data['posts'] = $this-&gt;postModel-&gt;retrieve_exact('status');
        $this-&gt;loadView('blog.index');
    }
}</code></pre>
        </div>
    </div>
</section>
