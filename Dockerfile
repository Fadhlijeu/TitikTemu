FROM php:8.3-cli
RUN docker-php-ext-install pdo_mysql
WORKDIR /app
COPY . .
ENV PORT=8080
EXPOSE 8080
CMD ["sh", "-c", "php docker/init-db.php; exec php -d upload_max_filesize=8M -d post_max_size=16M -S 0.0.0.0:${PORT} -t public"]
