FROM php:8.1-apache

RUN a2enmod rewrite headers

COPY docker/php/php.ini /usr/local/etc/php/php.ini
COPY docker/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY src/ /var/www/html/

RUN mkdir -p /var/www/html/challenge/3/files && \
    echo "FLAG{dir_listing_secrets}" > /var/www/html/challenge/3/files/flag.txt && \
    printf "db_user=admin\ndb_pass=s3cr3t\ndb_host=internal-db.corp\n" > /var/www/html/challenge/3/files/db.conf && \
    printf "API_KEY=sk-prod-8f2a9c1e4b7d3f6a\nAPI_SECRET=xK9mP2qR5tW8yZ1n\n" > /var/www/html/challenge/3/files/.env.bak

RUN echo "FLAG{lfi_basic_passwd_read}" > /app_secret.txt && \
    chmod 644 /app_secret.txt

RUN echo "FLAG{extension_append_bypass}" > /lfi_secret2.txt && \
    chmod 644 /lfi_secret2.txt

RUN echo "FLAG{blacklist_str_replace_bypass}" > /lfi_secret4.txt && \
    chmod 644 /lfi_secret4.txt

RUN mkdir -p /var/log/lfilab && \
    echo "" > /var/log/lfilab/app.log && \
    chmod 666 /var/log/lfilab/app.log

# Secret only retrievable via actual RCE (log poisoning), not direct LFI —
# lives outside the webroot. Readable by www-data (so injected PHP code can
# read it after achieving RCE) but not exposed via any direct URL/static route.
RUN echo "FLAG{log_poisoning_rce}" > /var/lfilab_rce_secret.txt && \
    chown www-data:www-data /var/lfilab_rce_secret.txt && \
    chmod 400 /var/lfilab_rce_secret.txt

RUN echo "FLAG{php_input_wrapper}" > /var/lfilab_wrapper_secret.txt && \
    chown www-data:www-data /var/lfilab_wrapper_secret.txt && \
    chmod 400 /var/lfilab_wrapper_secret.txt

RUN printf '<?php\n// TODO: rotate this - temp secret used during the pages/ refactor, see /lfi_secret2.txt for the old backup copy\necho "FLAG{php_filter_base64}";\n' > /var/www/html/challenge/6/secret_config.php

RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html

EXPOSE 80
