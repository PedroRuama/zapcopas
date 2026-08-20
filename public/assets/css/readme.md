Se o Cliente A quiser um CSS diferente apenas na página de visão geral, ele não mexe no Core. Ele cria um arquivo em public/css/visao_geral_custom.css no repositório dele e altera a view dele para apontar para /css/visao_geral_custom.css (sem a palavra assets, pois ele está acessando a própria pasta public nativa do servidor dele).



ai em vez de apontar para o /assets/ aponta para o /css/visao_geral_custom.css no roteador do index