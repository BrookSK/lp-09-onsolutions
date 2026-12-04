<?php
// Padrões desta LP (versionado). O que for salvo no painel fica em admin/data/config.php.
$json = <<<'JSON'
{
  "site": {
    "name": "ON Solutions Brasil",
    "url": "https://onsolutionsbrasil.com.br/lp/inteligencia-artificial-para-empresas/",
    "lang": "pt-BR",
    "locale": "pt_BR"
  },
  "seo": {
    "title": "Inteligência Artificial para Empresas | ON Solutions Brasil",
    "description": "Inteligência artificial para empresas, sem modismo: cada solução nasce de um problema real do seu negócio. Converse com a ON e peça orçamento no WhatsApp.",
    "keywords": "inteligência artificial para empresas, ia para empresas, ia generativa, automação com ia, agentes de ia, consultoria em inteligência artificial, desenvolvimento de ia",
    "author": "ON Solutions Brasil",
    "robots_index": true,
    "robots_follow": true,
    "max_snippet": true,
    "hreflang": true,
    "legal_robots": "noindex,follow",
    "og_title": "Inteligência Artificial para Empresas | ON Solutions Brasil",
    "og_description": "Inteligência artificial para empresas, sem modismo: cada solução nasce de um problema real do seu negócio. Converse com a ON e peça orçamento no WhatsApp.",
    "og_image": "og-image.png",
    "og_image_alt": "Inteligência artificial para empresas | ON Solutions Brasil",
    "og_image_wide": true
  },
  "schema": {
    "enabled": true,
    "org_name": "ON Solutions Brasil",
    "org_url": "https://onsolutionsbrasil.com.br/",
    "org_logo": "assets/img/logo-onsolutions.png",
    "phone": "+55 11 97224-3329",
    "contact_phone": "+55 11 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "country": "BR",
    "service_name": "Inteligência artificial para empresas",
    "service_type": "Inteligência artificial",
    "area_served": "Brasil",
    "faq": true
  },
  "contact": {
    "wa_number": "5511972243329",
    "wa_display": "(11) 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "append_origin": true,
    "display_orig": "(11) 97224-3329",
    "email_orig": "contato@onsolutionsbrasil.com.br"
  },
  "smtp": {
    "port": "587",
    "secure": "tls",
    "from_name": "ON Solutions Brasil",
    "from_email": "contato@onsolutionsbrasil.com.br",
    "reply_to": "contato@onsolutionsbrasil.com.br",
    "notify_to": "contato@onsolutionsbrasil.com.br"
  },
  "sitemap": {
    "enabled": true
  },
  "admin": {
    "user": "admin",
    "hash": "$2y$12$u8m3qhIeuWyIXDqP7cv1kOuIFaK/YWcL7ssftv5LzA48H8O1gdn4S"
  }
}
JSON;
return json_decode($json, true);
