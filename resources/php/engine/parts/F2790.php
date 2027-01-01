<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2790 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2575::run($l4, $l2, $l3);
$l3 = (namespace\__loadI64($l4 + 8));
$l5 = (namespace\__loadI64($l4));
F2573::run($l5, $l1, $l2);
if ((($l3 < -6917529027641081856))) { goto B11; }
if ((((((int)(((2147483647 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) | ((int)(($l3 > 2147483647)))) === 0))) { goto B11; }
namespace\__trap();
B11:
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI6432($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
