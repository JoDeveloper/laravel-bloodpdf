<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F908 {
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
namespace\f70(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, 969747469);
$l4 = (namespace\__loadI64($l3 + 32));
$l5 = (namespace\__loadI32($l3 + 24));
namespace\__storeI32($l5, $l2);
$l6 = 0;
namespace\__storeI32($l3 + 68, 0);
namespace\__storeI64($l3 + 40, 0);
namespace\__storeI64($l3 + 48, 0);
namespace\__storeI64($l3 + 56, 0);
namespace\__storeI64($l3 + 80, $l4);
namespace\__storeI32($l3 + 64, $l5);
$l7 = ($l1 + 192) & 0xFFFFFFFF;
$l8 = 1;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = ((($l5 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === -1))) { goto B47; }
$l8 = (namespace\__loadI64($l1 + 152));
$l10 = (namespace\__loadI32($l2));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B45; }
$l11 = (namespace\__loadI32($l1 + 144));
$l10 = ($l11 + ((($l10 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t8 = (namespace\__loadI328U($l10 + 26));
if ($t8 === 0) { goto B42; } elseif ($t8 === 1) { goto B42; } elseif ($t8 === 2) { goto B46; } else { goto B45; }
B47:
if ((((namespace\__loadI64($l3 + 56)) === 0))) { goto B63; }
namespace\f80($l6);
B63:
if ((((namespace\__loadI64($l3 + 80)) === 0))) { goto B69; }
namespace\f80($l5);
B69:
F734::run($l3, ($l3 + 88) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 8));
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI32($l0, (namespace\__loadI32($l3)));
namespace\__storeI64($l0 + 16, $l8);
namespace\__storeI64($l0 + 8, $l4);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
return;
B46:
$l11 = (namespace\__loadI32($l10 + 16));
if ((($l11 === 0))) { goto B45; }
$l12 = $l11;
$l10 = (namespace\__loadI32($l10 + 12));
$l13 = (\is_int($v64 = $l12 + $l10) ? $v64 : namespace\__add64($l12, $l10));
$l8 = (namespace\__loadI64($l1 + 208));
$t20 = namespace\__loadI64($l1 + 200);
$l11 = (int)(($l8 < -6917529027641081856));
$l8 = ($l11) ? (((($l8 >> 56) & 255)) & 31) : $t20;
if (((($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B45; }
$t22 = namespace\__loadI32($l7);
$l11 = ($l11) ? $l7 : $t22;
$l10 = ($l11 + $l10) & 0xFFFFFFFF;
$t23 = namespace\__loadI328S($l10);
if (((($t23 >= 0x80000000 ? $t23 - 0x100000000 : $t23) <= namespace\__s32(4294967231)))) { goto B41; }
if ((($l13 === $l8))) { goto B108; }
$t26 = namespace\__loadI328S((($l11 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t26 >= 0x80000000 ? $t26 - 0x100000000 : $t26) <= namespace\__s32(4294967231)))) { goto B40; }
B108:
namespace\f94(($l3 + 88) & 0xFFFFFFFF, $l10, $l12);
B45:
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
continue 1;
}
B42:
$l2 = (namespace\__loadI32($l10 + 4));
namespace\__storeI64($l3 + 72, $l4);
if ((($l9 === 0))) { goto B125; }
namespace\__storeI64($l3 + 48, 0);
B125:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 4294967295))) { goto B130; }
namespace\__storeI32((namespace\f69(($l3 + 40) & 0xFFFFFFFF, 4, 969747469)), $l2);
if ((!(($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B39; }
$l2 = (namespace\__loadI32((($l11 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8));
continue 1;
}
B130:
$l6 = (namespace\__loadI32($l3 + 40));
$l9 = (namespace\__loadI64($l3 + 48));
$l2 = ((($l6 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l4 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B38; }
$l10 = (namespace\__loadI32($l2));
namespace\__storeI32((namespace\f69(($l3 + 64) & 0xFFFFFFFF, 4, 969747469)), $l10);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
continue 1;
}
B41:
namespace\f52(484873734, 71);
namespace\__trap();
B40:
namespace\f52(484873734, 71);
namespace\__trap();
B39:
namespace\f48(484873734, 110);
namespace\__trap();
B38:
$l8 = (namespace\__loadI64($l3 + 72));
$l5 = (namespace\__loadI32($l3 + 64));
continue 1;
}
}
}
