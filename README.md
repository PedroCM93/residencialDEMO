*** REQUISITOS ***

PHP 8.0 o superior MySQL 8 o superior

[ PASOS DE INSTALACIÓN ]

1. Clonar el repositorio a la carpeta correspondiente de tu servidor web ( Generalmente htdocs ). Esto lo haces abriendo una terminal y tecleando el siguiente comando: git clone linkdelrepositorio "rutaDeLaCarpeta" Por ejemplo, si usas xampp : git clone linkdelrepositorio "cd:/xampp/htdocs"

2. Importar el archivo poasDemoBD.sql en tu manejador de bases de datos de MySQL. NOTA: El sistema supone que la base de datos se llama "demoresidencial", entonces, si creas una base de datos con los datos importados, deberás llamarla así. También, el sistema supone que estás montando la base de datos en el host local ( localhost o 127.0.0.1 ) y que el usuario de la bd es root sin contraseña.

3. Ingresar al enlace dependiendo de tu servidor web. Por ejemplo, si lo montas en un entorno local, podrías acceder desde:

localhost/demoresidencial/public

4. ¡ Disfruta de la demo !



// INSTRUCCIONES PARA LA API //


Para consumir la API, suponiendo que montaste este repositorio en un entorno local, puedes acceder de esta manera:

http://localhost/residencial/public/api.php

Existen dos endpoints:

getOwnerData => Para obtener información de propietarios ( Owners )
getTransactionData => Para obtener información de transacciones ( Transactions )

Para el endpoint de getOwnerData debes incluir el siguiente body:

{
	"endpoint": "getOwnerData",
    "ownerId": ID
}


Donde ID es el ID del posible propietario. Este endpoint obtiene la información del propietario en caso de existir ( Status 200 ), y en caso contrario ( Status 404, no existe ) indicará el mensaje correspondiente de que el propietario no existe.


Para en endpoint de getTransactionData debes incluir el siguiente body:

{
    "endpoint": "getTransactionData",
    "transactionId": ID
}

Donde ID es el ID de la transacción. Este endpoint obtiene la información de la transacción en caso de existir ( Status 200 ), y en caso contrario ( Status 404, no existe ) indicará el mensaje correspondiente de que la transacción no existe.

