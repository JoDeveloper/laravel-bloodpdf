<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1366 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
if ((($l6 > 15))) { goto B12; }
if ((((namespace\__loadI328U($l1 + 102)) !== 3))) { goto B17; }
$l9 = (namespace\__loadF64($l1 + 56));
if (((((int)(($l9 > (-1.0E+30)))) === 0))) { goto B21; }
$t5 = namespace\__loadF64($l1 + 8);
$l10 = \unpack('q', \pack('e', ($l9 + $t5)))[1];
goto B15;
B21:
if ((((namespace\__loadI3216U($l1 + 100)) === 0))) { goto B16; }
$t8 = namespace\__loadI6432U($l1 + 96);
$t9 = F89::run($l2, $t8);
$l10 = \unpack('q', \pack('e', $t9))[1];
goto B15;
B17:
if ((((namespace\__loadI3216U($l1 + 100)) === 0))) { goto B16; }
$t12 = namespace\__loadI6432U($l1 + 96);
$t13 = F89::run($l2, $t12);
$l10 = \unpack('q', \pack('e', $t13))[1];
goto B15;
B16:
$l11 = ($l6 + 1) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l1 + 40));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B12; }
$l12 = ((namespace\__loadI32($l1 + 32)) + $l6) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32((($l12 + 84) & 0xFFFFFFFF)));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B56; }
if (((((namespace\__loadI328U((((($l4 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B55; }
B56:
F1366::run($l7, $l12, $l2, $l3, $l4, $l5, $l11);
if ((((namespace\__loadI64($l7)) === 1))) { goto B54; }
B55:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l6 = ($l6 + 104) & 0xFFFFFFFF;
continue 1;
B54:
break;
}
$l10 = (namespace\__loadI64($l7 + 8));
B15:
$l8 = 1;
goto B11;
B12:
$l10 = 0;
B11:
namespace\__storeI64($l0 + 8, $l10);
namespace\__storeI64($l0, $l8);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
