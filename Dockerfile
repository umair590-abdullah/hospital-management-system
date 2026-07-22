FROM php:8.2-apache

# Install OS dependencies required for Microsoft SQL Server drivers
RUN apt-get update && apt-get install -y \
    gnupg2 \
    curl \
    unixodbc-dev \
    libsqlsrv-dev \
    && rm -rf /var/lib/apt/lists/*

# Add Microsoft repository key and list
RUN curl -fsSL https://packages.microsoft.com/keys/microsoft.asc | gpg --dearmor -o /usr/share/keyrings/microsoft-prod.gpg \
    && curl -fsSL https://packages.microsoft.com/config/debian/12/prod.list > /etc/apt/sources.list.d/mssql-release.list

# Install Microsoft ODBC Driver 18 for SQL Server
RUN apt-get update && ACCEPT_EULA=Y apt-get install -y msodbcsql18

# Install PHP sqlsrv and pdo_sqlsrv extensions via PECL
RUN pecl install sqlsrv pdo_sqlsrv \
    && docker-php-ext-enable sqlsrv pdo_sqlsrv

# Copy your web files to Apache root
COPY . /var/www/html/

EXPOSE 80
