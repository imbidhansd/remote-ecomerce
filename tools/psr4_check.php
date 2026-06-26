<?php
$dir = getcwd() . '/app';
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$classes = [];
$mismatches = [];
foreach ($rii as $file) {
    if ($file->isDir()) continue;
    if ($file->getExtension() !== 'php') continue;
    $path = $file->getPathname();
    $contents = file_get_contents($path);
    if ($contents === false) continue;
    $tokens = token_get_all($contents);
    $namespace = '';
    $class = '';
    for ($i = 0; $i < count($tokens); $i++) {
        $t = $tokens[$i];
        if (!is_array($t)) continue;
        if ($t[0] === T_NAMESPACE) {
            $namespace = '';
            for ($j = $i + 1; $j < count($tokens); $j++) {
                if ($tokens[$j] === ';') break;
                $namespace .= is_array($tokens[$j]) ? $tokens[$j][1] : $tokens[$j];
            }
            $namespace = trim($namespace);
        }
        if ($t[0] === T_CLASS || $t[0] === T_INTERFACE || $t[0] === T_TRAIT) {
            for ($j = $i + 1; $j < count($tokens); $j++) {
                if (is_array($tokens[$j]) && $tokens[$j][0] === T_STRING) {
                    $class = $tokens[$j][1];
                    break;
                }
            }
            break;
        }
    }
    if ($class === '') continue;
    $fqcn = ($namespace ? $namespace . '\\' : '') . $class;
    $basename = basename($path, '.php');
    if ($basename !== $class) {
        $mismatches[] = [ 'file' => $path, 'class' => $fqcn, 'basename' => $basename ];
    }
    if (!isset($classes[$fqcn])) $classes[$fqcn] = [];
    $classes[$fqcn][] = $path;
}
if (count($mismatches) > 0) {
    echo "PSR-4 mismatches (filename != class name):\n";
    foreach ($mismatches as $m) {
        echo "- {$m['file']} -> class {$m['class']} (basename: {$m['basename']})\n";
    }
} else {
    echo "No PSR-4 mismatches found.\n";
}
$dups = [];
foreach ($classes as $fqcn => $files) {
    if (count($files) > 1) $dups[$fqcn] = $files;
}
if (count($dups) > 0) {
    echo "\nDuplicate class declarations found:\n";
    foreach ($dups as $fqcn => $files) {
        echo "- $fqcn declared in:\n";
        foreach ($files as $f) echo "    - $f\n";
    }
} else {
    echo "\nNo duplicate class declarations found.\n";
}
