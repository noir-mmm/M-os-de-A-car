# Mãos de Açúcar - Site de Confeitaria

Este é um projeto completo de um site de confeitaria desenvolvido em PHP, baseado no wireframe fornecido. O sistema inclui funcionalidades de e-commerce, carrinho de compras, sistema de login e painel administrativo.

## 📁 Estrutura do Projeto

```
maos_acucar_site/
├── admin/                      # Painel administrativo
│   ├── includes/
│   │   ├── header.php         # Cabeçalho do admin
│   │   └── footer.php         # Rodapé do admin
│   ├── index.php              # Dashboard principal
│   ├── login.php              # Login do administrador
│   ├── produtos.php           # Gerenciamento de produtos
│   ├── pedidos.php            # Gerenciamento de pedidos
│   ├── usuarios.php           # Gerenciamento de usuários
│   └── relatorios.php         # Relatórios e estatísticas
├── includes/
│   ├── header.php             # Cabeçalho do site
│   └── footer.php             # Rodapé do site
├── pages/
│   ├── product.php            # Página de detalhes do produto
│   ├── cart.php               # Página do carrinho
│   └── login.php              # Login/cadastro de usuários
├── public/
│   ├── css/
│   │   └── style.css          # Estilos principais
│   ├── images/                # Imagens dos produtos
│   └── js/                    # Scripts JavaScript
├── index.php                  # Página inicial
└── README.md                  # Este arquivo
```

## 🚀 Funcionalidades

### Site Principal
- **Página Inicial**: Listagem de produtos em cards organizados por categoria
- **Detalhes do Produto**: Página individual com informações completas e opção de adicionar ao carrinho
- **Carrinho de Compras**: Visualização, edição de quantidades e remoção de produtos
- **Sistema de Login**: Cadastro e autenticação de usuários
- **Menu Lateral**: Navegação responsiva com opções principais
- **Design Responsivo**: Compatível com desktop e mobile

### Painel Administrativo
- **Dashboard**: Visão geral com estatísticas e atividades recentes
- **Gerenciamento de Produtos**: CRUD completo de produtos
- **Gerenciamento de Pedidos**: Visualização e controle de status dos pedidos
- **Gerenciamento de Usuários**: Administração de contas de clientes
- **Relatórios**: Gráficos e estatísticas de vendas

## 🛠️ Tecnologias Utilizadas

- **Backend**: PHP 7.4+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework CSS**: Bootstrap 5.3
- **Ícones**: Bootstrap Icons
- **Gráficos**: Chart.js (para relatórios)
- **Sessões**: PHP Sessions para autenticação

## 📋 Pré-requisitos

- Servidor web (Apache/Nginx)
- PHP 7.4 ou superior
- Navegador web moderno

## 🔧 Instalação

1. **Clone ou baixe o projeto**
   ```bash
   git clone [url-do-repositorio]
   ```

2. **Configure o servidor web**
   - Aponte o document root para a pasta do projeto
   - Certifique-se de que o PHP está habilitado

3. **Acesse o site**
   - Site principal: `http://localhost/maos_acucar_site/`
   - Painel admin: `http://localhost/maos_acucar_site/admin/`

## 👤 Credenciais de Teste

### Usuário do Site
- **Email**: usuario@exemplo.com
- **Senha**: 123456

### Administrador
- **Email**: admin@maosdeacucar.com
- **Senha**: admin123

## 🎨 Características do Design

- **Paleta de Cores**: Tons de azul-petróleo (#1a434e) com gradientes
- **Tipografia**: Segoe UI para melhor legibilidade
- **Componentes**: Cards com sombras e efeitos hover
- **Animações**: Transições suaves e micro-interações
- **Layout**: Grid responsivo com Bootstrap

## 📱 Responsividade

O site foi desenvolvido com abordagem mobile-first e inclui:
- Breakpoints para diferentes tamanhos de tela
- Menu lateral colapsível
- Cards adaptáveis
- Formulários otimizados para touch

## 🔒 Segurança

- Validação de sessões
- Proteção contra acesso não autorizado ao admin
- Sanitização básica de inputs
- Estrutura preparada para implementação de CSRF tokens

## 🚧 Funcionalidades Futuras

- Integração com banco de dados MySQL
- Sistema de pagamento
- Upload real de imagens
- Envio de emails
- API REST
- Sistema de avaliações
- Notificações push

## 📝 Notas de Desenvolvimento

- **Simulação de Dados**: Atualmente usa arrays PHP para simular dados do banco
- **Sessões**: Sistema de carrinho e login baseado em sessões PHP
- **Modularidade**: Código organizado em includes para reutilização
- **Comentários**: Código documentado para facilitar manutenção

## 🤝 Contribuição

Para contribuir com o projeto:
1. Faça um fork do repositório
2. Crie uma branch para sua feature
3. Commit suas mudanças
4. Push para a branch
5. Abra um Pull Request

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo LICENSE para mais detalhes.

## 📞 Suporte

Para dúvidas ou suporte, entre em contato através do email: suporte@maosdeacucar.com

---

**Desenvolvido com ❤️ para a Mãos de Açúcar**

