<div class="page-wrapper">
    <header id="header" class="header">
        <div class="container">
            <div class="branding">
                <h1 class="logo">
                    <a href="<?php echo $this->App->base_url('home/index'); ?>">
                        <span aria-hidden="true" class="icon_cog icon"></span>
                        <span class="text-highlight">GEAR</span>.<span class="text-bold">Docs</span>
                    </a>
                </h1>
            </div>
        </div>
    </header>

    <div class="doc-wrapper">
        <div class="container">
            <div class="doc-body row">
                <div class="doc-content col-md-9 col-12 order-1">
                    <div class="content-inner">
                        <div id="doc-header" class="doc-header text-left">
                            <h1 class="doc-title"><i class="fas fa-bolt"></i> Documentação do Gear</h1>
                            <div class="meta"><i class="fas fa-code-branch"></i> Framework MVC Modular em PHP 8.1+</div>
                        </div>

                        <?php $this->loadWidget('docs.conventions'); ?>
                        <?php $this->loadWidget('docs.lifecycle'); ?>
                        <?php $this->loadWidget('docs.config'); ?>
                        <?php $this->loadWidget('docs.autoload'); ?>
                        <?php $this->loadWidget('docs.routes'); ?>
                        <?php $this->loadWidget('docs.auth'); ?>
                        <?php $this->loadWidget('docs.modules'); ?>
                        <?php $this->loadWidget('docs.models'); ?>
                        <?php $this->loadWidget('docs.views'); ?>
                        <?php $this->loadWidget('docs.widgets'); ?>
                        <?php $this->loadWidget('docs.services'); ?>
                        <?php $this->loadWidget('docs.core-services'); ?>
                        <?php $this->loadWidget('docs.exceptions'); ?>
                        <?php $this->loadWidget('docs.deploy'); ?>
                    </div>
                </div>
                <?php $this->loadWidget('docs.sidebar-menu'); ?>
            </div>
        </div>
    </div>

    <footer id="footer" class="footer text-center">
        <div class="container">
            <div class="copyright">Codado com <i class="far fa-heart"></i> e <i class="fas fa-mug-hot"></i> por <a href="http://8bitdevices.com.br/" target="_blank">Marcus Meneses</a> para desenvolvedores</div>
        </div>
    </footer>
</div>
