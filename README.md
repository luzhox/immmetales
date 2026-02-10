# Template WordPress - Boilerplate

Plantilla base de WordPress con sistema modular, campos personalizados (ACF) y herramientas de desarrollo modernas.

## 📋 Tabla de Contenidos

- [Descripción](#descripción)
- [Características](#características)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Configuración](#configuración)
- [Estructura del Proyecto](#estructura-del-proyecto)
- [Scripts Disponibles](#scripts-disponibles)
- [Desarrollo](#desarrollo)
- [Módulos Disponibles](#módulos-disponibles)
- [Tecnologías Utilizadas](#tecnologías-utilizadas)
- [Licencia](#licencia)

## 📝 Descripción

Este es un tema base de WordPress diseñado para facilitar el desarrollo de sitios web modernos. Incluye un sistema modular basado en ACF (Advanced Custom Fields), herramientas de build con Webpack 5, y una estructura organizada para escalabilidad.

## ✨ Características

- ✅ Sistema modular basado en ACF Flexible Content
- ✅ Webpack 5 con soporte para Node.js 18+
- ✅ Compilación de SASS/SCSS
- ✅ Transpilación de JavaScript ES6+ con Babel
- ✅ Browser Sync para desarrollo en tiempo real
- ✅ Optimización automática de assets para producción
- ✅ Customizer de WordPress integrado
- ✅ Personalización de login
- ✅ Sistema de menús personalizado
- ✅ Widgets personalizados
- ✅ Soporte para formatos de post personalizados

## 🔧 Requisitos

- **Node.js**: 18.x o superior
- **npm**: 9.x o superior
- **WordPress**: 5.0 o superior
- **PHP**: 7.4 o superior
- **Advanced Custom Fields Pro**: Requerido para el sistema modular

## 🚀 Instalación

### 1. Clonar o descargar el tema

Coloca el tema en la carpeta de temas de WordPress:
```
wp-content/themes/boilerplate-wordpress/
```

### 2. Instalar dependencias de Node.js

El proyecto requiere **Node.js 18 o superior** (indicado en `package.json` → `engines`). Si usas [nvm](https://github.com/nvm-sh/nvm), en la raíz del tema hay un `.nvmrc`; ejecuta `nvm use` para cambiar a la versión correcta.

```bash
npm install
```

### 3. Instalar Advanced Custom Fields Pro

Asegúrate de tener ACF Pro instalado y activado en tu instalación de WordPress. El tema utiliza campos flexibles para el sistema modular.

### 4. Activar el tema

Ve a **Apariencia > Temas** en el panel de administración de WordPress y activa el tema.

## ⚙️ Configuración

### Configurar el nombre del proyecto

Edita el archivo `webpack.config.js` y actualiza la variable `nameProject`:

```javascript
const nameProject = 'tu-proyecto-local'
```

Esto se usa para la configuración de Browser Sync.

### Configurar Browser Sync

El proxy de Browser Sync está configurado para usar `http://${nameProject}.local/`. Asegúrate de que tu entorno local coincida con esta configuración o actualízala según sea necesario.

### Configurar ACF

Los campos de ACF se guardan en formato JSON en la carpeta `acf-json/`. Esto permite versionar los campos con Git.

## 📁 Estructura del Proyecto

```
boilerplate-wordpress/
├── acf-json/              # Campos ACF en formato JSON
├── build/                 # Archivos compilados (generados)
│   ├── css/
│   └── js/
├── images/                # Imágenes del tema
├── inc/                   # Archivos PHP de configuración
│   ├── customizer.php    # Personalizador de WordPress
│   ├── etc.php           # Configuraciones varias
│   ├── formats.php       # Formatos de post
│   ├── libraries.php     # Librerías y scripts
│   ├── login.php         # Personalización de login
│   ├── menus.php         # Sistema de menús
│   └── widgets.php       # Widgets personalizados
├── lib/                  # Librerías y helpers
│   └── helpers.php       # Funciones helper
├── login/                # Estilos y scripts del login
│   ├── css/
│   ├── img/
│   └── js/
├── modules/              # Módulos del sistema modular
│   ├── hero/
│   ├── hero-blog/
│   ├── post/
│   └── texto/
├── src/                  # Código fuente
│   ├── styles/
│   │   └── sass/        # Archivos SASS
│   └── *.js             # Archivos JavaScript
├── styles/              # Estilos compilados y vendors
├── vendors/             # Librerías JavaScript de terceros
├── build/               # Archivos compilados (generados)
├── composer.json        # Dependencias PHP
├── functions.php        # Archivo principal del tema
├── package.json         # Dependencias Node.js
├── webpack.config.js    # Configuración de Webpack
└── README.md           # Este archivo
```

## 📜 Scripts Disponibles

### Desarrollo

```bash
npm run dev
```
Compila los assets en modo desarrollo con watch mode activado. Los cambios se recompilan automáticamente.

### Producción

```bash
npm run prod
```
Compila y optimiza los assets para producción (minificación, compresión, etc.).

### Limpiar build

```bash
npm run clean
```
Elimina todos los archivos compilados de la carpeta `build/`.

### Browser Sync (standalone)

```bash
npm run brow
```
Inicia Browser Sync de forma independiente (útil si no usas el plugin de Webpack).

## 💻 Desarrollo

### Flujo de trabajo recomendado

1. **Inicia el servidor de desarrollo:**
   ```bash
   npm run dev
   ```
   Esto iniciará Webpack en modo watch y Browser Sync automáticamente.

2. **Desarrolla tus módulos:**
   - Agrega nuevos módulos en `modules/`
   - Crea estilos en `src/styles/sass/`
   - Agrega JavaScript en `src/`

3. **Los cambios se compilan automáticamente:**
   - Webpack detecta cambios y recompila
   - Browser Sync recarga el navegador automáticamente

4. **Para producción:**
   ```bash
   npm run prod
   ```

### Agregar un nuevo módulo

1. Crea una carpeta en `modules/nombre-del-modulo/`
2. Crea el archivo `nombre-del-modulo.php` dentro de la carpeta
3. Agrega el módulo en ACF como un nuevo layout en el campo flexible "modules"
4. El módulo se renderizará automáticamente usando la función `the_module()`

Ejemplo:
```php
<?php
// modules/mi-modulo/mi-modulo.php
$titulo = get_sub_field('titulo');
$contenido = get_sub_field('contenido');
?>

<section class="mi-modulo" data-module="mi-modulo">
  <h2><?php echo $titulo; ?></h2>
  <div><?php echo $contenido; ?></div>
</section>
```

### Estructura de archivos SASS

Los estilos están organizados en:
- `basics/`: Estilos base, variables, mixins, tipografía
- `components/`: Componentes reutilizables
- `pages/`: Estilos específicos de páginas

## 🧩 Módulos Disponibles

### Hero
Módulo de hero principal con slider.

**Ubicación:** `modules/hero/hero.php`

### Hero Blog
Módulo de hero específico para blog.

**Ubicación:** `modules/hero-blog/hero-blog.php`

### Post
Módulo para mostrar contenido de posts.

**Ubicación:** `modules/post/post.php`

### Texto
Módulo de texto simple.

**Ubicación:** `modules/texto/texto.php`

## 🛠️ Tecnologías Utilizadas

### Frontend
- **Webpack 5**: Bundler y task runner
- **Babel**: Transpilación de JavaScript ES6+
- **SASS/SCSS**: Preprocesador CSS
- **Browser Sync**: Sincronización de navegadores
- **PostCSS**: Procesamiento de CSS
- **CSS Nano**: Minificación de CSS
- **Terser**: Minificación de JavaScript

### Backend
- **WordPress**: CMS base
- **Advanced Custom Fields Pro**: Campos personalizados
- **PHP 7.4+**: Lenguaje del servidor

### Librerías JavaScript
- **jQuery**: Biblioteca JavaScript (externa)
- **AOS (Animate On Scroll)**: Animaciones al hacer scroll
- **Owl Carousel**: Carruseles
- **Colorbox**: Lightbox para imágenes

## 📝 Notas Importantes

- Los archivos en `build/` son generados automáticamente. No edites estos archivos directamente.
- Los campos ACF se guardan en `acf-json/` para versionado.
- El tema está configurado para usar jQuery como external (no se incluye en el bundle).
- Asegúrate de tener Node.js 18+ instalado para evitar problemas de compatibilidad.

## 🔒 Licencia

GNU General Public License v2 or later

## 👤 Autor

**Luis Morales Ponce**
- Website: [http://www.hadronica.com](http://www.hadronica.com)
- Email: [Información de contacto en el sitio web]

## 📞 Soporte

Para soporte o preguntas sobre este tema, por favor contacta al autor o crea un issue en el repositorio del proyecto.

---

**Versión:** 1.0
**Última actualización:** 2024
