FROM node:24-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json gulpfile.js ./
COPY src ./src
COPY public ./public
RUN npm ci && npm run build

FROM dunglas/frankenphp:1-php8.4-alpine AS runtime
RUN apk add --no-cache unzip \
    && install-php-extensions curl mbstring pdo_pgsql pgsql \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'upload_max_filesize=6M\npost_max_size=8M\n' > "$PHP_INI_DIR/conf.d/uploads.ini"
WORKDIR /app
COPY . .
COPY --from=frontend /app/public/build ./public/build
COPY --from=frontend /app/public/dist ./public/dist
COPY --from=frontend /app/public/plugins ./public/plugins
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --no-interaction --no-progress --optimize-autoloader
COPY Caddyfile /etc/caddy/Caddyfile
ENV APP_ENV=production \
    APP_DEBUG=false \
    PORT=80 \
    SESSION_COOKIE_SECURE=true
EXPOSE 80
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
