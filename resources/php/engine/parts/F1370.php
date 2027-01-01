<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1370 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
$l10 = 0;
if ((($l7 >= 16))) { goto B11; }
$l9 = (namespace\__loadI64((($l1 + 40) & 0xFFFFFFFF)));
if ((($l9 === 0))) { goto B15; }
$l11 = ($l7 + 1) & 0xFFFFFFFF;
$t3 = namespace\__loadI32($l1 + 32);
$l7 = ((((namespace\__mul32((($l9 & 0xFFFFFFFF)), 104)) + $t3) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B15; }
$l12 = (namespace\__loadI32((($l7 + 84) & 0xFFFFFFFF)));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B29; }
if (((((namespace\__loadI328U((((($l5 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B28; }
B29:
if ((((namespace\__loadI328U((($l7 + 102) & 0xFFFFFFFF))) !== 3))) { goto B38; }
$l13 = (namespace\__loadF64((($l7 + 56) & 0xFFFFFFFF)));
if (((((int)(($l13 > (-1.0E+30)))) === 0))) { goto B42; }
$t13 = namespace\__loadF64($l7 + 8);
$l10 = \unpack('q', \pack('e', ($l13 + $t13)))[1];
goto B14;
B42:
$l10 = (namespace\__loadI6416U((($l7 + 100) & 0xFFFFFFFF)));
if ((($l10 === 0))) { goto B51; }
$t16 = namespace\__loadI6432U($l7 + 96);
$t17 = F89::run($l3, namespace\__add64(((\is_int($v64 = $l10 + $t16) ? $v64 : namespace\__add64($l10, $t16))), -1));
$l10 = \unpack('q', \pack('e', $t17))[1];
goto B14;
B51:
$l10 = (namespace\__loadI64((($l7 + 40) & 0xFFFFFFFF)));
if ((($l10 === 0))) { goto B38; }
$l12 = ((namespace\__loadI32((($l7 + 32) & 0xFFFFFFFF))) + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((($l12 + 4294967294) & 0xFFFFFFFF))) & 14) !== 12))) { goto B38; }
$l13 = (namespace\__loadF64((($l12 + 4294967216) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l12 + 4294967200) & 0xFFFFFFFF)));
$t25 = namespace\__loadI32((($l12 + 4294967280) & 0xFFFFFFFF));
F111::run(($l8 + 16) & 0xFFFFFFFF, $t25, $l2);
$t26 = namespace\__loadF64($l8 + 32);
$l10 = \unpack('q', \pack('e', (($l14 + $l13) + $t26)))[1];
goto B14;
B38:
F1370::run($l8, $l7, $l2, $l3, $l4, $l5, $l6, $l11);
if ((((namespace\__loadI64($l8)) === 1))) { goto B27; }
B28:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l7 = ($l7 + 4294967192) & 0xFFFFFFFF;
continue 1;
B27:
break;
}
$l10 = (namespace\__loadI64($l8 + 8));
goto B14;
B15:
$l9 = (namespace\__loadI6416U($l1 + 100));
if (((((int)(($l9 === 0))) === 0))) { goto B95; }
$l9 = 0;
$l10 = 0;
goto B11;
B95:
$t32 = namespace\__loadI6432U($l1 + 96);
$t33 = F89::run($l3, namespace\__add64(((\is_int($v64 = $l9 + $t32) ? $v64 : namespace\__add64($l9, $t32))), -1));
$l10 = \unpack('q', \pack('e', $t33))[1];
B14:
$l9 = 1;
B11:
namespace\__storeI64($l0, $l9);
namespace\__storeI64($l0 + 8, $l10);
$__bloodpdfEngineG0 = ($l8 + 48) & 0xFFFFFFFF;
}
}
