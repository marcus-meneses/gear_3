<?php

class Authorized extends View
{
    public function render()
    {
        $this->loadTemplateComponent('header');
        ?>
        <div class="page-wrapper">
            <header id="header" class="header">
                <div class="container">
                    <div class="branding">
                        <h1 class="logo">
                            <a href="<?php echo $this->App->base_url(''); ?>">
                                <span aria-hidden="true" class="icon_cog icon"></span>
                                <span class="text-highlight">GEAR</span>.<span class="text-bold">Auth</span>
                            </a>
                        </h1>
                    </div>
                </div>
            </header>
            <div class="doc-wrapper">
                <div class="container">
                    <div class="content-inner">
                        <h1 class="doc-title"><i class="fas fa-check-circle"></i> Acesso Autorizado</h1>
                        <p>Você está autenticado com permissão para acessar <code>home/authorized_only</code>.</p>
                        <a href="<?php echo $this->App->base_url('home/index'); ?>" class="btn btn-primary">Voltar ao início</a>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $this->loadTemplateComponent('footer');
    }
}
