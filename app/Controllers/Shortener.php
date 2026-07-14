<?php

// Define o namespace do controller dentro da estrutura do CodeIgniter 4
namespace App\Controllers;

// Importa a exceção para páginas não encontradas (erro 404)
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Controller principal do encurtador de links.
 * Responsável por gerar códigos de 6 caracteres para URLs e exibir no formato domínio+código.
 * Utiliza sessão para armazenar o mapeamento código → URL original.
 */
class Shortener extends BaseController
{
    /**
     * Exibe a página inicial com o formulário de encurtamento.
     * Rota: GET /
     */
    public function index()
    {
        return view('shortener/index');
    } 

    /**
     * Processa o formulário e gera o link encurtado.
     * Rota: POST /
     */
    public function create()
    {
        // Define as regras de validação para a URL enviada pelo usuário
        $rules = [
            'original_url' => 'required|valid_url|max_length[2048]',
            // required: campo obrigatório
            // valid_url: deve ser uma URL com formato válido
            // max_length[2048]: limite máximo de 2048 caracteres
        ];

        // Valida a entrada; se falhar, retorna à view com os erros
        if (! $this->validate($rules)) {
            return view('shortener/index', [
                'errors' => $this->validator->getErrors(),
            ]);
        }

        // Obtém a URL original enviada via POST
        $originalUrl = $this->request->getPost('original_url');

        // Codifica a URL em base64 URL-safe para gerar o código curto
        $code = $this->encode($originalUrl);

        // Extrai o domínio da URL original para exibição visual
        // Ex: "https://www.exemplo.com/pagina" → "exemplo.com"
        $parsedUrl = parse_url($originalUrl);
        $displayDomain = $parsedUrl['host'] ?? '';
        // Remove o "www." para exibição mais limpa
        $displayDomain = preg_replace('/^www\./', '', $displayDomain);

        // Retorna a view com os dados do link encurtado (domínio + código)
        return view('shortener/index', [
            'shortUrl'      => base_url($code),    // Link real funcional (com localhost)
            'shortCode'     => $code,              // Código de 6 caracteres
            'displayDomain' => $displayDomain,     // Domínio visual extraído da URL original
        ]);
    }

    /**
     * Recebe o código curto da URL, decodifica e redireciona para a URL original.
     * Rota: GET /{code}
     */
    public function redirect(string $code)
    {
        // Decodifica o código base64 URL-safe de volta para a URL original
        $url = $this->decode($code);

        // Valida se a decodificação retornou uma URL válida
        // Caso contrário, lança erro 404
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Redireciona o usuário para a URL original
        return redirect()->to($url);
    }

    /**
     * Codifica uma URL em um código curto de 6 caracteres.
     *
     * Processo:
     * 1. md5() - gera hash da URL para garantir consistência
     * 2. base64_encode() - converte o hash para base64
     * 3. strtr(... '+/', '-_') - substitui caracteres não seguros para URL
     * 4. substr(... 0, 6) - pega apenas os primeiros 6 caracteres
     * 
     * Nota: Armazena o mapeamento código->URL para decodificação
     */
    private function encode(string $url): string
    {
        // Gera hash consistente da URL
        $hash = md5($url);
        
        // Converte para base64 URL-safe e pega 6 caracteres
        $shortCode = substr(strtr(base64_encode($hash), '+/', '-_'), 0, 6);
        
        // Armazena o mapeamento no cache de sessão para decodificação
        $session = session();
        $urlMap = $session->get('url_mapping') ?? [];
        $urlMap[$shortCode] = $url;
        $session->set('url_mapping', $urlMap);
        
        return $shortCode;
    }

    /**
     * Decodifica um código de 6 caracteres de volta para a URL original.
     *
     * Processo:
     * 1. Busca no mapeamento de sessão o código correspondente
     * 2. Retorna a URL original se encontrada
     * 
     * Retorna false caso o código não seja encontrado.
     */
    private function decode(string $code): string|false
    {
        $session = session();
        $urlMap = $session->get('url_mapping') ?? [];
        
        return $urlMap[$code] ?? false;
    }
}
