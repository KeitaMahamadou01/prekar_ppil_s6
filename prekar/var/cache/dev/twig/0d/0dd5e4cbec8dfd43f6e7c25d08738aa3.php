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

/* base.html.twig */
class __TwigTemplate_78d6ec81f78208862945a91e87d6de7e extends Template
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

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'javascripts' => [$this, 'block_javascripts'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
    <link rel=\"stylesheet\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/style.css"), "html", null, true);
        yield "\">
    <link rel=\"icon\" href=\"data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 128 128%22><text y=%221.2em%22 font-size=%2296%22>⚫️</text><text y=%221.3em%22 x=%220.2em%22 font-size=%2276%22 fill=%22%23fff%22>sf</text></svg>\">
<<<<<<< HEAD
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css\">

    ";
        // line 11
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 12
        yield "    ";
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 13
=======

    ";
        // line 10
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 11
        yield "    ";
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 12
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        yield "</head>
<body>
<header>
    <nav>
        <div class=\"logo\">
            <h1>Prekar</h1>
            <a href=\"";
<<<<<<< HEAD
        // line 19
=======
        // line 18
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home_page");
        yield "\" class=\"home-link\">Accueil</a>
        </div>
        <ul class=\"auth-links\">
            ";
<<<<<<< HEAD
        // line 22
        if (CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 22, $this->source); })()), "user", [], "any", false, false, false, 22)) {
            // line 23
            yield "                <li><a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_tableau_de_bord");
            yield "\">Tableau de Bord</a></li>
                <li><a href=\"";
            // line 24
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_page_profil_utilisateur");
            yield "\">Mon Profil</a></li>
                <li><a href=\"";
            // line 25
=======
        // line 21
        if (CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 21, $this->source); })()), "user", [], "any", false, false, false, 21)) {
            // line 22
            yield "                <li><a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_page_profil_utilisateur");
            yield "\">Mon Profil</a></li>
                <li><a href=\"";
            // line 23
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
            yield "\">Déconnexion</a></li>
            ";
        } else {
<<<<<<< HEAD
            // line 27
=======
            // line 25
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            yield "                <li><a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\">Connexion</a></li>
                <li><a href=\"";
<<<<<<< HEAD
            // line 28
=======
            // line 26
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
            yield "\">Inscription</a></li>
            ";
        }
<<<<<<< HEAD
        // line 30
=======
        // line 28
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        yield "        </ul>
    </nav>
</header>

<main>
    ";
<<<<<<< HEAD
        // line 35
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 36
=======
        // line 33
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 34
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        yield "</main>

<footer>
    <p>© 2025 Prekar - Tous droits réservés</p>
</footer>
</body>
<<<<<<< HEAD
</html>
";
=======
</html>";
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Prekar";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

<<<<<<< HEAD
    // line 11
=======
    // line 10
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

<<<<<<< HEAD
    // line 12
=======
    // line 11
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

<<<<<<< HEAD
    // line 35
=======
    // line 33
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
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
        return array (  185 => 35,  169 => 12,  153 => 11,  136 => 6,  121 => 36,  119 => 35,  112 => 30,  107 => 28,  102 => 27,  97 => 25,  93 => 24,  88 => 23,  86 => 22,  80 => 19,  72 => 13,  69 => 12,  67 => 11,  60 => 7,  56 => 6,  49 => 1,);
=======
        return array (  179 => 33,  163 => 11,  147 => 10,  130 => 6,  116 => 34,  114 => 33,  107 => 28,  102 => 26,  97 => 25,  92 => 23,  87 => 22,  85 => 21,  79 => 18,  71 => 12,  68 => 11,  66 => 10,  60 => 7,  56 => 6,  49 => 1,);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>{% block title %}Prekar{% endblock %}</title>
    <link rel=\"stylesheet\" href=\"{{ asset('css/style.css') }}\">
    <link rel=\"icon\" href=\"data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 128 128%22><text y=%221.2em%22 font-size=%2296%22>⚫️</text><text y=%221.3em%22 x=%220.2em%22 font-size=%2276%22 fill=%22%23fff%22>sf</text></svg>\">
<<<<<<< HEAD
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css\">
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    {% block stylesheets %}{% endblock %}
    {% block javascripts %}{% endblock %}
</head>
<body>
<header>
    <nav>
        <div class=\"logo\">
            <h1>Prekar</h1>
            <a href=\"{{ path('app_home_page') }}\" class=\"home-link\">Accueil</a>
        </div>
        <ul class=\"auth-links\">
            {% if app.user %}
<<<<<<< HEAD
                <li><a href=\"{{ path('app_tableau_de_bord') }}\">Tableau de Bord</a></li>
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
                <li><a href=\"{{ path('app_page_profil_utilisateur') }}\">Mon Profil</a></li>
                <li><a href=\"{{ path('app_logout') }}\">Déconnexion</a></li>
            {% else %}
                <li><a href=\"{{ path('app_login') }}\">Connexion</a></li>
                <li><a href=\"{{ path('app_register') }}\">Inscription</a></li>
            {% endif %}
        </ul>
    </nav>
</header>

<main>
    {% block body %}{% endblock %}
</main>

<footer>
    <p>© 2025 Prekar - Tous droits réservés</p>
</footer>
</body>
<<<<<<< HEAD
</html>
", "base.html.twig", "/home/sofiane/work/S6/prekar/prekar_ppil_s6/prekar/templates/base.html.twig");
=======
</html>", "base.html.twig", "/home/keita/Bureau/Cours/S6/PPIL/prekar_ppil_s6/prekar/templates/base.html.twig");
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
