<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* home_page/index.html.twig */
class __TwigTemplate_b11564bb0261baaac17b8ec609ee1b86 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home_page/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "home_page/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Hello HomePageController!";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "<style>
    .example-wrapper { margin: 1em auto; max-width: 800px; width: 95%; font: 18px/1.5 sans-serif; }
    .example-wrapper code { background: #F5F5F5; padding: 2px 6px; }
</style>

<div class=\"example-wrapper\">
    <h1>Prekar</h1>
    <br>
    <h2>Le site est en cours de construction</h2>
<<<<<<< HEAD
    <!-- Ajouter un bouton pour rediriger vers la page d'ajout d'une voiture -->
    ";
        // line 16
        if ((isset($context["isLoueur"]) || array_key_exists("isLoueur", $context) ? $context["isLoueur"] : (function () { throw new RuntimeError('Variable "isLoueur" does not exist.', 16, $this->source); })())) {
            // line 17
            yield "        <div>
            <a href=\"";
            // line 18
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("voiture_ajouter");
            yield "\" class=\"btn btn-primary\">Ajouter une voiture</a>
        </div>
        <div>
            <a href=\"";
            // line 21
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_create");
            yield "\" class=\"btn btn-primary\">Ajouter une offre de location</a>
        </div>
    ";
        }
        // line 24
        yield "    <div>
        <a href=\"";
        // line 25
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_list");
        yield "\" class=\"btn btn-primary\">Afficher la liste des offres</a>
    </div>
    ";
        // line 27
        if ((isset($context["isEmprunteur"]) || array_key_exists("isEmprunteur", $context) ? $context["isEmprunteur"] : (function () { throw new RuntimeError('Variable "isEmprunteur" does not exist.', 27, $this->source); })())) {
            // line 28
            yield "    <div>
        <a href=\"";
            // line 29
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_session_favoris");
            yield "\" class=\"btn btn-primary\">Afficher la liste des favoris</a>
    </div>
        <div>
            <a href=\"";
            // line 32
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("reservation_index");
            yield "\" class=\"btn btn-primary\">Afficher la liste des réservation</a>
        </div>
    ";
        }
        // line 35
        yield "

</div>
=======
    <h2>Votre session ID est : ";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["session_id"]) || array_key_exists("session_id", $context) ? $context["session_id"] : (function () { throw new RuntimeError('Variable "session_id" does not exist.', 15, $this->source); })()), "html", null, true);
        yield "</h2>
    </div>
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "home_page/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
<<<<<<< HEAD
        return array (  139 => 35,  133 => 32,  127 => 29,  124 => 28,  122 => 27,  117 => 25,  114 => 24,  108 => 21,  102 => 18,  99 => 17,  97 => 16,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
=======
        return array (  96 => 15,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Hello HomePageController!{% endblock %}

{% block body %}
<style>
    .example-wrapper { margin: 1em auto; max-width: 800px; width: 95%; font: 18px/1.5 sans-serif; }
    .example-wrapper code { background: #F5F5F5; padding: 2px 6px; }
</style>

<div class=\"example-wrapper\">
    <h1>Prekar</h1>
    <br>
    <h2>Le site est en cours de construction</h2>
<<<<<<< HEAD
    <!-- Ajouter un bouton pour rediriger vers la page d'ajout d'une voiture -->
    {% if isLoueur %}
        <div>
            <a href=\"{{ path('voiture_ajouter') }}\" class=\"btn btn-primary\">Ajouter une voiture</a>
        </div>
        <div>
            <a href=\"{{ path('app_offre_create') }}\" class=\"btn btn-primary\">Ajouter une offre de location</a>
        </div>
    {% endif %}
    <div>
        <a href=\"{{ path('app_offre_list') }}\" class=\"btn btn-primary\">Afficher la liste des offres</a>
    </div>
    {% if isEmprunteur %}
    <div>
        <a href=\"{{ path('app_session_favoris') }}\" class=\"btn btn-primary\">Afficher la liste des favoris</a>
    </div>
        <div>
            <a href=\"{{ path('reservation_index') }}\" class=\"btn btn-primary\">Afficher la liste des réservation</a>
        </div>
    {% endif %}


</div>
{% endblock %}
", "home_page/index.html.twig", "/home/sofiane/work/S6/prekar/prekar_ppil_s6/prekar/templates/home_page/index.html.twig");
=======
    <h2>Votre session ID est : {{ session_id }}</h2>
    </div>
{% endblock %}
", "home_page/index.html.twig", "/home/keita/Bureau/Cours/S6/PPIL/prekar_ppil_s6/prekar/templates/home_page/index.html.twig");
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
