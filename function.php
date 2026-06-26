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