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

/* guilds.create.html.twig */
class __TwigTemplate_d878e97b7efad66ef2e335bee25a6310 extends \Twig\Template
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
        echo "<form action=\"?subtopic=guilds&action=create&todo=save\" method=\"post\">
<input type=\"hidden\" name=\"csrf_token\" value=\"";
        // line 2
        echo twig_escape_filter($this->env, $this->env->getFunction('csrf_token')->getCallable()(), "html", null, true);
        echo "\">
<div class=\"TableContainer\">
\t\t\t\t<div class=\"CaptionContainer\">
\t\t\t\t\t\t<div class=\"CaptionInnerContainer\">
\t\t\t\t\t\t\t<span class=\"CaptionEdgeLeftTop\" style=\"background-image:url(";
        // line 6
        echo twig_escape_filter($this->env, ($context["template_path"] ?? null), "html", null, true);
        echo "/images/global/content/box-frame-edge.gif);\"></span>
\t\t\t\t\t\t\t<span class=\"CaptionEdgeRightTop\" style=\"background-image:url(";
        // line 7
        echo twig_escape_filter($this->env, ($context["template_path"] ?? null), "html", null, true);
        echo "/images/global/content/box-frame-edge.gif);\"></span>
\t\t\t\t\t\t\t<span class=\"CaptionBorderTop\" style=\"background-image:url(";
        // line 8
        echo twig_escape_filter($this->env, ($context["template_path"] ?? null), "html", null, true);
        echo "/images/global/content/table-headline-border.gif);\"></span>
\t\t\t\t\t\t\t<span class=\"CaptionVerticalLeft\" style=\"background-image:url(";
        // line 9
        echo twig_escape_filter($this->env, ($context["template_path"] ?? null), "html", null, true);
        echo "/images/global/content/box-frame-vertical.gif);\"></span>
\t\t\t\t\t\t\t<div class=\"Text\">Create a ";
        // line 10
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["config"] ?? null), "lua", [], "any", false, false, false, 10), "serverName", [], "any", false, false, false, 10), "html", null, true);
        echo " Guild</div>
\t\t\t\t\t\t\t<span class=\"CaptionVerticalRight\" style=\"background-image:url(";
        // line 11
        echo twig_escape_filter($this->env, ($context["template_path"] ?? null), "html", null, true);
        echo "/images/global/content/box-frame-vertical.gif);\"></span>
\t\t\t\t\t\t\t<span class=\"CaptionBorderBottom\" style=\"background-image:url(";
        // line 12
        echo twig_escape_filter($this->env, ($context["template_path"] ?? null), "html", null, true);
        echo "/images/global/content/table-headline-border.gif);\"></span>
\t\t\t\t\t\t\t<span class=\"CaptionEdgeLeftBottom\" style=\"background-image:url(";
        // line 13
        echo twig_escape_filter($this->env, ($context["template_path"] ?? null), "html", null, true);
        echo "/images/global/content/box-frame-edge.gif);\"></span>
\t\t\t\t\t\t\t<span class=\"CaptionEdgeRightBottom\" style=\"background-image:url(";
        // line 14
        echo twig_escape_filter($this->env, ($context["template_path"] ?? null), "html", null, true);
        echo "/images/global/content/box-frame-edge.gif);\"></span>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div><table class=\"Table1\" cellpadding=\"0\" cellspacing=\"0\">
\t\t\t\t\t
\t\t\t\t\t<tbody><tr>
\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t<div class=\"InnerTableContainer\">
\t\t\t\t\t\t\t\t<table style=\"width:100%;\">
\t\t\t\t\t\t\t\t\t<tbody><tr>
\t\t\t\t\t\t\t\t\t\t<td width=\"150\" valign=\"top\">
\t\t\t\t\t\t\t\t\t\t<b>Leader: </b>
\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t\t\t<select name=\"name\">
\t\t\t\t\t\t\t\t\t\t\t";
        // line 28
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["players"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["player"]) {
            // line 29
            echo "\t\t\t\t\t\t\t\t\t\t\t<option>";
            echo twig_escape_filter($this->env, $context["player"], "html", null, true);
            echo "</option>
\t\t\t\t\t\t\t\t\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['player'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 31
        echo "\t\t\t\t\t\t\t\t\t\t</select><br/>
\t\t\t\t\t\t\t\t\t\t<span style=\"font-size: 10px\">(Name of leader of new guild.)</span>
\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t<td width=\"150\" valign=\"top\"><b>Guild name: </b></td>
\t\t\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t\t\t<input name=\"guild\" value=\"\" size=\"30\" maxlength=\"50\"/><br/>
\t\t\t\t\t\t\t\t\t\t<span style=\"font-size: 10px\">(Here write name of your new guild.)</span></td>
\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t</tbody></table>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</td>
\t\t\t\t\t</tr>
\t\t\t\t</tbody></table>
\t\t\t</div>
\t<br/>
\t<table border=0 width=100%>
\t\t<tr>
\t\t\t<td align=\"center\">
\t\t\t\t<img src=\"";
        // line 51
        echo twig_escape_filter($this->env, ($context["template_path"] ?? null), "html", null, true);
        echo "/images/general/blank.gif\" width=120 height=1 border=0><br/>
\t\t\t</td>
\t\t\t<td align=\"center\" valign=\"top\">
\t\t\t\t";
        // line 54
        echo twig_include($this->env, $context, "buttons.submit.html.twig");
        echo "
</form>
\t\t\t</td>
\t\t\t<td align=\"center\">
\t\t\t\t<form  action=\"?subtopic=guilds\" method=\"post\">
\t\t\t\t\t";
        // line 59
        echo twig_include($this->env, $context, "buttons.back.html.twig");
        echo "
\t\t\t\t</form>
\t\t\t</td>
\t\t\t<td align=\"center\">
\t\t\t\t<img src=\"";
        // line 63
        echo twig_escape_filter($this->env, ($context["template_path"] ?? null), "html", null, true);
        echo "/images/general/blank.gif\" width=\"120\" height=\"1\" border=\"0\"><br>
\t\t\t</td>
\t\t</tr>
\t</table>";
    }

    public function getTemplateName()
    {
        return "guilds.create.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  152 => 63,  145 => 59,  137 => 54,  131 => 51,  109 => 31,  100 => 29,  96 => 28,  79 => 14,  75 => 13,  71 => 12,  67 => 11,  63 => 10,  59 => 9,  55 => 8,  51 => 7,  47 => 6,  40 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "guilds.create.html.twig", "/var/www/war/system/templates/guilds.create.html.twig");
    }
}
