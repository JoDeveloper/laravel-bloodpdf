<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2556 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((((16 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B6; }
$l1 = (F15::run((((2147483647 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))) ? 4294967295 : (($l0 & 0xFFFFFFFF))));
goto B5;
B6:
namespace\__storeI64($l2 + 8, 0);
$l3 = (F17::run(($l2 + 8) & 0xFFFFFFFF, (((2147483647 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? 4294967295 : (($l1 & 0xFFFFFFFF)), (((2147483647 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))) ? 4294967295 : (($l0 & 0xFFFFFFFF))));
$t3 = namespace\__loadI64($l2 + 8);
$l1 = ($l3) ? 0 : $t3;
B5:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}
}
