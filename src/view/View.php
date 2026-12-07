<?php
declare (strict_types = 1);
namespace Unc\View;

class View
{
    private string $templateDir;

    public function __construct()
    {
        $this->templateDir = __DIR__ . '/../../templates/';
    }

    private function getUrl(string $statement, string $namePage, ?array $datas)
    {
        require $this->templateDir . $statement . '/' . $namePage . '.php';
    }

    private function getHeader(string $statement, ?array $datas)
    {
        require $this->templateDir . $statement . '/headerView.php';
    }

    private function getFooter(string $statement)
    {
        $footer = $this->templateDir . $statement . '/footerView.php';
        if (file_exists($footer)) {
            require $footer;
        }
    }

    public function getView(string $statement, string $namePage, ?array $datas)
    {
        ob_start();
        $this->getHeader($statement, $datas);
        $this->getUrl($statement, $namePage, $datas);
        $this->getFooter($statement);
        $content = ob_get_clean();
        require $this->templateDir . $statement . '/template.php';
    }
}
