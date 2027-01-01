<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2636 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l3 = (F2711::run($l1, $l2, $l5));
namespace\f97(($l4 + 24) & 0xFFFFFFFF, (\is_int($v64 = $l2 + 16) ? $v64 : namespace\__add64($l2, 16)));
if ((($l3 === 0))) { goto B18; }
if (((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B17; }
namespace\f213(($l4 + 24) & 0xFFFFFFFF, $l1, $l3);
B18:
namespace\f188(($l4 + 24) & 0xFFFFFFFF, 1277344);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l3;
$l6 = 64;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B38; }
$l5 = (F2714::run($l1, $l2, $l3));
if ((($l2 !== $l5))) { goto B37; }
namespace\f213(($l4 + 24) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3)));
B38:
$l2 = 0;
$l7 = (namespace\__loadI32($l4 + 24));
$l3 = (namespace\__loadI64($l4 + 40));
$l5 = (namespace\__loadI64($l4 + 32));
if ((($l5 === 0))) { goto B36; }
$l2 = $l3;
$l1 = $l7;
goto B35;
B37:
$l8 = (namespace\__ltu64($l6, ((\is_int($v64 = $l2 - $l5) ? $v64 : namespace\__sub64($l2, $l5))))) ? ((\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6))) : $l2;
if (((($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B34; }
if (((($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B34; }
$l7 = ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l8 - $l5) ? $v64 : namespace\__sub64($l8, $l5));
F2607::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l9);
if ((((namespace\__loadI64($l4 + 8)) !== 0))) { goto B68; }
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B33; }
namespace\f213(($l4 + 24) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l3) ? $v64 : namespace\__sub64($l8, $l3)));
$l6 = $l6 << ((((int)((($l6 ^ \PHP_INT_MIN) < (65536 ^ \PHP_INT_MIN))))) & 63);
$l3 = $l8;
continue 1;
B68:
$l10 = (namespace\__loadI64($l4 + 16));
$l11 = ((($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l10 : $l9;
$l12 = (F2711::run($l7, $l9, $l11));
$l13 = (\is_int($v64 = $l12 + $l5) ? $v64 : namespace\__add64($l12, $l5));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B79; }
if (((($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B32; }
namespace\f213(($l4 + 24) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l13 - $l3) ? $v64 : namespace\__sub64($l13, $l3)));
B79:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B31; }
if (((($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B31; }
if ((($l12 === 0))) { goto B31; }
$l6 = $l6 << ((((int)((($l6 ^ \PHP_INT_MIN) < (65536 ^ \PHP_INT_MIN))))) & 63);
$l3 = $l13;
continue 1;
B36:
$l1 = 0;
if ((($l3 === 0))) { goto B35; }
namespace\f85($l7);
B35:
namespace\__storeI64($l0 + 16, $l2);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return;
B34:
namespace\f48(189348183, 87);
namespace\__trap();
B33:
namespace\f48(189348183, 99);
namespace\__trap();
B32:
namespace\f48(189348183, 140);
namespace\__trap();
B31:
namespace\f188(($l4 + 24) & 0xFFFFFFFF, 1277344);
$l3 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l3 = namespace\__add64((((($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l3), $l5);
$l6 = ((($l12 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN))) ? 64 : 256;
continue 1;
}
B17:
namespace\f48(189348183, 26);
namespace\__trap();
}
}
