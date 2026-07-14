# Imagem base: PHP 8.2 com PHP-FPM (FastCGI Process Manager)
FROM php:8.2-fpm

# Instala dependências do sistema necessárias para compilar extensões PHP
RUN apt-get update && apt-get install -y \
    git \                   
    unzip \                 
    libpng-dev \            
    libjpeg62-turbo-dev \   
    libfreetype6-dev \      
    libonig-dev \           
    libxml2-dev \           
    libzip-dev \            
    libicu-dev \            
    zip \                   
    # Configura a extensão GD com suporte a FreeType e JPEG
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    # Instala as extensões PHP necessárias
    && docker-php-ext-install \
        mbstring \          
        exif \              
        pcntl \             
        bcmath \            
        gd \                
        zip \               
        intl \              
    # Remove cache do apt para reduzir o tamanho da imagem
    && rm -rf /var/lib/apt/lists/*

# Copia o binário do Composer 2 de uma imagem oficial (multi-stage build)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Define o diretório de trabalho dentro do container
WORKDIR /var/www/html

# Cria um projeto CodeIgniter 4 limpo usando o Composer
RUN composer create-project codeigniter4/appstarter . --no-interaction

# Copia os arquivos da aplicação para dentro do container
COPY app/Controllers/ app/Controllers/    
COPY app/Views/ app/Views/                
COPY app/Config/Routes.php app/Config/Routes.php  
COPY .env .env                            

# Ajusta permissões da pasta writable para o usuário do PHP-FPM (www-data)
# Essa pasta é usada pelo CI4 para logs, cache e sessões
RUN chown -R www-data:www-data /var/www/html/writable

# Expõe a porta 9000 (padrão do PHP-FPM para comunicação com o Nginx)
EXPOSE 9000

# Comando de inicialização: executa o PHP-FPM em foreground
CMD ["php-fpm"]
