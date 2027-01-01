<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1800 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
if ((($l4 > 15))) { goto B11; }
if ((((namespace\__loadI3216U($l1 + 100)) === 0))) { goto B15; }
$t3 = namespace\__loadI6432U($l1 + 96);
F1161::run(($l5 + 16) & 0xFFFFFFFF, $l2, $t3);
$l7 = (namespace\__loadI64($l5 + 16));
goto B14;
B15:
$l8 = ($l4 + 1) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l1 + 40));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B11; }
$t7 = namespace\__loadI64($l3 + 264);
$l9 = ((namespace\__loadI32($l1 + 32)) + $l4) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32((($l9 + 84) & 0xFFFFFFFF)));
if ((!(($l10 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B35; }
$l10 = ((namespace\__loadI32($l3 + 256)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l10 + 3036)) & 6) === 2))) { goto B34; }
if (((((F922::run($l10)) & 1) === 0))) { goto B35; }
$t16 = namespace\__loadF64($l9 + 8);
$t17 = namespace\__loadF64($l9 + 24);
$l7 = \unpack('q', \pack('e', ($t16 + $t17)))[1];
goto B14;
B35:
F1800::run($l5, $l9, $l2, $l3, $l8);
if ((((namespace\__loadI64($l5)) === 1))) { goto B33; }
B34:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
B33:
break;
}
$l7 = (namespace\__loadI64($l5 + 8));
B14:
$l6 = 1;
goto B10;
B11:
$l7 = 0;
B10:
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
