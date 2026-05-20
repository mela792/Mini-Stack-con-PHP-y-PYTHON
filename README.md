# Mini-Stack-con-PHP-y-PYTHON

# Mini Stack con PHP y Python

Este mini proyecto sirve para demostrar como dos lenguajes pueden trabajar juntos:

- PHP se encarga de la pagina web.
- Python se encarga de pensar que pasa con la pila.
- Los dos se hablan usando JSON.

## Explicacion muy sencilla

Imagina una pila de platos.

Si pones un plato encima, ese plato queda arriba del todo.
Si quitas un plato, siempre quitas el que esta arriba.

Eso es una **stack** o **pila**.

Ejemplo:

```text
Primero meto: Manzana
Luego meto: Pera
Luego meto: Platano
```

La pila queda asi:

```text
Platano  <- arriba del todo
Pera
Manzana  <- abajo
```

Si pulso **Desapilar**, sale `Platano`, porque fue el ultimo que entro.

Esta idea se llama:

```text
LIFO = Last In, First Out
```

En espanol:

```text
El ultimo que entra es el primero que sale.
```

## Que hace la aplicacion

La aplicacion tiene una pagina web donde puedes:

- Escribir un valor.
- Pulsar **Apilar** para meterlo en la pila.
- Pulsar **Desapilar** para quitar el ultimo valor.
- Pulsar **Ver cima** para ver cual esta arriba.
- Pulsar **Vaciar** para dejar la pila sin elementos.

Lo importante es que PHP y Python se reparten el trabajo.

PHP hace la parte visible:

- Muestra la pagina.
- Dibuja el formulario.
- Recibe lo que pulsa el usuario.
- Guarda la pila en la sesion.
- Muestra el resultado final.

Python hace la parte logica:

- Recibe la accion.
- Recibe la pila actual.
- Decide que hay que hacer.
- Devuelve la pila actualizada.

## Estructura del proyecto

```text
MiniStack/
├── index.php
├── src/
│   └── PythonBridge.php
├── python/
│   └── stack_service.py
├── assets/
│   └── styles.css
└── README.md
```

## Que hace cada archivo

### `index.php`

Este es el archivo principal de la web.

Es como la cara del proyecto.

Cuando abres la pagina, este archivo muestra:

- El titulo.
- El formulario.
- Los botones.
- La pila actual.
- La respuesta que llega desde Python.

Tambien usa la sesion de PHP:

```php
session_start();
$_SESSION['stack'] ??= [];
```

Esto significa:

> PHP guarda la pila para que no se pierda cada vez que pulsamos un boton.

Cuando el usuario pulsa un boton, PHP recoge la accion:

```php
$action = $_POST['action'] ?? 'peek';
$value = $_POST['value'] ?? '';
```

Por ejemplo:

```text
Si pulso Apilar:
action = push

Si escribo Manzana:
value = Manzana
```

Luego PHP llama a Python:

```php
$bridge = new PythonBridge();
$result = $bridge->send([
    'action' => $action,
    'value' => $value,
    'items' => $_SESSION['stack'],
]);
```

Aqui PHP le esta diciendo a Python:

> Toma esta pila, toma esta accion, y dime como queda despues.

## `src/PythonBridge.php`

Este archivo es el puente entre PHP y Python.

Un puente sirve para unir dos sitios. En este caso une:

```text
PHP <----> Python
```

PHP no puede llamar a una funcion de Python directamente como si fuera PHP.
Por eso abre un proceso de Python usando:

```php
proc_open(...)
```

Este archivo hace tres cosas importantes:

1. Convierte los datos de PHP a JSON.
2. Ejecuta el archivo Python.
3. Lee la respuesta que Python devuelve.

La comunicacion funciona asi:

```text
PHP array
   ↓
JSON
   ↓
Python
   ↓
JSON
   ↓
PHP array
```

JSON es como una caja ordenada para pasar datos.

Ejemplo de JSON que PHP envia:

```json
{
  "action": "push",
  "value": "Manzana",
  "items": []
}
```

Eso significa:

> Python, mete "Manzana" en esta pila vacia.

## `python/stack_service.py`

Este archivo es el cerebro de la pila.

Python recibe los datos que le manda PHP:

```python
payload = json.load(sys.stdin)
```

Despues mira que accion hay que hacer:

```python
action = str(payload.get("action", "peek"))
value = str(payload.get("value", "")).strip()
items = normalize_items(payload.get("items", []))
```

Las acciones posibles son:

```text
push  -> meter un elemento en la pila
pop   -> sacar el elemento de arriba
peek  -> mirar el elemento de arriba
clear -> vaciar toda la pila
```

### Si la accion es `push`

Python mete el valor al final de la lista:

```python
items.append(value)
```

Ejemplo:

```text
Antes:
["Manzana"]

Meto "Pera"

Despues:
["Manzana", "Pera"]
```

La cima ahora es `Pera`.

### Si la accion es `pop`

Python quita el ultimo valor:

```python
removed = items.pop()
```

Ejemplo:

```text
Antes:
["Manzana", "Pera"]

Desapilo

Despues:
["Manzana"]
```

Ha salido `Pera`, porque estaba arriba.

### Si la accion es `peek`

Python mira el ultimo valor, pero no lo borra:

```python
items[-1]
```

Ejemplo:

```text
Pila:
["Manzana", "Pera"]

Cima:
Pera
```

La pila sigue igual.

### Si la accion es `clear`

Python borra todos los elementos:

```python
items.clear()
```

Ejemplo:

```text
Antes:
["Manzana", "Pera"]

Despues:
[]
```

## `assets/styles.css`

Este archivo solo sirve para que la pagina se vea bien.

Aqui estan:

- Los colores.
- Los tamanos.
- La forma de los botones.
- La distribucion de los paneles.
- El diseno para movil.

No hace la comunicacion entre PHP y Python.
Solo cambia el aspecto visual.

## Recorrido completo de un ejemplo

Supongamos que la pila esta vacia y escribimos:

```text
Manzana
```

Luego pulsamos:

```text
Apilar
```

Entonces pasa esto:

### 1. El usuario pulsa el boton

El navegador manda el formulario a `index.php`.

### 2. PHP recibe los datos

PHP recibe:

```text
action = push
value = Manzana
items = []
```

### 3. PHP prepara un JSON

PHP crea esta caja de datos:

```json
{
  "action": "push",
  "value": "Manzana",
  "items": []
}
```

### 4. PHP llama a Python

PHP ejecuta:

```text
python3 python/stack_service.py
```

Y le manda el JSON.

### 5. Python procesa la accion

Python ve que la accion es `push`.

Entonces hace:

```python
items.append("Manzana")
```

La pila pasa de esto:

```text
[]
```

a esto:

```text
["Manzana"]
```

### 6. Python responde a PHP

Python devuelve:

```json
{
  "ok": true,
  "items": ["Manzana"],
  "top": "Manzana",
  "size": 1,
  "message": "Python apilo: Manzana",
  "language": "Python"
}
```

### 7. PHP actualiza la pagina

PHP guarda la nueva pila:

```php
$_SESSION['stack'] = $result['items'];
```

Y muestra en pantalla:

```text
Tamano: 1
Cima: Manzana
Mensaje: Python apilo: Manzana
```

## Diferencia con el ejemplo simple del profesor

El ejemplo del profesor hacia esto:

```php
$output = shell_exec("/usr/bin/python3 002-python.py");
echo "<pre>$output</pre>";
```

Eso significa:

```text
PHP ejecuta Python.
Python imprime texto.
PHP muestra ese texto.
```

Este proyecto hace algo mas completo:

```text
PHP envia datos a Python.
Python trabaja con esos datos.
Python devuelve datos nuevos.
PHP actualiza la pagina con esos datos.
```

Por eso se ve mejor la comunicacion entre dos lenguajes.

## Requisitos

- PHP 8 o superior
- Python 3

## Ejecutar

Desde la carpeta del proyecto:

```bash
php -S localhost:8000
```

Luego abre en el navegador:

```text
http://localhost:8000
```

## Resumen final

Este proyecto demuestra que PHP y Python pueden colaborar.

PHP se ocupa de hablar con el usuario.
Python se ocupa de hacer la operacion de la pila.

La comunicacion entre los dos se hace con JSON:

```text
PHP manda JSON -> Python responde JSON -> PHP muestra el resultado
```
