<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1302 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l1 < 14))) { goto B5; }
$t1 = namespace\__loadI64($l0 + 32);
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
if (((($l1 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B8; }
$l1 = 0;
goto B4;
B8:
$l1 = (int)((((F79::run(((namespace\__loadI32($l0 + 24)) + ((($l1 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l2)) & 65535) !== 0));
goto B4;
B5:
if ((($l2 >= 32))) { goto B21; }
$l1 = 1;
goto B4;
B21:
F1335::run($l3, $l2);
$l1 = (int)(((namespace\__loadI648U($l3)) !== 0));
B4:
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l1;
}
}
