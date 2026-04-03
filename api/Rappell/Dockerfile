FROM php:8.4-apache

# 1. Installer les extensions PDO pour MySQL
RUN docker-php-ext-install pdo pdo_mysql

# 2. Activer le mod_rewrite d'Apache (utile pour les API)
RUN a2enmod rewrite

# 3. Configurer le dossier de travail
WORKDIR /var/www/html

# 4. Créer le dossier public s'il n'existe pas et copier le code
COPY . /var/www/html/

# 5. Fixer le DocumentRoot sur /public (si ton index.php est dedans)
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 6. Droits d'accès pour Apache
RUN chown -R www-data:www-data /var/www/html
