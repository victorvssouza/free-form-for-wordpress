# Configuração do Formulário de Contato WordPress

Este guia explica como configurar o envio de e-mails do formulário de contato utilizando os plugins **WPCode** e **Go SMTP**.

---

# Pré-requisitos

Instale os seguintes plugins:

- WPCode
- Go SMTP

---

# 1. Configurar o WPCode

Após instalar o plugin:

1. Acesse **WPCode → Add Snippet**.
2. Escolha **PHP Snippet**.
3. Cole o código abaixo.
4. Altere o e-mail em:

```php
define('MEU_EMAIL_RECEBIMENTO', 'email@email.com');
```

Substitua por seu e-mail real.

## Código PHP

```php
add_action('wp_ajax_enviar_formulario_customizado', 'tratar_envio_formulario');
add_action('wp_ajax_nopriv_enviar_formulario_customizado', 'tratar_envio_formulario');

function tratar_envio_formulario() {
    // E-mail que receberá os novos projetos
    define('MEU_EMAIL_RECEBIMENTO', 'email@email.com');

    // Sanitização dos dados
    $nome     = sanitize_text_field($_POST['vport_name']);
    $email    = sanitize_email($_POST['vport_email']);
    $assunto  = sanitize_text_field($_POST['vport_subject']);
    $mensagem = sanitize_textarea_field($_POST['vport_message']);

    // Validação do e-mail
    if (!is_email($email)) {
        wp_send_json_error('Por favor, insira um endereço de e-mail válido.');
    }

    // -------------------------------
    // E-mail enviado para o administrador
    // -------------------------------

    $titulo_admin = "Novo Projeto: " . $assunto;

    $corpo_admin  = "Você recebeu um novo contato pelo site:\n\n";
    $corpo_admin .= "Nome: $nome\n";
    $corpo_admin .= "E-mail do Cliente: $email\n";
    $corpo_admin .= "Tipo de Projeto: $assunto\n\n";
    $corpo_admin .= "Mensagem:\n$mensagem\n";

    $headers_admin = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $nome . ' <' . $email . '>'
    );

    $enviado_admin = wp_mail(
        MEU_EMAIL_RECEBIMENTO,
        $titulo_admin,
        $corpo_admin,
        $headers_admin
    );

    // -------------------------------
    // E-mail de confirmação ao cliente
    // -------------------------------

    $titulo_cliente = "Recebemos sua mensagem sobre: " . $assunto;

    $corpo_cliente  = "Olá, $nome!\n\n";
    $corpo_cliente .= "Obrigado por entrar em contato. Este e-mail confirma que recebemos sua solicitação com sucesso.\n";
    $corpo_cliente .= "Responderemos em até 24 horas úteis.\n\n";
    $corpo_cliente .= "--- Resumo ---\n";
    $corpo_cliente .= "Projeto: $assunto\n";
    $corpo_cliente .= "Mensagem: $mensagem\n\n";
    $corpo_cliente .= "Atenciosamente,\nVS Souza";

    $headers_cliente = array(
        'Content-Type: text/plain; charset=UTF-8'
    );

    $enviado_cliente = wp_mail(
        $email,
        $titulo_cliente,
        $corpo_cliente,
        $headers_cliente
    );

    // Retorno AJAX
    if ($enviado_admin) {
        wp_send_json_success(
            'Formulário enviado com sucesso! Verifique sua caixa de entrada.'
        );
    } else {
        wp_send_json_error(
            'Erro ao processar o envio pelo servidor. Verifique as configurações do Go SMTP.'
        );
    }
}
```

---

# 2. Configurar o Go SMTP

Após instalar o plugin, configure os seguintes campos:

## Dados do remetente

| Campo | Valor |
|--------|-------|
| From Email | `seuemail@gmail.com` |
| From Name | Nome da empresa ou responsável |
| Force From Email | ✅ Ativado |
| Force From Name | ✅ Ativado |

---

## Configuração SMTP

| Campo | Valor |
|--------|-------|
| Mailer | Other SMTP |
| SMTP Host | `smtp.gmail.com` |
| Encryption | TLS |
| SMTP Port | 587 |
| SMTP Username | `seuemail@gmail.com` |
| SMTP Password | Senha de aplicativo do Google |

---

# 3. Criar senha de aplicativo do Google

O Gmail não aceita mais a senha normal da conta para SMTP.

Crie uma **Senha de App** acessando:

https://myaccount.google.com/apppasswords

Depois:

1. Faça login na conta Google.
2. Gere uma nova senha de aplicativo.
3. Copie a senha gerada.
4. Cole no campo **SMTP Password** do Go SMTP.

---

# Funcionamento

Quando um visitante enviar o formulário:

- ✅ O administrador recebe um e-mail contendo os dados do projeto.
- ✅ O cliente recebe automaticamente um e-mail de confirmação.
- ✅ O e-mail do administrador possui **Reply-To**, permitindo responder diretamente ao cliente.

---

# Personalização

Altere apenas esta linha para definir quem receberá os novos contatos:

```php
define('MEU_EMAIL_RECEBIMENTO', 'email@email.com');
```

Também é possível personalizar:

- Texto do e-mail para o cliente
- Assunto dos e-mails
- Assinatura
- Tempo informado de resposta
- Nome da empresa

---

# Observações

- Certifique-se de que o SMTP esteja funcionando antes de testar o formulário.
- Recomenda-se enviar um e-mail de teste pelo Go SMTP antes de validar o formulário.
- Caso o envio falhe, verifique:
  - Usuário SMTP
  - Senha de aplicativo
  - Porta (587)
  - TLS habilitado
  - Conta Google com autenticação em duas etapas ativada.
