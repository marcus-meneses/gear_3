<div class="page-wrapper">
    <header id="header" class="header">
        <div class="container">
            <div class="branding">
                <h1 class="logo">
                    <a href="<?php echo $this->App->base_url(''); ?>">
                        <span aria-hidden="true" class="icon_cog icon"></span>
                        <span class="text-highlight">GEAR</span>.<span class="text-bold">Framework</span>
                    </a>
                </h1>
            </div>
        </div>
    </header>

    <div class="doc-wrapper">
        <div class="container">
            <div class="doc-body row">
                <div class="doc-content col-12">
                    <div class="content-inner">
                        <div class="doc-header text-left">
                            <h1 class="doc-title"><i class="fas fa-cogs"></i> Bem-vindo ao Gear</h1>
                            <div class="meta">Aplicação inicial rodando com sucesso.</div>
                        </div>

                        <section class="doc-section">
                            <div class="section-block">
                                <p>
                                    O framework <strong>Gear</strong> está configurado e respondendo no módulo
                                    <code>home/index</code>. Utilize os links abaixo para explorar a documentação
                                    ou testar o controle de autorização por rota.
                                </p>
                                <div class="mt-4">
                                    <a href="<?php echo $this->App->base_url('docs/index'); ?>" class="btn btn-primary mr-2">
                                        <i class="fas fa-book"></i> Acessar Documentação
                                    </a>
                                    <a href="<?php echo $this->App->base_url('home/authorized_only'); ?>" class="btn btn-orange">
                                        <i class="fas fa-lock"></i> Testar Rota Protegida
                                    </a>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer id="footer" class="footer text-center">
        <div class="container">
            <div class="copyright">Gear Framework</div>
        </div>
    </footer>
</div>
