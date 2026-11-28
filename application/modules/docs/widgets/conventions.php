<section id="conventions-section" class="doc-section">
    <h2 class="section-title">Convenções de Nomenclatura</h2>
    <div class="section-block">
        <p>O Gear utiliza convenção sobre configuração para manter o boot sub-milissegundo sem mapas pesados de classes. Siga exatamente os nomes abaixo para evitar erros de <code>NotFound</code>:</p>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Componente</th>
                        <th>Caminho do Arquivo</th>
                        <th>Nome da Classe</th>
                        <th>Observações</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Controller</strong></td>
                        <td><code>application/modules/blog/controller.php</code></td>
                        <td><code>class Blog extends Controller</code></td>
                        <td>Ações devem obedecer <code>[a-zA-Z0-9_]+</code></td>
                    </tr>
                    <tr>
                        <td><strong>Model</strong></td>
                        <td><code>application/modules/blog/models/post.php</code></td>
                        <td><code>class PostModel extends Model</code></td>
                        <td>Tabela padrão <code>post</code> (altere via <code>setTable()</code>)</td>
                    </tr>
                    <tr>
                        <td><strong>View</strong></td>
                        <td><code>application/modules/blog/views/index.php</code></td>
                        <td><code>class Index extends View</code></td>
                        <td>Carregada com <code>$this-&gt;loadView('blog.index')</code></td>
                    </tr>
                    <tr>
                        <td><strong>Widget (módulo)</strong></td>
                        <td><code>application/modules/blog/widgets/card.php</code></td>
                        <td>HTML/PHP parcial</td>
                        <td>Carregado com <code>$this-&gt;loadWidget('blog.card')</code></td>
                    </tr>
                    <tr>
                        <td><strong>Widget (global)</strong></td>
                        <td><code>application/templates/widgets/navbar.php</code></td>
                        <td>HTML/PHP parcial</td>
                        <td>Carregado sem ponto: <code>$this-&gt;loadWidget('navbar')</code></td>
                    </tr>
                    <tr>
                        <td><strong>Serviço</strong></td>
                        <td><code>application/services/billing.php</code></td>
                        <td><code>class Billing extends Service</code></td>
                        <td>Injetado em <code>$this-&gt;billingService</code></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
