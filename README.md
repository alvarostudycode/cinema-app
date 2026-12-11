Caso o projeto não tenha sido criado e se comece do 0 , seguir :
Primeiro, abrir o terminal (CMD ou PowerShell), entrar na pasta onde queremos guardar o projeto e executar o seguinte comando:

git clone https://github.com/alvarostudycode/cinema-app.git

Após isso, entrar na pasta do projeto (caso não se tenha entrado no diretorio):

cd cinema-app

Caso seguido pela pasta zipada, começar por:

Executar o comando "composer install" para instalar todas as dependências necessárias para o projeto funcionar. De notar que pode demorar algum tempo a instalar os auto-load files.  E após isso: "npm install" , "npm run build" . 

Após isso: Executar "Copy-Item .env.example .env"  para criar o ficheiro .env, onde ficam guardadas as configurações locais do projeto. Alterar(caso ainda não esteja, mas deve já estar por causa do env.example) , a db connection para DB_CONNECTION=mysql e DB_DATABASE=cinema_app, e o nome da app (facultativo) para APP_NAME="Cinema App" .

Executar "php artisan key:generate" para gerar a chave de segurança necessária. ( Não roda sem isto).

Abrir o XAMPP e iniciar o MySQL e Apache. Depois, entrar no phpMyAdmin através de http://localhost/phpmyadmin e criar uma base de dados com o nome cinema_app, e o utf8mb4_unicode_ci. 

Executar "php artisan migrate:fresh --seed" para criar as tabelas necessárias e inserir os filmes e realizadores de exemplo na base de dados.

E então por fim, executar "php artisan serve" para iniciar o servidor.
