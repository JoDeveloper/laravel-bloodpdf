<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1812 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = 0;
if ((($l5 >= 16))) { goto B11; }
if ((((namespace\__loadI328U($l1 + 106)) !== 3))) { goto B15; }
$l9 = (namespace\__loadF64($l1 + 56));
if (((((int)(($l9 > (-1.0E+30)))) === 0))) { goto B15; }
$t5 = namespace\__loadF64($l1 + 8);
$l8 = \unpack('q', \pack('e', ($l9 + $t5)))[1];
goto B14;
B15:
if ((((namespace\__loadI3216U($l1 + 104)) === 0))) { goto B27; }
$t8 = namespace\__loadI6432U($l1 + 100);
F1224::run(($l6 + 16) & 0xFFFFFFFF, $l2, $t8);
$l8 = (namespace\__loadI64($l6 + 16));
goto B14;
B27:
$l10 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l1 + 40));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l7 === 0))) === 0))) { goto B43; }
$l7 = 0;
$l8 = 0;
goto B11;
B43:
$l11 = ((namespace\__loadI32($l1 + 32)) + $l5) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32((($l11 + 84) & 0xFFFFFFFF)));
$l9 = (F1811::run($l12, $l1, $l3, $l4));
$t15 = namespace\__loadI64($l4 + 264);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B58; }
$l12 = ((namespace\__loadI32($l4 + 256)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l12 + 3060)) & 6) === 2))) { goto B57; }
if (((namespace\__loadI328U($l12 + 3111)))) { goto B57; }
if (((((F956::run($l12)) & 1) === 0))) { goto B58; }
$t24 = namespace\__loadF64($l11 + 8);
$t25 = namespace\__loadF64($l11 + 24);
$l8 = \unpack('q', \pack('e', (($t24 + $t25) - $l9)))[1];
goto B14;
B58:
F1812::run($l6, $l11, $l2, $l3, $l4, $l10);
if ((((namespace\__loadI64($l6)) === 1))) { goto B56; }
B57:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
B56:
break;
}
$t28 = namespace\__loadI64($l6 + 8);
$l8 = \unpack('q', \pack('e', ((\unpack('e', \pack('q', $t28))[1]) - $l9)))[1];
B14:
$l7 = 1;
B11:
namespace\__storeI64($l0, $l7);
namespace\__storeI64($l0 + 8, $l8);
$__bloodpdfEngineG0 = ($l6 + 48) & 0xFFFFFFFF;
}
}
