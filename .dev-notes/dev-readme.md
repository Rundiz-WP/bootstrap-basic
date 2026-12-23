# Developer's readme

### Warnings!
Move Bootstrap (legacy, not modern) asset files (CSS, JS) into **assets/vendor/** folder will break child themes **if**...
1. Any child theme hardcoding `get_template_directory_uri() . '/assets/css/bootstrap...` or `'/assets/js/vendor/bootstrap...` will 404.
2. The file **inc/BootstrapBasicWp5.php** the code `BootstrapBasicWp5::addEditorStyles()` calls `add_editor_style('assets/css/bootstrap.min.css')`. WordPress checks the child theme directory first for that relative path. If you change it to `assets/vendor/...`, a child theme overriding `assets/css/bootstrap.min.css` for the editor will stop applying.

Leave them to keep backward compatibility.

### Manual update version number
* Update Bootstrap version at inc/BootstrapBasic.php in `registerBootstrapAssets` method.
* Update Font Awesome version at functions.php in `bootstrapBasicEnqueueScripts` function.
* Update Modernizr version at functions.php in `bootstrapBasicEnqueueScripts` function.

### Before publish or commit
* Update theme version number at **style.css**, **readme.txt**.
* Update **changelog.md**