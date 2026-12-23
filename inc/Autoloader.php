<?php
/**
 * PSR-4 autoloader class.
 *
 * @package bootstrap-basic
 */


namespace BootstrapBasic;


/**
 * PSR-4 compliant autoloader.
 *
 * @link https://www.php-fig.org/psr/psr-4/ PSR-4 specification.
 * @link https://github.com/php-fig/fig-standards/blob/master/accepted/PSR-4-autoloader-examples.md PSR-4 autoloader examples.
 */
class Autoloader
{


    /**
     * An associative array mapping lowercase alias class names to their canonical alias and target FQCN.
     *
     * @var array
     */
    private $classAliases = [];

    /**
     * An associative array where the key is a namespace prefix and the value
     * is an array of base directories for classes in that namespace.
     *
     * @var array
     */
    private $prefixes = [];


    /**
     * Adds a class alias mapping for backward compatibility.
     *
     * @param string $alias The legacy/alias class name.
     * @param string $original The real fully-qualified class name.
     * @return void
     */
    public function addClassAlias($alias, $original)
    {
        $alias = ltrim($alias, '\\');
        $original = ltrim($original, '\\');
        $this->classAliases[strtolower($alias)] = [
            'alias' => $alias,
            'original' => $original,
        ];
    }// addClassAlias


    /**
     * Adds a base directory for a namespace prefix.
     *
     * @param string $prefix The namespace prefix.
     * @param string $baseDir A base directory for class files in the namespace.
     * @param bool $prepend If true, prepend the base directory to the stack instead of appending it; this causes it to be searched first rather than last.
     * @return void
     */
    public function addNamespace($prefix, $baseDir, $prepend = false)
    {
        // normalize namespace prefix.
        $prefix = trim($prefix, '\\') . '\\';

        // normalize the base directory with a trailing separator.
        $baseDir = rtrim($baseDir, DIRECTORY_SEPARATOR . '/') . DIRECTORY_SEPARATOR;

        // initialize the namespace prefix array.
        if (!isset($this->prefixes[$prefix])) {
            $this->prefixes[$prefix] = [];
        }

        // retain the base directory for the namespace prefix.
        if (true === $prepend) {
            array_unshift($this->prefixes[$prefix], $baseDir);
        } else {
            array_push($this->prefixes[$prefix], $baseDir);
        }
    }// addNamespace


    /**
     * Loads the class file for a given class name.
     *
     * @param string $class The fully-qualified class name.
     * @return string|false The mapped file name on success, or boolean false on failure.
     */
    public function loadClass($class)// phpcs:ignore Universal.NamingConventions.NoReservedKeywordParameterNames.classFound
    {
        // remove any leading namespace separator.
        $class = ltrim($class, '\\');

        // check class alias map first.
        $aliasKey = strtolower($class);
        if (isset($this->classAliases[$aliasKey])) {
            $alias = $this->classAliases[$aliasKey]['alias'];
            $original = $this->classAliases[$aliasKey]['original'];
            if (!class_exists($alias, false) && class_exists($original)) {
                class_alias($original, $alias);
                return $original;
            }
        }

        // the current namespace prefix.
        $prefix = $class;

        // work backwards through the namespace names of the fully-qualified
        // class name to find a mapped file name.
        $pos = strrpos($prefix, '\\');
        while (false !== $pos) {
            // retain the trailing namespace separator in the prefix.
            $prefix = substr($class, 0, $pos + 1);

            // the rest is the relative class name.
            $relativeClass = substr($class, $pos + 1);

            // try to load a mapped file for the prefix and relative class.
            $mappedFile = $this->loadMappedFile($prefix, $relativeClass);
            if (false !== $mappedFile) {
                return $mappedFile;
            }

            // remove the trailing namespace separator for the next iteration of strrpos().
            $prefix = rtrim($prefix, '\\');
            $pos = strrpos($prefix, '\\');
        }

        // never found a mapped file.
        return false;
    }// loadClass


    /**
     * Load the mapped file for a namespace prefix and relative class.
     *
     * @param string $prefix The namespace prefix.
     * @param string $relativeClass The relative class name.
     * @return string|false Boolean false if no mapped file can be loaded, or the name of the mapped file that was loaded.
     */
    private function loadMappedFile($prefix, $relativeClass)
    {
        // are there any base directories for this namespace prefix?
        if (!isset($this->prefixes[$prefix])) {
            return false;
        }

        // look through base directories for this namespace prefix.
        foreach ($this->prefixes[$prefix] as $baseDir) {
            // replace the namespace prefix with the base directory,
            // replace namespace separators with directory separators
            // in the relative class name, append with .php.
            $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

            // if the mapped file exists, require it.
            if ($this->requireFile($file)) {
                return $file;
            }
        }

        // never found it.
        return false;
    }// loadMappedFile


    /**
     * Register loader with SPL autoloader stack.
     *
     * @return void
     */
    public function register()
    {
        spl_autoload_register([$this, 'loadClass']);
    }// register


    /**
     * If a file exists, require it from the file system.
     *
     * @param string $file The file to require.
     * @return bool True if the file exists, false if not.
     */
    private function requireFile($file)
    {
        if (is_file($file)) {
            require $file;
            return true;
        }

        return false;
    }// requireFile


    /**
     * Unregister loader from SPL autoloader stack.
     *
     * @return void
     */
    public function unregister()
    {
        spl_autoload_unregister([$this, 'loadClass']);
    }// unregister


}// Autoloader
