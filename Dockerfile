FROM php:8.3-cli
RUN docker-php-ext-install pdo_mysql
WORKDIR /app
COPY . .
ENV PORT=8080
EXPOSE 8080
CMD ["sh", "-c", "php docker/init-db.php; exec php -S 0.0.0.0:${PORT} -t public"]
