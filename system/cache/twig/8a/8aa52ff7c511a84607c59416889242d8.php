<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* guilds.back_button.html.twig */
class __TwigTemplate_7e585accd3c3a154f2fbaa510fb1f479 extends \Twig\Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        if ((array_key_exists("new_line", $context) && ($context["new_line"] ?? null))) {
            // line 2
            echo "<br/>
";
        }
        // line 4
        echo "<div style=\"text-align:center\">
\t<form action=\"";
        // line 5
        if ( !array_key_exists("action", $context)) {
            echo twig_escape_filter($this->env, $this->env->getFunction('getLink')->getCallable()("guilds"), "html", null, true);
        } else {
            echo twig_escape_filter($this->env, ($context["action"] ?? null), "html", null, true);
        }
        echo "\" method=\"post\">
\t\t";
        // line 6
        echo twig_include($this->env, $context, "buttons.back.html.twig");
        echo "
\t</form>
</div>";
    }

    public function getTemplateName()
    {
        return "guilds.back_button.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  54 => 6,  46 => 5,  43 => 4,  39 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "guilds.back_button.html.twig", "/var/www/war/system/templates/guilds.back_button.html.twig");
    }
}
