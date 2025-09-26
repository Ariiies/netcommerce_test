# Bienvenido a mi prueba técnica para Netcommerce

Luis Aries Meza Castillo  
25 de septiembre de 2025

# Objetivo
<p> EL objetuivo es desarrollar una aplicación tipo API, en donde se apliquen todos los conocimientos posibles
acerca del framework Laravel 10.x y versiones anteriores. 
Esta API no requiere de autenticación
para los distintos endpoints, se requiere consumir listados de tareas relacionados a usuarios y
empresas.</p>

 <br>

### 1. Mi accionar para el objetivo.
<p> Me enfoque en desarrollar la aplicación como una api, separando la logica para mantener una buena organización,  cree 4 endpoints, 2 que sirven para cumplir los puntos de consultay otros 2 que me parecio que era apropiado crear.
Los agrupe en una carpeta api y en sus propias carpetas, companies y tasks, ambas importadas al archivo api.php.</p>

# Supuestos 

1. La estructura de base de datos es la siguiente.

<p align="center">
  <img src="screenshots/db_esquema.png" alt="Esquema de la base de datos" style="max-width:80%; height:auto;"/>
</p>

2. Ya existen compañías en base de datos.
3. Ya existen usuarios en base de datos.
4. Ya existen tareas en base de datos.

### 2. Mi accionar para los supuestos.
<p> 

1. Basado en la estructura de la base de datos, despues de crear las migraciones con las respecitvas llaves foraneas en la tabla tasks, siendo que tenian relaciones de muchos a uno inversa tanco con users como con companies, posteriormente cree los modelos con las relaciones hasMany y BelongTo segun el esquema.

2. Cree las Factory y Seeder para rellenar la tabla company de l abase de datos, aunque para imitar los resultados de la consulta get /companies, cree de manera personalizada 3 compañias con nombre Netcomerce.

3. Cree la respectiva Factory y Seeder 
de lso usuarios, creando de manera personalzada 2 usuarios, uno de ellos para imitar el resultado de las consultas de los puntos de consulta de la prueba tecnica, y otros 3 creados aleatoriamente.

4. Cree la respectiva Facorty y Seeder de las tasks, donde personalice 2 resultados para imitar el resultado de la consulta de la prueba tecnica.

.</p>

# Puntos de consulta

<p align="center">
  <img src="screenshots/puntos_de_consulta/punto_de_consulta_1.png" alt="Esquema de la base de datos" style="max-width:80%; height:auto;"/>
</p>

<br>

<p align="center">
  <img src="screenshots/puntos_de_consulta/punto_de_consulta_2.png" alt="Esquema de la base de datos" style="max-width:100%; height:auto;"/>
</p>

### 3. Mi accionar a los puntos de consulta.

1. Para la priemra consulta, que es solo  na peticion get, tratando de aplicar las mejores practicas que se usa, cree un servicio y un controlador que se encargan de gestionar una peticion desde la ruta local, http://127.0.0.1:8000/api/companies, como es una api publica no se requieren tokens de autenticacion, el servcio, CompanyService es el que se encarga de hacer la consulta a la base de datos mediante el modelo Company, ademas de formatear la respuesta para que el formato se ajuste al pedido en el punto de consulta de la prueba tecnica y el controlador se encarga de recibir la peticion http, y hacer el llamado al servicio y devolver la respuesta del servicio.

**Resultado de la consulta 1:**

<p align="center">
  <img src="screenshots/puntos_de_consulta_r/punto_de_consulta_1r.png" alt="Esquema de la base de datos" style="max-width:100%; height:auto;"/>
</p>

<p align="center">
  <img src="screenshots/puntos_de_consulta_r/punto_de_consulta_1-2r.png" alt="Esquema de la base de datos" style="max-width:100%; height:auto;"/>
</p>

2. Para la segunda consulta, ya emoece a suar las reglas de validacion, creando una FormRequest y una Rule, que seria la encargada de validar el limita de 5 tareas pendientes como maximo, el resto fue similar ala consulta anterior en la que cree el Service y el Controller con una logica similar, donde el controlador recibe le peticion de la ruta http://127.0.0.1:8000/api/tasks/create, valida los datos y los envia en la llamada al service y devuelve la llamada del service.

**Resultado de la consulta 2:**

<p align="center">
  <img src="screenshots/puntos_de_consulta_r/punto_de_consulta_2r.png" alt="Esquema de la base de datos" style="max-width:100%; height:auto;"/>
</p>

*Nota: Para ambas consultas utilice Postman.*

# Interacción con el usuario y diseño.

<p>    No se requiere de una interfaz gráfica para esta práctica, toda la información será consumida
mediante peticiones HTTP. </p>

### 4. Mi accionar ala interaccion con el usuario y diseño.

<p> No creee una interfaz grafica, simplemnete elimine la plantilla original que se crea al crear el proyecto de laravel con el titulo de 'Welcome to my Test for Netcomerce' y al tener un enfoque api los resultados se pueden testear solo con una herramienta como Postman. </p>

# Aspectos adicionales

<p> Como se pide en las metricas, utilize una version de Laravel 10, las bases de datos se crean a travez de las migraciones, utilice relaciones Eloquent, no se utilizo SQL puro ni IA, hay Seeders, Factories y Custom Rules, se usaron convenciones tipicas de laravel, hay capturas de pantalla de las pruebas y los puntos de consulta y el proyecto esta en un repositorio de Git. </p>

# Otras pruebas.

1. prueba de la ruta companies con parametro de busqeda, en este caso con el numero 1, que si esta en un nombre o un id, mostrara el o los resultados, en este caso, no se limita el resultado a la mejor coincidencia con el metodo first en el servicio, sino que se usa get para ver todas las coincidencias, en este caso no hay.
<p align="center">
  <img src="screenshots/otros/test_1.png" alt="Esquema de la base de datos" style="max-width:100%; height:auto;"/>
</p>

*Nota: vista del navegador que es algo mas amplia.*

2. pero en el caso de que en el parametro se use net, que coincide con el nombre de otras empresas en la base de datos, hay ams de un resultado.
<p align="center">
  <img src="screenshots/otros/test_2.png" alt="Esquema de la base de datos" style="max-width:100%; height:auto;"/>
</p>

<p align="center">
  <img src="screenshots/otros/test_2-1.png" alt="Esquema de la base de datos" style="max-width:100%; height:auto;"/>
</p>

*Nota: vista del navegador que es algo mas amplia.*

3. prueba de la validacion de la custom rule que establece el limite de 5 tareas pendientes por usuario, si ya se le han asignado previamente 5 tareas pendientes, la validacion de la  cracion fallara y devolvera una respuesta en json.
<p align="center">
  <img src="screenshots/otros/test_3.png" alt="Esquema de la base de datos" style="max-width:100%; height:auto;"/>
</p>

4. Otra prueba de validacion puede ser de la fecha, si la fecha que tiene para expirar la tarea, se introduce, tiene que ser igual o mayor que la tarea de inicio, si esta existe, la validacion de la  cracion fallara y devolvera una respuesta en json.
<p align="center">
  <img src="screenshots/otros/test_4.png" alt="Esquema de la base de datos" style="max-width:100%; height:auto;"/>
</p>

5. Una prueba mas es para verificar el listado de las tasks.
<img src="screenshots/otros/test_5.png" alt="Esquema de la base de datos" style="max-width:100%; height:auto;"/>
</p>

