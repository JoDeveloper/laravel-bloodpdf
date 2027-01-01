<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1615 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l8 = (((129 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : 129;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l8))) { goto B12; }
$l9 = (namespace\__loadI64($l4 + 8));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B12; }
$l10 = (namespace\__loadI32($l7));
if ((($l10 === 0))) { goto B12; }
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
namespace\__storeI32($l7, $l10);
$l11 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$t5 = $l3 & 255;
if ($t5 === 0) { goto B34; } elseif ($t5 === 1) { goto B35; } elseif ($t5 === 2) { goto B33; } elseif ($t5 === 3) { goto B32; } else { goto B34; }
B35:
$l12 = (namespace\__loadI64($l0 + 152));
if (((($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B14; }
namespace\f48(1406183195, 34);
namespace\__trap();
B34:
$s0 = (F1619::run($l0, $l1, $l2, $l4, $l5, $l6, $l7));
return $s0;
B33:
$l12 = (namespace\__loadI64($l0 + 152));
if (((($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B31; }
namespace\f48(1406183195, 122);
namespace\__trap();
B32:
$l12 = (namespace\__loadI64($l0 + 152));
if (((($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B57; }
namespace\f48(1406183195, 197);
namespace\__trap();
B57:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l13 = (namespace\__loadI32($l0 + 144));
$l2 = (namespace\__loadI32((((($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
$l14 = ($l5 & 0xFFFFFFFF);
$l15 = ($l14 << (7 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 4294967295))) { goto B12; }
if ((($l10 === 0))) { goto B12; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B79; }
$l3 = ($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l3 + 8));
if ((((namespace\__loadI328U($l3 + 26)) !== 1))) { goto B85; }
namespace\__storeI32($l7, ($l10 + 4294967295) & 0xFFFFFFFF);
$t21 = namespace\__loadI32($l4);
if (((((F1608::run($l0, $l1, $l2, ($t21 + $l15) & 0xFFFFFFFF, $l6, $l7)) & 1) === 0))) { goto B85; }
if ((($l11 === $l9))) { goto B13; }
$t25 = namespace\__loadI64($l4 + 32);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B72; }
$l10 = 1;
$t28 = namespace\__loadI328U((((namespace\__loadI32($l4 + 24)) + $l14) & 0xFFFFFFFF));
if (((F1615::run($l0, $l1, $l2, $t28, $l4, $l11, $l6, $l7)) & 1)) { goto B11; }
B85:
$l10 = (namespace\__loadI32($l7));
$l2 = $l16;
continue 1;
B79:
break;
}
namespace\f48(1406183195, 214);
namespace\__trap();
B72:
namespace\f48(1406183195, 254);
namespace\__trap();
B31:
$l10 = (namespace\__loadI32($l0 + 144));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (namespace\__loadI32((((($l10 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
if ((($l2 === 4294967295))) { goto B12; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B121; }
if ((((namespace\__loadI328U((((($l10 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { continue 1; }
break;
}
$t38 = namespace\__loadI32($l4);
$l3 = ($l5 & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l10 = (F1608::run($l0, $l1, $l2, ($t38 + (($l3 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l6, $l7));
if (((($l10 & 1) === 0))) { goto B11; }
if ((($l11 === $l9))) { goto B11; }
$t42 = namespace\__loadI64($l4 + 32);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN)))) { goto B15; }
$l3 = (namespace\__loadI328U((((namespace\__loadI32($l4 + 24)) + $l3) & 0xFFFFFFFF)));
$l5 = $l11;
continue 1;
B121:
break;
}
namespace\f48(1406183195, 136);
namespace\__trap();
B15:
namespace\f48(1406183195, 185);
namespace\__trap();
B14:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l13 = (namespace\__loadI32($l0 + 144));
$l2 = (namespace\__loadI32((((($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
$l14 = ($l5 & 0xFFFFFFFF);
$l15 = ($l14 << (7 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 4294967295))) { goto B12; }
if ((($l10 === 0))) { goto B12; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B175; }
$l3 = ($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l3 + 8));
if ((((namespace\__loadI328U($l3 + 26)) !== 1))) { goto B181; }
namespace\__storeI32($l7, ($l10 + 4294967295) & 0xFFFFFFFF);
$t54 = namespace\__loadI32($l4);
if (((((F1608::run($l0, $l1, $l2, ($t54 + $l15) & 0xFFFFFFFF, $l6, $l7)) & 1) === 0))) { goto B181; }
if ((($l11 === $l9))) { goto B13; }
$t58 = namespace\__loadI64($l4 + 32);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN)))) { goto B168; }
$l10 = 1;
$t61 = namespace\__loadI328U((((namespace\__loadI32($l4 + 24)) + $l14) & 0xFFFFFFFF));
if (((F1615::run($l0, $l1, $l2, $t61, $l4, $l11, $l6, $l7)) & 1)) { goto B11; }
B181:
$l10 = (namespace\__loadI32($l7));
$l2 = $l16;
continue 1;
B175:
break;
}
namespace\f48(1406183195, 51);
namespace\__trap();
B168:
namespace\f48(1406183195, 91);
namespace\__trap();
B13:
$s0 = 1;
return $s0;
B12:
$l10 = 0;
B11:
return $l10;
}
}
