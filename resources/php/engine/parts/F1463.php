<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1463 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($l3 & 0xFFFFFFFF);
$l8 = ((((($l7 << (3 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l9 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B14; }
$s0 = 0;
return $s0;
B14:
$l10 = (namespace\__loadI64($l8));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B11; }
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
$l11 = ($l0 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$l12 = (namespace\__loadI328U($l11));
if (((($l12 & 14) === 6))) { continue 1; }
break;
}
if ((!(($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B10; }
$l13 = ((namespace\__loadI328U($l11 + 131)) + 4294967293) & 0xFFFFFFFF;
if ((($l12 > 8))) { goto B40; }
if ((((((1 << ($l12 & 31)) & 0xFFFFFFFF) & 54) === 0))) { goto B43; }
$l8 = 1;
goto B39;
B43:
if ((($l12 === 0))) { goto B50; }
if ((($l12 !== 8))) { goto B40; }
$l8 = 1;
$l12 = (namespace\__loadI328U($l5));
if (($l12)) { goto B38; }
$l9 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t14 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l8 = (int)(($l9 < -6917529027641081856));
if (((((int)(((($l8) ? (((($l9 >> 56) & 255)) & 31) : $t14) === 0))) === 0))) { goto B49; }
$l11 = 0;
$l8 = 1;
goto B37;
B50:
if (((namespace\__loadI328U($l5)))) { goto B70; }
$l9 = (namespace\__loadI64($l5 + 24));
$t19 = namespace\__loadI64($l5 + 16);
$l8 = (int)(($l9 < -6917529027641081856));
if ((namespace\__ltu64((($l8) ? (((($l9 >> 56) & 255)) & 31) : $t19), 3))) { goto B70; }
$t21 = namespace\__loadI32($l5 + 8);
$l8 = ($l8) ? (($l5 + 8) & 0xFFFFFFFF) : $t21;
if ((((namespace\__loadI328U($l8)) !== 226))) { goto B70; }
if ((((namespace\__loadI328U((($l8 + 1) & 0xFFFFFFFF))) !== 129))) { goto B70; }
if ((((namespace\__loadI328U((($l8 + 2) & 0xFFFFFFFF))) === 160))) { goto B40; }
B70:
$l9 = (namespace\__loadI64((($l11 + 24) & 0xFFFFFFFF)));
$t29 = namespace\__loadI64((($l11 + 16) & 0xFFFFFFFF));
$l8 = (int)(($l9 < -6917529027641081856));
$l9 = ($l8) ? (((($l9 >> 56) & 255)) & 31) : $t29;
if ((($l9 === 0))) { goto B40; }
$l12 = ($l11 + 8) & 0xFFFFFFFF;
$t31 = namespace\__loadI32($l12);
$l8 = (int)(((namespace\__loadI328U((((((($l8) ? $l12 : $t31) + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF))) === 45));
goto B39;
B49:
$t33 = namespace\__loadI32($l5 + 8);
$l8 = (namespace\__loadI328U((($l8) ? (($l5 + 8) & 0xFFFFFFFF) : $t33)));
$l8 = ((int)(($l8 !== 93))) & (((int)(($l8 !== 41))) & (((int)(($l8 !== 63))) & ((((int)((($l8 & 253) !== 44))) & ((int)(($l8 !== 33)))) & ((int)((((($l8 + 4294967236) & 0xFFFFFFFF) & 255) < 254))))));
goto B39;
B40:
$l8 = 0;
B39:
$l12 = (namespace\__loadI328U($l5));
B38:
if (((($l12 & 255) === 1))) { goto B116; }
$l11 = 0;
goto B37;
B116:
$t37 = namespace\__loadI328U($l5 + 131);
$l11 = $l6 & ((int)(($t37 !== 5)));
B37:
$l12 = 1;
if ((((int)((($l13 & 255) < 254))) & $l8)) { goto B126; }
if (($l11)) { goto B126; }
$l12 = ((int)((($l13 & 255) < 254))) & ($l6 & $l8);
B126:
$l9 = (namespace\__loadI64((((($l2 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
$t42 = namespace\__loadI328U((($l0 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF));
$s0 = $l12 & ((int)(($t42 !== 6)));
return $s0;
B11:
namespace\f48(1900488187, 20);
namespace\__trap();
B10:
namespace\f48(1900488187, 44);
namespace\__trap();
B9:
namespace\f48(1900488187, 190);
namespace\__trap();
}
}
