<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F870 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 88);
namespace\f75(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, 969747469);
$l4 = (namespace\__loadI64($l3 + 32));
$l5 = (namespace\__loadI32($l3 + 24));
namespace\__storeI32($l5, $l2);
$l6 = 1;
namespace\__storeI64($l3 + 72, 1);
$l7 = 0;
namespace\__storeI32($l3 + 68, 0);
namespace\__storeI64($l3 + 40, 0);
namespace\__storeI64($l3 + 48, 0);
namespace\__storeI64($l3 + 56, 0);
namespace\__storeI64($l3 + 80, $l4);
namespace\__storeI32($l3 + 64, $l5);
$l8 = ($l1 + 192) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l2 = ((((namespace\__loadI32($l3 + 64)) + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l3 + 72));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === -1))) { goto B51; }
$l10 = (namespace\__loadI64($l1 + 152));
$l5 = (namespace\__loadI32($l2));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B49; }
$l11 = (namespace\__loadI32($l1 + 144));
$l5 = ($l11 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = (namespace\__loadI328U($l5 + 26));
if ($t10 === 0) { goto B46; } elseif ($t10 === 1) { goto B46; } elseif ($t10 === 2) { goto B50; } else { goto B49; }
B51:
namespace\__storeI64($l3 + 72, $l10);
if ((((namespace\__loadI64($l3 + 56)) === 0))) { goto B68; }
namespace\f85($l7);
B68:
if ((((namespace\__loadI64($l3 + 80)) === 0))) { goto B74; }
namespace\f85((namespace\__loadI6432U($l3 + 64)));
B74:
F265::run($l3, ($l3 + 88) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 8));
$l6 = (namespace\__loadI64($l3 + 16));
namespace\__storeI32($l0, (namespace\__loadI32($l3)));
namespace\__storeI64($l0 + 16, $l6);
namespace\__storeI64($l0 + 8, $l4);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
return;
B50:
$l11 = (namespace\__loadI32($l5 + 16));
if ((($l11 === 0))) { goto B49; }
$l12 = $l11;
$l5 = (namespace\__loadI32($l5 + 12));
$l13 = (\is_int($v64 = $l12 + $l5) ? $v64 : namespace\__add64($l12, $l5));
$l10 = (namespace\__loadI64($l1 + 208));
$t23 = namespace\__loadI64($l1 + 200);
$l11 = (int)(($l10 < -6917529027641081856));
$l10 = ($l11) ? (((($l10 >> 56) & 255)) & 31) : $t23;
if (((($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B49; }
$t25 = namespace\__loadI32($l8);
$l11 = ($l11) ? $l8 : $t25;
$l5 = ($l11 + $l5) & 0xFFFFFFFF;
$t26 = namespace\__loadI328S($l5);
if (((($t26 >= 0x80000000 ? $t26 - 0x100000000 : $t26) <= namespace\__s32(4294967231)))) { goto B45; }
if ((($l13 === $l10))) { goto B114; }
$t29 = namespace\__loadI328S((($l11 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t29 >= 0x80000000 ? $t29 - 0x100000000 : $t29) <= namespace\__s32(4294967231)))) { goto B44; }
B114:
namespace\f98(($l3 + 88) & 0xFFFFFFFF, $l5, $l12);
B49:
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l10 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l6 = $l10;
continue 1;
}
B46:
$l2 = (namespace\__loadI32($l5 + 4));
namespace\__storeI64($l3 + 72, $l4);
if ((($l9 === 0))) { goto B133; }
namespace\__storeI64($l3 + 48, 0);
B133:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 4294967295))) { goto B138; }
namespace\__storeI32((namespace\f74(($l3 + 40) & 0xFFFFFFFF, 4, 969747469)), $l2);
if ((!(($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B43; }
$l2 = (namespace\__loadI32((((($l11 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B138:
$l7 = (namespace\__loadI32($l3 + 40));
$l9 = (namespace\__loadI64($l3 + 48));
$l2 = ((($l7 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l4 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B42; }
$l5 = (namespace\__loadI32($l2));
namespace\__storeI32((namespace\f74(($l3 + 64) & 0xFFFFFFFF, 4, 969747469)), $l5);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
continue 1;
}
B45:
namespace\__storeI64($l3 + 72, $l4);
namespace\f52(484873734, 71);
namespace\__trap();
B44:
namespace\__storeI64($l3 + 72, $l4);
namespace\f52(484873734, 71);
namespace\__trap();
B43:
namespace\f48(484873734, 110);
namespace\__trap();
B42:
$l6 = (namespace\__loadI64($l3 + 72));
continue 1;
}
}
}
